<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('hero_nav_items', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('user_id');
            $table->string('label', 80);
            $table->string('url', 255);
            $table->string('icon_key', 40)->default('services');
            $table->unsignedSmallInteger('display_order')->default(0);
            $table->boolean('is_active')->default(true);
            $table->boolean('open_in_new_tab')->default(false);
            $table->timestamps();

            $table->foreign('user_id')->references('id')->on('users')->cascadeOnDelete();
        });

        $defaultUserId = DB::table('users')->value('id');

        if ($defaultUserId) {
            $rows = [
                ['label' => 'Services', 'url' => '/services', 'icon_key' => 'services', 'display_order' => 1],
                ['label' => 'Products', 'url' => '/products', 'icon_key' => 'products', 'display_order' => 2],
                ['label' => 'Blog', 'url' => '/blog', 'icon_key' => 'blog', 'display_order' => 3],
                ['label' => 'Career', 'url' => '/careers', 'icon_key' => 'career', 'display_order' => 4],
                ['label' => 'Gallery', 'url' => '/gallery', 'icon_key' => 'gallery', 'display_order' => 5],
                ['label' => 'Clients', 'url' => '/#clients-strip', 'icon_key' => 'clients', 'display_order' => 6],
                ['label' => 'Projects', 'url' => '/projects', 'icon_key' => 'projects', 'display_order' => 7],
                ['label' => 'Reviews', 'url' => '/#reviews-strip', 'icon_key' => 'reviews', 'display_order' => 8],
                ['label' => 'About Us', 'url' => '/about', 'icon_key' => 'about', 'display_order' => 9],
            ];

            $now = now();
            $rows = array_map(function (array $row) use ($defaultUserId, $now) {
                return array_merge($row, [
                    'user_id' => $defaultUserId,
                    'is_active' => true,
                    'open_in_new_tab' => false,
                    'created_at' => $now,
                    'updated_at' => $now,
                ]);
            }, $rows);

            DB::table('hero_nav_items')->insert($rows);
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('hero_nav_items');
    }
};
