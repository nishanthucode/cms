<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use ZipArchive;

class BackupController extends Controller
{
    private string $backupDisk = 'local';
    private string $backupPath = 'backups';

    /* ── INDEX ── */
   public function index()
{
    $backupDir = storage_path('app/backups');

    // Create folder if it doesn't exist
    if (!is_dir($backupDir)) {
        mkdir($backupDir, 0755, true);
    }

    $files = collect(\Illuminate\Support\Facades\File::files($backupDir))
        ->sortByDesc(fn($f) => $f->getMTime())
        ->map(fn($f) => [
            'name'     => $f->getFilename(),
            'size'     => $this->formatBytes($f->getSize()),
            'date'     => date('d M Y, H:i', $f->getMTime()),
            'path'     => $f->getPathname(),
        ])->values();

    return view('admin.backup.index', compact('files'));
}

    /* ── CREATE BACKUP ── */
    public function create()
    {
        try {
            $timestamp  = now()->format('Y-m-d_H-i-s');
            $backupDir  = storage_path('app/backups');
            $sqlFile    = $backupDir . "/db_{$timestamp}.sql";
            $zipFile    = $backupDir . "/backup_{$timestamp}.zip";

            if (!is_dir($backupDir)) mkdir($backupDir, 0755, true);

            \Log::info("Backup starting: $timestamp");

            // ── 1. Dump database ──
            $db   = config('database.connections.mysql');
            $host = $db['host'] ?? '127.0.0.1';
            $port = $db['port'] ?? '3306';
            $name = $db['database'];
            $user = $db['username'];
            $pass = $db['password'];

            // Build mysqldump command
            $passFlag = $pass ? "-p\"{$pass}\"" : '';
            $cmd      = "mysqldump --host={$host} --port={$port} --user={$user} {$passFlag} {$name} > \"{$sqlFile}\" 2>&1";
            
            \Log::info("Running mysqldump: $cmd");
            exec($cmd, $output, $code);

            if ($code !== 0 || !file_exists($sqlFile)) {
                \Log::warning("mysqldump failed with code $code. Output: " . implode("\n", $output));
                \Log::info("Falling back to PHP dump...");
                $this->phpDump($sqlFile);
            } else {
                \Log::info("mysqldump successful.");
            }

            // ── 2. Zip DB + storage/app/public ──
            $zip = new ZipArchive();
            if ($zip->open($zipFile, ZipArchive::CREATE | ZipArchive::OVERWRITE) !== true) {
                \Log::error("Could not create zip file: $zipFile");
                return back()->with('error', 'Could not create zip file.');
            }

            // Add SQL dump
            if (file_exists($sqlFile)) {
                $zip->addFile($sqlFile, "db_{$timestamp}.sql");
            }

            // Add public storage files
            $storagePublic = storage_path('app/public');
            if (is_dir($storagePublic)) {
                $this->addDirToZip($zip, $storagePublic, 'storage');
            }

            $zipStatus = $zip->close();
            \Log::info("Zip status: " . ($zipStatus ? 'closed successfully' : 'failed to close'));

            // Remove temp SQL file
            if (file_exists($sqlFile)) unlink($sqlFile);

            \Log::info("Backup completed successfully: backup_{$timestamp}.zip");
            return back()->with('success', "Backup created: backup_{$timestamp}.zip");

        } catch (\Exception $e) {
            \Log::error("Backup FAILED at controller: " . $e->getMessage() . "\n" . $e->getTraceAsString());
            return back()->with('error', "Backup failed: " . $e->getMessage());
        }
    }

    /* ── DOWNLOAD BACKUP ── */
    public function download(string $filename)
    {
        $path = storage_path('app/backups/' . basename($filename));
        if (!file_exists($path)) abort(404);
        return response()->download($path);
    }

    /* ── DELETE BACKUP ── */
    public function destroy(string $filename)
    {
        $path = storage_path('app/backups/' . basename($filename));
        if (file_exists($path)) unlink($path);
        return back()->with('success', 'Backup deleted.');
    }

    /* ── PHP FALLBACK DUMP ── */
    private function phpDump(string $sqlFile): void
    {
        // Start header
        $header = "-- CMS Database Backup " . now()->toDateTimeString() . PHP_EOL .
                  "SET FOREIGN_KEY_CHECKS=0;" . PHP_EOL . PHP_EOL;
        file_put_contents($sqlFile, $header);

        $tables = DB::select('SHOW TABLES');
        foreach ($tables as $tableRow) {
            $table = array_values((array) $tableRow)[0];

            // CREATE TABLE Statement
            $create = DB::select("SHOW CREATE TABLE `{$table}`");
            $tableSql = "DROP TABLE IF EXISTS `{$table}`;" . PHP_EOL .
                        array_values((array) $create[0])[1] . ";" . PHP_EOL . PHP_EOL;
            file_put_contents($sqlFile, $tableSql, FILE_APPEND);

            // INSERT DATA Statement using Chunking
            DB::table($table)->orderBy(DB::raw('1'))->chunk(200, function ($rows) use ($sqlFile, $table) {
                $batchSql = "";
                foreach ($rows as $row) {
                    $row    = (array) $row;
                    $cols   = '`' . implode('`, `', array_keys($row)) . '`';
                    $vals   = implode(', ', array_map(fn($v) => is_null($v) ? 'NULL' : "'" . addslashes((string)$v) . "'", $row));
                    $batchSql .= "INSERT INTO `{$table}` ({$cols}) VALUES ({$vals});" . PHP_EOL;
                }
                file_put_contents($sqlFile, $batchSql, FILE_APPEND);
            });

            file_put_contents($sqlFile, PHP_EOL, FILE_APPEND);
        }

        file_put_contents($sqlFile, "SET FOREIGN_KEY_CHECKS=1;" . PHP_EOL, FILE_APPEND);
    }

    private function addDirToZip(ZipArchive $zip, string $dir, string $zipDir): void
    {
        $files = new \RecursiveIteratorIterator(new \RecursiveDirectoryIterator($dir));
        foreach ($files as $file) {
            if ($file->isDir()) continue;
            $localPath = $zipDir . '/' . substr($file->getPathname(), strlen($dir) + 1);
            $zip->addFile($file->getPathname(), $localPath);
        }
    }

    private function formatBytes(int $bytes): string
    {
        if ($bytes >= 1048576) return round($bytes / 1048576, 2) . ' MB';
        if ($bytes >= 1024)    return round($bytes / 1024, 2) . ' KB';
        return $bytes . ' B';
    }
}
