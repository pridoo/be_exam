<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Product;
use App\Models\Order;

class DashboardController extends Controller
{
    public function index()
    {

        $categories = Product::selectRaw('category, COUNT(*) as products_count')
            ->groupBy('category')
            ->get();

        return response()->json([
            'categories' => $categories,
        
        ]);
    }
}
