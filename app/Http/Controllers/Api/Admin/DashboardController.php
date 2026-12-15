<?php

namespace App\Http\Controllers\Api\Admin;

use App\Http\Controllers\Controller;
use App\Models\Product;
use App\Models\Rental;
use App\Models\User;
use Illuminate\Http\JsonResponse;

class DashboardController extends Controller
{
    public function index(): JsonResponse
    {
        $totalRevenue = (float) Rental::whereIn('status', ['confirmed', 'active', 'completed'])
            ->sum('total_price');

        $rentalsByStatus = [
            'pending' => Rental::where('status', 'pending')->count(),
            'confirmed' => Rental::where('status', 'confirmed')->count(),
            'active' => Rental::where('status', 'active')->count(),
            'completed' => Rental::where('status', 'completed')->count(),
            'cancelled' => Rental::where('status', 'cancelled')->count(),
        ];

        $lowStockProducts = Product::where('stock', '<=', 2)
            ->orderBy('stock')
            ->limit(10)
            ->get(['id', 'name', 'slug', 'stock', 'status']);

        $recentRentals = Rental::with('user:id,name,email')
            ->latest()
            ->limit(5)
            ->get(['id', 'user_id', 'invoice_code', 'start_date', 'end_date', 'total_price', 'dp_amount', 'payment_status', 'status', 'created_at']);

        return $this->successResponse(data: [
            'total_revenue' => $totalRevenue,
            'total_rentals' => array_sum($rentalsByStatus),
            'rentals_by_status' => $rentalsByStatus,
            'total_products' => Product::count(),
            'total_customers' => User::where('role', '!=', 'admin')->count(),
            'low_stock_products' => $lowStockProducts,
            'recent_rentals' => $recentRentals,
        ]);
    }
}
