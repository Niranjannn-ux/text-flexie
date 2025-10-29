<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\Service;
use App\Models\Booking;
use App\Models\Payment;
use App\Models\ServiceCategory;
use Illuminate\Http\Request;
use Carbon\Carbon;

class AdminDashboardController extends Controller
{
    /**
     * Display the admin dashboard
     */
    public function index()
    {
        // Get dashboard statistics
        $stats = [
            'total_users' => User::count(),
            'total_providers' => User::where('role', 'provider')->count(),
            'total_servicemen' => User::where('role', 'serviceman')->count(),
            'total_clients' => User::where('role', 'client')->count(),
            'total_services' => Service::count(),
            'total_bookings' => Booking::count(),
            'total_revenue' => Payment::where('status', 'completed')->sum('amount'),
            'pending_bookings' => Booking::where('status', 'pending')->count(),
        ];

        // Get recent activities
        $recentBookings = Booking::with(['client', 'provider', 'service'])
            ->latest()
            ->limit(10)
            ->get();

        $recentUsers = User::latest()
            ->limit(10)
            ->get();

        // Get monthly revenue data for chart
        $monthlyRevenue = [];
        for ($i = 11; $i >= 0; $i--) {
            $date = Carbon::now()->subMonths($i);
            $revenue = Payment::where('status', 'completed')
                ->whereYear('created_at', $date->year)
                ->whereMonth('created_at', $date->month)
                ->sum('amount');
            
            $monthlyRevenue[] = [
                'month' => $date->format('M'),
                'revenue' => $revenue
            ];
        }

        // Get top providers by revenue
        $topProviders = User::where('role', 'provider')
            ->withSum('providerBookings', 'total_amount')
            ->orderBy('provider_bookings_sum_total_amount', 'desc')
            ->limit(5)
            ->get();

        // Get service categories with booking counts
        $categoryStats = ServiceCategory::withCount('services')
            ->orderBy('services_count', 'desc')
            ->limit(8)
            ->get();

        return view('admin.dashboard', compact(
            'stats',
            'recentBookings',
            'recentUsers',
            'monthlyRevenue',
            'topProviders',
            'categoryStats'
        ));
    }
}
