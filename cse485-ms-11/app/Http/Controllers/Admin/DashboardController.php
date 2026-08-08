<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Product;

class DashboardController extends Controller
{
    /**
     * Stats phai la QUERY THAT, khong hardcode.
     * May cham: stats.products === Product::count() (khong so cung 41380000).
     */
    public function index()
    {
        $stats = [
            'categories' => Category::count(),
            'products' => Product::count(),
            'inventory_value' => Product::query()
                ->selectRaw('COALESCE(SUM(price * qty), 0) as v')
                ->value('v'),
        ];

        return view('admin.dashboard', compact('stats'));
    }
}
