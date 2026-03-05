<?php

namespace App\Http\Controllers;

use App\Models\Artisan;
use App\Models\Category;
use App\Models\Testimonial;
use Illuminate\Http\Request;

class HomeController extends Controller
{
    /**
     * Display the landing page.
     */
    public function index()
    {
        // Get featured artisans (top rated, verified)
        $featuredArtisans = Artisan::with('user', 'category')
            ->where('is_verified', true)
            ->where('is_active', true)
            ->orderBy('average_rating', 'desc')
            ->limit(3)
            ->get();

        // Get all categories
        $categories = Category::withCount('artisans')->get();

        // Get testimonials
        $testimonials = Testimonial::where('is_featured', true)
            ->where('is_approved', true)
            ->latest()
            ->limit(3)
            ->get();

        // Platform statistics
        $stats = [
            'total_artisans' => Artisan::where('is_verified', true)->count(),
            'total_jobs_completed' => \App\Models\Job::where('status', 'completed')->count(),
            'average_rating' => Artisan::where('is_verified', true)->avg('average_rating'),
            'total_clients' => \App\Models\User::where('user_type', 'client')->count(),
        ];

        return view('welcome', compact('featuredArtisans', 'categories', 'testimonials', 'stats'));
    }
}