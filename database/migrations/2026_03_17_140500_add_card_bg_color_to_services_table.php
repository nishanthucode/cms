<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        if (!Schema::hasColumn('services', 'card_bg_color')) {
            Schema::table('services', function (Blueprint $table) {
                $table->string('card_bg_color', 7)->default('#8f1d57')->after('cover_image_path');
            });
        }
    }

    public function down(): void
    {
        if (Schema::hasColumn('services', 'card_bg_color')) {
            Schema::table('services', function (Blueprint $table) {
                $table->dropColumn('card_bg_color');
            });
        }
    }
};
