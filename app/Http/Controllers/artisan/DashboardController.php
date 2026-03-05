<?php

namespace App\Http\Controllers\Artisan;

use App\Http\Controllers\Controller;
use App\Models\Job;
use App\Models\Bid;
use App\Models\Artisan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    /**
     * Display artisan dashboard.
     */
    public function index()
    {
        $user = Auth::user();
        $artisan = $user->artisan;

        if (!$artisan) {
            return redirect()->route('artisan.profile.edit')
                ->with('info', 'Please complete your profile to access the dashboard.');
        }

        // Get active jobs (accepted bids)
        $activeJobs = Bid::where('artisan_id', $artisan->id)
            ->where('status', 'accepted')
            ->whereHas('job', function($query) {
                $query->where('status', 'in_progress');
            })
            ->with('job.user', 'job.category')
            ->get();

        // Get completed jobs count
        $completedJobs = Bid::where('artisan_id', $artisan->id)
            ->where('status', 'accepted')
            ->whereHas('job', function($query) {
                $query->where('status', 'completed');
            })
            ->count();

        // Calculate total earnings
        $totalEarnings = Bid::where('artisan_id', $artisan->id)
            ->where('status', 'accepted')
            ->whereHas('job', function($query) {
                $query->where('status', 'completed');
            })
            ->sum('amount');

        // Get new job opportunities (matching artisan's category)
        $newJobs = Job::where('status', 'pending')
            ->where('category_id', $artisan->category_id)
            ->whereDoesntHave('bids', function($query) use ($artisan) {
                $query->where('artisan_id', $artisan->id);
            })
            ->with('user', 'category')
            ->latest()
            ->limit(3)
            ->get();

        // Recent activity
        $recentActivity = collect();
        
        // Add recent bids
        $recentBids = Bid::where('artisan_id', $artisan->id)
            ->latest()
            ->limit(3)
            ->get()
            ->map(function($bid) {
                return [
                    'type' => 'bid',
                    'data' => $bid,
                    'created_at' => $bid->created_at,
                ];
            });
        
        $recentActivity = $recentActivity->merge($recentBids);

        // Add recent reviews
        $recentReviews = $artisan->reviews()
            ->latest()
            ->limit(2)
            ->get()
            ->map(function($review) {
                return [
                    'type' => 'review',
                    'data' => $review,
                    'created_at' => $review->created_at,
                ];
            });
        
        $recentActivity = $recentActivity->merge($recentReviews)
            ->sortByDesc('created_at')
            ->take(5);

        // Statistics
        $stats = [
            'active_jobs' => $activeJobs->count(),
            'completed_jobs' => $completedJobs,
            'total_earnings' => $totalEarnings,
            'average_rating' => $artisan->average_rating ?? 0,
            'total_reviews' => $artisan->reviews()->count(),
        ];

        // Profile completion percentage
        $profileCompletion = $this->calculateProfileCompletion($artisan);

        return view('artisan.dashboard', compact(
            'stats', 
            'newJobs', 
            'activeJobs', 
            'recentActivity',
            'artisan',
            'profileCompletion'
        ));
    }

    /**
     * Display available jobs for artisan.
     */
    public function availableJobs()
    {
        $user = Auth::user();
        $artisan = $user->artisan;

        if (!$artisan) {
            return redirect()->route('artisan.profile.edit')
                ->with('info', 'Please complete your profile first.');
        }

        $jobs = Job::where('status', 'pending')
            ->where('category_id', $artisan->category_id)
            ->whereDoesntHave('bids', function($query) use ($artisan) {
                $query->where('artisan_id', $artisan->id);
            })
            ->with('user', 'category', 'photos')
            ->latest()
            ->paginate(12);

        return view('artisan.jobs.available', compact('jobs'));
    }

    /**
     * Display specific job details.
     */
    public function showJob(Job $job)
    {
        $user = Auth::user();
        $artisan = $user->artisan;

        $job->load('user', 'category', 'photos', 'bids');

        // Check if artisan has already bid
        $existingBid = Bid::where('artisan_id', $artisan->id)
            ->where('job_id', $job->id)
            ->first();

        return view('artisan.jobs.show', compact('job', 'existingBid'));
    }

    /**
     * Submit a bid for a job.
     */
    public function submitBid(Request $request, Job $job)
    {
        $user = Auth::user();
        $artisan = $user->artisan;

        if (!$artisan) {
            return back()->with('error', 'Please complete your profile first.');
        }

        // Check if already bid
        if (Bid::where('artisan_id', $artisan->id)->where('job_id', $job->id)->exists()) {
            return back()->with('error', 'You have already submitted a bid for this job.');
        }

        $validated = $request->validate([
            'amount' => 'required|numeric|min:0',
            'description' => 'required|string|min:50',
            'estimated_duration' => 'required|string',
            'start_date' => 'nullable|date|after_or_equal:today',
        ]);

        $bid = new Bid($validated);
        $bid->job_id = $job->id;
        $bid->artisan_id = $artisan->id;
        $bid->status = 'pending';
        $bid->save();

        // Notify job owner
        $job->user->notify(new \App\Notifications\NewBidReceived($bid));

        return back()->with('success', 'Your bid has been submitted successfully!');
    }

    /**
     * Display artisan's bids.
     */
    public function myBids()
    {
        $user = Auth::user();
        $artisan = $user->artisan;

        $bids = Bid::where('artisan_id', $artisan->id)
            ->with('job.user', 'job.category')
            ->orderBy('created_at', 'desc')
            ->paginate(15);

        return view('artisan.bids', compact('bids'));
    }

    /**
     * Display artisan's accepted/active jobs.
     */
    public function myJobs()
    {
        $user = Auth::user();
        $artisan = $user->artisan;

        $jobs = Bid::where('artisan_id', $artisan->id)
            ->where('status', 'accepted')
            ->with('job.user', 'job.category')
            ->orderBy('updated_at', 'desc')
            ->paginate(15);

        return view('artisan.my-jobs', compact('jobs'));
    }

    /**
     * Display artisan's earnings.
     */
    public function earnings()
    {
        $user = Auth::user();
        $artisan = $user->artisan;

        $earnings = Bid::where('artisan_id', $artisan->id)
            ->where('status', 'accepted')
            ->whereHas('job', function($query) {
                $query->where('status', 'completed');
            })
            ->with('job.user')
            ->orderBy('updated_at', 'desc')
            ->paginate(15);

        $stats = [
            'total_earnings' => $earnings->sum('amount'),
            'this_month' => Bid::where('artisan_id', $artisan->id)
                ->where('status', 'accepted')
                ->whereHas('job', function($query) {
                    $query->where('status', 'completed')
                          ->whereMonth('updated_at', now()->month);
                })
                ->sum('amount'),
            'pending_payments' => Bid::where('artisan_id', $artisan->id)
                ->where('status', 'accepted')
                ->whereHas('job', function($query) {
                    $query->where('status', 'in_progress');
                })
                ->sum('amount'),
        ];

        return view('artisan.earnings', compact('earnings', 'stats'));
    }

    /**
     * Display artisan's reviews.
     */
    public function reviews()
    {
        $user = Auth::user();
        $artisan = $user->artisan;

        $reviews = $artisan->reviews()
            ->with('user', 'job')
            ->orderBy('created_at', 'desc')
            ->paginate(15);

        $stats = [
            'average_rating' => $artisan->average_rating ?? 0,
            'total_reviews' => $reviews->total(),
            'five_star' => $artisan->reviews()->where('rating', 5)->count(),
            'four_star' => $artisan->reviews()->where('rating', 4)->count(),
            'three_star' => $artisan->reviews()->where('rating', 3)->count(),
            'two_star' => $artisan->reviews()->where('rating', 2)->count(),
            'one_star' => $artisan->reviews()->where('rating', 1)->count(),
        ];

        return view('artisan.reviews', compact('reviews', 'stats'));
    }

    /**
     * Calculate profile completion percentage.
     */
    private function calculateProfileCompletion(Artisan $artisan)
    {
        $fields = [
            'bio' => 15,
            'phone' => 10,
            'category_id' => 15,
            'experience_years' => 10,
            'service_areas' => 10,
            'hourly_rate' => 10,
            'is_verified' => 20,
        ];

        $completed = 0;
        $total = array_sum($fields);

        foreach ($fields as $field => $weight) {
            if (!empty($artisan->$field)) {
                $completed += $weight;
            }
        }

        // Portfolio photos
        if ($artisan->portfolioPhotos()->count() >= 3) {
            $completed += 10;
        }

        return min(100, round(($completed / ($total + 10)) * 100));
    }
}