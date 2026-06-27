<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        if (!Schema::hasColumn('hero_nav_items', 'icon_path')) {
            Schema::table('hero_nav_items', function (Blueprint $table) {
                $table->string('icon_path')->nullable()->after('icon_key');
            });
        }
    }

    public function down(): void
    {
        Schema::table('hero_nav_items', function (Blueprint $table) {
            $table->dropColumn('icon_path');
        });
    }
};
