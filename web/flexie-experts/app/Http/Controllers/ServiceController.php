<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Service;
use App\Models\ServiceCategory;

class ServiceController extends Controller
{
    /**
     * Display a listing of services
     */
    public function index(Request $request)
    {
        $query = Service::with(['provider', 'category'])
            ->available();

        // Filter by category
        if ($request->filled('category')) {
            $query->where('category_id', $request->category);
        }

        // Filter by location
        if ($request->filled('location')) {
            $query->where('location', 'like', '%' . $request->location . '%');
        }

        // Filter by price range
        if ($request->filled('min_price')) {
            $query->where('base_price', '>=', $request->min_price);
        }
        if ($request->filled('max_price')) {
            $query->where('base_price', '<=', $request->max_price);
        }

        // Filter by rating
        if ($request->filled('min_rating')) {
            $query->where('rating', '>=', $request->min_rating);
        }

        // Search
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('title', 'like', '%' . $search . '%')
                  ->orWhere('description', 'like', '%' . $search . '%')
                  ->orWhereHas('provider', function ($providerQuery) use ($search) {
                      $providerQuery->where('name', 'like', '%' . $search . '%');
                  });
            });
        }

        // Sort
        $sort = $request->get('sort', 'rating');
        switch ($sort) {
            case 'price_low':
                $query->orderBy('base_price', 'asc');
                break;
            case 'price_high':
                $query->orderBy('base_price', 'desc');
                break;
            case 'rating':
                $query->orderBy('rating', 'desc');
                break;
            case 'newest':
                $query->orderBy('created_at', 'desc');
                break;
            default:
                $query->orderBy('rating', 'desc');
        }

        $services = $query->paginate(12);
        $categories = ServiceCategory::active()->ordered()->get();

        return view('services.index', compact('services', 'categories'));
    }

    /**
     * Display the specified service
     */
    public function show(Service $service)
    {
        $service->load(['provider', 'category', 'reviews.client']);
        
        // Get related services
        $relatedServices = Service::with(['provider', 'category'])
            ->where('category_id', $service->category_id)
            ->where('id', '!=', $service->id)
            ->available()
            ->limit(4)
            ->get();

        return view('services.show', compact('service', 'relatedServices'));
    }

    /**
     * Search services via AJAX
     */
    public function search(Request $request)
    {
        $query = Service::with(['provider', 'category'])
            ->available();

        if ($request->filled('q')) {
            $search = $request->q;
            $query->where(function ($q) use ($search) {
                $q->where('title', 'like', '%' . $search . '%')
                  ->orWhere('description', 'like', '%' . $search . '%')
                  ->orWhereHas('provider', function ($providerQuery) use ($search) {
                      $providerQuery->where('name', 'like', '%' . $search . '%');
                  });
            });
        }

        $services = $query->limit(10)->get();

        return response()->json($services);
    }

    /**
     * Get all categories
     */
    public function categories()
    {
        $categories = ServiceCategory::active()->ordered()->get();
        return response()->json($categories);
    }
}
