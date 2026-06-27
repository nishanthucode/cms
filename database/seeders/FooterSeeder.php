<?php

namespace Database\Seeders;

use App\Models\FooterCategory;
use App\Models\FooterLink;
use App\Models\User;
use Illuminate\Database\Seeder;

class FooterSeeder extends Seeder
{
    public function run(): void
    {
        $user = User::first();
        if (!$user) return;

        $c1 = FooterCategory::create([
            'user_id' => $user->id,
            'name' => 'General',
            'display_order' => 1
        ]);
        FooterLink::create([
            'user_id' => $user->id,
            'footer_category_id' => $c1->id,
            'label' => 'Homepage',
            'url' => '/',
            'display_order' => 1
        ]);
        FooterLink::create([
            'user_id' => $user->id,
            'footer_category_id' => $c1->id,
            'label' => 'About Us',
            'url' => '/about',
            'display_order' => 2
        ]);

        $c2 = FooterCategory::create([
            'user_id' => $user->id,
            'name' => 'Explore',
            'display_order' => 2
        ]);
        FooterLink::create([
            'user_id' => $user->id,
            'footer_category_id' => $c2->id,
            'label' => 'Services',
            'url' => '/services',
            'display_order' => 1
        ]);
        FooterLink::create([
            'user_id' => $user->id,
            'footer_category_id' => $c2->id,
            'label' => 'Products',
            'url' => '/products',
            'display_order' => 2
        ]);
    }
}
