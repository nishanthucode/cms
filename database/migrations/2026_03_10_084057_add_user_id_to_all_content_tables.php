<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration {
    private array $tables = [
        'hero_sliders',
        'about_us',
        'services',
        'products',
        'blog_posts',
        'job_listings',
        'enquiries',
        'gallery_albums',
        'clients',
        'projects',
        'testimonials',
        'contact_settings',
        'social_media_settings',
        'seo_settings',
    ];

    public function up(): void
    {
        // Get the first super_admin user id as the default owner for existing data
        $defaultUserId = DB::table('users')->where('role', 'super_admin')->value('id')
            ?? DB::table('users')->value('id')
            ?? 1;

        foreach ($this->tables as $table) {
            if (Schema::hasTable($table) && !Schema::hasColumn($table, 'user_id')) {
                Schema::table($table, function (Blueprint $t) use ($defaultUserId) {
                    $t->unsignedBigInteger('user_id')->default($defaultUserId)->after('id');
                    $t->foreign('user_id')->references('id')->on('users')->cascadeOnDelete();
                });
            }
        }
    }

    public function down(): void
    {
        foreach ($this->tables as $table) {
            if (Schema::hasTable($table) && Schema::hasColumn($table, 'user_id')) {
                Schema::table($table, function (Blueprint $t) use ($table) {
                    $t->dropForeign([$table . '_user_id_foreign']);
                    $t->dropColumn('user_id');
                });
            }
        }
    }
};
