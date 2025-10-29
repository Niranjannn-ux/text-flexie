<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Service;
use App\Models\ServiceCategory;
use App\Models\User;

class HomeController extends Controller
{
    /**
     * Display the homepage
     */
    public function index()
    {
        // Get featured services
        $featuredServices = Service::with(['provider', 'category'])
            ->featured()
            ->available()
            ->orderBy('rating', 'desc')
            ->limit(6)
            ->get();

        // Get top-rated providers
        $topProviders = User::where('role', 'provider')
            ->where('is_active', true)
            ->where('is_verified', true)
            ->withCount('receivedReviews')
            ->withAvg('receivedReviews', 'rating')
            ->having('received_reviews_avg_rating', '>', 4.5)
            ->orderBy('received_reviews_avg_rating', 'desc')
            ->limit(6)
            ->get();

        // Get service categories
        $categories = ServiceCategory::active()
            ->ordered()
            ->limit(8)
            ->get();

        // Get stats
        $stats = [
            'total_providers' => User::where('role', 'provider')->where('is_active', true)->count(),
            'total_services' => Service::available()->count(),
            'total_bookings' => \App\Models\Booking::where('status', 'completed')->count(),
            'satisfaction_rate' => 98, // This would be calculated from reviews
        ];

        return view('home', compact('featuredServices', 'topProviders', 'categories', 'stats'));
    }
}
