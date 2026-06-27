<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Enquiry;
use App\Models\BlogPost;
use App\Models\HeroNavItem;
use App\Models\Product;
use App\Models\Service;
use Illuminate\Support\Facades\Schema;

use App\Models\User;

class DashboardController extends Controller
{
    public function index()
    {
        $hasHeroNavItemsTable = Schema::hasTable('hero_nav_items');

        return view('admin.dashboard', [
            'totalEnquiries'  => Enquiry::count(),
            'totalBlogs'      => BlogPost::count(),
            'totalProducts'   => Product::count(),
            'totalServices'   => Service::count(),
            'pendingUsers'    => User::where('is_active', false)->count(),
            'recentEnquiries' => Enquiry::latest()->take(6)->get(),
            'heroNavItems'    => $hasHeroNavItemsTable ? HeroNavItem::orderBy('display_order')->get() : collect(),
            'heroNavIcons'    => $hasHeroNavItemsTable ? HeroNavItem::iconSvgs() : [],
            'hasHeroNavItemsTable' => $hasHeroNavItemsTable,
            'heroNavReady'    => $hasHeroNavItemsTable,
        ]);
    }
}
