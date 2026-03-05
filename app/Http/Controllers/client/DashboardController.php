<?php

namespace App\Http\Controllers\Client;

use App\Http\Controllers\Controller;
use App\Models\Job;
use App\Models\Artisan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    /**
     * Display client dashboard.
     */
    public function index()
    {
        $user = Auth::user();

        // Get user's jobs with various statuses
        $activeJobs = Job::where('user_id', $user->id)
            ->whereIn('status', ['pending', 'in_progress'])
            ->with('artisan.user', 'category')
            ->latest()
            ->get();

        $completedJobs = Job::where('user_id', $user->id)
            ->where('status', 'completed')
            ->count();

        $totalSpent = Job::where('user_id', $user->id)
            ->where('status', 'completed')
            ->sum('final_amount');

        // Get recent jobs for display (last 3)
        $recentJobs = Job::where('user_id', $user->id)
            ->with('artisan.user', 'category', 'bids')
            ->latest()
            ->limit(3)
            ->get();

        // Count new bids on pending jobs
        $newBids = \App\Models\Bid::whereHas('job', function($query) use ($user) {
            $query->where('user_id', $user->id)
                  ->where('status', 'pending');
        })
        ->where('created_at', '>=', now()->subDays(7))
        ->count();

        // Statistics
        $stats = [
            'active_jobs' => $activeJobs->count(),
            'completed_jobs' => $completedJobs,
            'total_spent' => $totalSpent,
            'new_bids' => $newBids,
        ];

        return view('client-dashboard', compact('stats', 'recentJobs', 'activeJobs'));
    }

    /**
     * Display user's favorite artisans.
     */
    public function favorites()
    {
        $user = Auth::user();
        
        $favorites = $user->favoriteArtisans()
            ->with('user', 'category')
            ->paginate(12);

        return view('client.favorites', compact('favorites'));
    }

    /**
     * Add artisan to favorites.
     */
    public function addFavorite(Artisan $artisan)
    {
        $user = Auth::user();
        
        if (!$user->favoriteArtisans()->where('artisan_id', $artisan->id)->exists()) {
            $user->favoriteArtisans()->attach($artisan->id);
        }

        return response()->json([
            'success' => true,
            'message' => 'Artisan added to favorites'
        ]);
    }

    /**
     * Remove artisan from favorites.
     */
    public function removeFavorite(Artisan $artisan)
    {
        $user = Auth::user();
        $user->favoriteArtisans()->detach($artisan->id);

        return response()->json([
            'success' => true,
            'message' => 'Artisan removed from favorites'
        ]);
    }
}