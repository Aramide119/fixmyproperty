<?php

namespace App\Http\Controllers;

use App\Models\Artisan;
use App\Models\Category;
use Illuminate\Http\Request;

class ArtisanBrowseController extends Controller
{
    /**
     * Display a listing of artisans.
     */
    public function index(Request $request)
    {
        $query = Artisan::with('user', 'category', 'skills')
            ->where('is_verified', true)
            ->where('is_active', true);

        // Category filter
        if ($request->filled('category')) {
            $query->where('category_id', $request->category);
        }

        // Search by name or bio
        if ($request->filled('search')) {
            $searchTerm = $request->search;
            $query->where(function($q) use ($searchTerm) {
                $q->whereHas('user', function($userQuery) use ($searchTerm) {
                    $userQuery->where('name', 'like', "%{$searchTerm}%");
                })
                ->orWhere('bio', 'like', "%{$searchTerm}%");
            });
        }

        // Rating filter
        if ($request->filled('rating')) {
            $query->where('average_rating', '>=', $request->rating);
        }

        // Price range filter
        if ($request->filled('min_price')) {
            $query->where('hourly_rate', '>=', $request->min_price);
        }
        if ($request->filled('max_price')) {
            $query->where('hourly_rate', '<=', $request->max_price);
        }

        // Availability filter
        if ($request->filled('availability')) {
            $query->where('availability', $request->availability);
        }

        // Sorting
        $sortBy = $request->get('sort', 'best_match');
        switch ($sortBy) {
            case 'highest_rated':
                $query->orderBy('average_rating', 'desc');
                break;
            case 'most_reviews':
                $query->withCount('reviews')->orderBy('reviews_count', 'desc');
                break;
            case 'lowest_price':
                $query->orderBy('hourly_rate', 'asc');
                break;
            case 'highest_price':
                $query->orderBy('hourly_rate', 'desc');
                break;
            default: // best_match
                $query->orderBy('average_rating', 'desc')
                      ->orderBy('total_jobs_completed', 'desc');
        }

        $artisans = $query->paginate(12)->withQueryString();

        // Get all categories for filter
        $categories = Category::withCount(['artisans' => function($query) {
            $query->where('is_verified', true)->where('is_active', true);
        }])->get();

        // Get total count for display
        $totalArtisans = Artisan::where('is_verified', true)
            ->where('is_active', true)
            ->count();

        return view('browse-artisans', compact('artisans', 'categories', 'totalArtisans'));
    }

    /**
     * Display a specific artisan profile.
     */
    public function show(Artisan $artisan)
    {
        // Load relationships
        $artisan->load([
            'user',
            'category',
            'skills',
            'portfolioPhotos',
            'reviews' => function($query) {
                $query->latest()->limit(10);
            },
            'reviews.user',
            'reviews.job'
        ]);

        // Calculate rating distribution
        $ratingDistribution = [
            5 => $artisan->reviews()->where('rating', 5)->count(),
            4 => $artisan->reviews()->where('rating', 4)->count(),
            3 => $artisan->reviews()->where('rating', 3)->count(),
            2 => $artisan->reviews()->where('rating', 2)->count(),
            1 => $artisan->reviews()->where('rating', 1)->count(),
        ];

        // Get completed jobs count
        $completedJobsCount = $artisan->bids()
            ->where('status', 'accepted')
            ->whereHas('job', function($query) {
                $query->where('status', 'completed');
            })
            ->count();

        return view('artisans.show', compact('artisan', 'ratingDistribution', 'completedJobsCount'));
    }
}