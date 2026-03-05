<?php

namespace App\Http\Controllers\Client;

use App\Http\Controllers\Controller;
use App\Models\Job;
use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class JobController extends Controller
{
    /**
     * Display a listing of user's jobs.
     */
    public function index()
    {
        $user = Auth::user();
        
        $jobs = Job::where('user_id', $user->id)
            ->with('artisan.user', 'category', 'bids')
            ->orderBy('created_at', 'desc')
            ->paginate(10);

        return view('post-job', compact('jobs'));
    }

    /**
     * Show the form for creating a new job.
     */
    public function create()
    {
        $categories = Category::orderBy('name')->get();
        
        return view('post-job', compact('categories'));
    }

    /**
     * Store a newly created job.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'category_id' => 'required|exists:categories,id',
            'title' => 'required|string|max:255',
            'description' => 'required|string|min:50',
            'location' => 'required|string|max:255',
            'budget_min' => 'required|numeric|min:0',
            'budget_max' => 'nullable|numeric|gt:budget_min',
            'budget_type' => 'required|in:fixed,range,hourly,negotiable',
            'start_date' => 'nullable|date|after_or_equal:today',
            'duration' => 'nullable|string',
            'photos.*' => 'nullable|image|max:10240', // 10MB max per image
        ]);

        $job = new Job($validated);
        $job->user_id = Auth::id();
        $job->status = 'pending';
        $job->save();

        // Handle photo uploads
        if ($request->hasFile('photos')) {
            foreach ($request->file('photos') as $photo) {
                $path = $photo->store('job-photos', 'public');
                
                $job->photos()->create([
                    'file_path' => $path,
                    'file_name' => $photo->getClientOriginalName(),
                ]);
            }
        }

        return redirect()->route('client.jobs.show', $job)
            ->with('success', 'Job posted successfully! You will receive bids from qualified artisans soon.');
    }

    /**
     * Display the specified job.
     */
    public function show(Job $job)
    {
        // Ensure user owns this job
        if ($job->user_id !== Auth::id()) {
            abort(403, 'Unauthorized action.');
        }

        $job->load('category', 'artisan.user', 'bids.artisan.user', 'photos');

        return view('client.jobs.show', compact('job'));
    }

    /**
     * Update the specified job.
     */
    public function update(Request $request, Job $job)
    {
        // Ensure user owns this job
        if ($job->user_id !== Auth::id()) {
            abort(403, 'Unauthorized action.');
        }

        // Can only update pending jobs
        if ($job->status !== 'pending') {
            return back()->with('error', 'Cannot update job that is already in progress or completed.');
        }

        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'required|string|min:50',
            'location' => 'required|string|max:255',
            'budget_min' => 'required|numeric|min:0',
            'budget_max' => 'nullable|numeric|gt:budget_min',
        ]);

        $job->update($validated);

        return back()->with('success', 'Job updated successfully.');
    }

    /**
     * Remove the specified job.
     */
    public function destroy(Job $job)
    {
        // Ensure user owns this job
        if ($job->user_id !== Auth::id()) {
            abort(403, 'Unauthorized action.');
        }

        // Can only delete pending jobs with no accepted bids
        if ($job->status !== 'pending' || $job->bids()->where('status', 'accepted')->exists()) {
            return back()->with('error', 'Cannot delete job that has accepted bids or is in progress.');
        }

        // Delete associated photos
        foreach ($job->photos as $photo) {
            Storage::disk('public')->delete($photo->file_path);
            $photo->delete();
        }

        $job->delete();

        return redirect()->route('client.jobs.index')
            ->with('success', 'Job deleted successfully.');
    }
}