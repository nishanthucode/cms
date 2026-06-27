<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void {
        Schema::table('hero_sliders', function (Blueprint $table) {
            $table->string('button_style')->default('solid')->after('button_link');
            $table->string('button_size')->default('md')->after('button_style');
        });
    }
    public function down(): void {
        Schema::table('hero_sliders', function (Blueprint $table) {
            $table->dropColumn(['button_style', 'button_size']);
        });
    }
};
