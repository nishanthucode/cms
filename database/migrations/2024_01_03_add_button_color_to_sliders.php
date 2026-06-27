<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void {
        Schema::table('hero_sliders', function (Blueprint $table) {
            $table->string('button_color')->default('#6366f1')->after('button_size');
            $table->string('button_txt_color')->default('#ffffff')->after('button_color');
        });
    }
    public function down(): void {
        Schema::table('hero_sliders', function (Blueprint $table) {
            $table->dropColumn(['button_color', 'button_txt_color']);
        });
    }
};
