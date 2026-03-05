<?php

namespace App\Http\Controllers\Artisan;

use App\Http\Controllers\Controller;
use App\Models\Artisan;
use App\Models\Category;
use App\Models\Skill;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class ProfileController extends Controller
{
    /**
     * Show the form for editing artisan profile.
     */
    public function edit()
    {
        $user = Auth::user();
        $artisan = $user->artisan;

        // If artisan profile doesn't exist, create one
        if (!$artisan) {
            $artisan = new Artisan(['user_id' => $user->id]);
        }

        $categories = Category::orderBy('name')->get();
        $skills = Skill::orderBy('name')->get();

        $artisan->load('category', 'skills', 'portfolioPhotos', 'certifications');

        return view('artisan-profile', compact('artisan', 'categories', 'skills'));
    }

    /**
     * Update artisan profile.
     */
    public function update(Request $request)
    {
        $user = Auth::user();
        $artisan = $user->artisan ?? new Artisan(['user_id' => $user->id]);

        $validated = $request->validate([
            'category_id' => 'required|exists:categories,id',
            'bio' => 'required|string|min:50|max:500',
            'phone' => 'required|string|max:20',
            'experience_years' => 'required|integer|min:0|max:50',
            'service_areas' => 'required|string',
            'service_radius' => 'required|integer|min:1|max:100',
            'availability' => 'required|in:immediate,1-week,2-weeks,1-month',
            'pricing_type' => 'required|in:per_job,hourly,negotiable',
            'hourly_rate' => 'nullable|numeric|min:0',
            'starting_rate' => 'nullable|numeric|min:0',
            'skills' => 'nullable|array',
            'skills.*' => 'exists:skills,id',
            'avatar' => 'nullable|image|max:5120', // 5MB
            'id_document' => 'nullable|file|mimes:pdf,jpg,jpeg,png|max:10240', // 10MB
            'certifications.*' => 'nullable|file|mimes:pdf,jpg,jpeg,png|max:10240',
        ]);

        // Handle avatar upload
        if ($request->hasFile('avatar')) {
            // Delete old avatar
            if ($artisan->avatar) {
                Storage::disk('public')->delete($artisan->avatar);
            }
            
            $validated['avatar'] = $request->file('avatar')->store('avatars', 'public');
        }

        // Handle ID document upload
        if ($request->hasFile('id_document')) {
            // Delete old document
            if ($artisan->id_document) {
                Storage::disk('public')->delete($artisan->id_document);
            }
            
            $validated['id_document'] = $request->file('id_document')->store('id-documents', 'public');
            
            // Mark as pending verification
            $validated['verification_status'] = 'pending';
        }

        // Update or create artisan profile
        $artisan->fill($validated);
        $artisan->save();

        // Sync skills
        if ($request->has('skills')) {
            $artisan->skills()->sync($request->skills);
        }

        // Handle certifications upload
        if ($request->hasFile('certifications')) {
            foreach ($request->file('certifications') as $file) {
                $path = $file->store('certifications', 'public');
                
                $artisan->certifications()->create([
                    'file_path' => $path,
                    'file_name' => $file->getClientOriginalName(),
                    'file_type' => $file->getClientMimeType(),
                ]);
            }
        }

        return back()->with('success', 'Profile updated successfully!');
    }

    /**
     * Upload portfolio photos.
     */
    public function uploadPortfolio(Request $request)
    {
        $user = Auth::user();
        $artisan = $user->artisan;

        if (!$artisan) {
            return back()->with('error', 'Please complete your profile first.');
        }

        $request->validate([
            'photos.*' => 'required|image|max:10240', // 10MB per photo
        ]);

        // Check portfolio limit (max 10 photos)
        if ($artisan->portfolioPhotos()->count() >= 10) {
            return back()->with('error', 'Maximum 10 portfolio photos allowed.');
        }

        if ($request->hasFile('photos')) {
            foreach ($request->file('photos') as $photo) {
                $path = $photo->store('portfolio', 'public');
                
                $artisan->portfolioPhotos()->create([
                    'file_path' => $path,
                    'file_name' => $photo->getClientOriginalName(),
                ]);
            }
        }

        return back()->with('success', 'Portfolio photos uploaded successfully!');
    }

    /**
     * Delete portfolio photo.
     */
    public function deletePortfolio($id)
    {
        $user = Auth::user();
        $artisan = $user->artisan;

        $photo = $artisan->portfolioPhotos()->findOrFail($id);
        
        // Delete file from storage
        Storage::disk('public')->delete($photo->file_path);
        
        // Delete record
        $photo->delete();

        return response()->json([
            'success' => true,
            'message' => 'Portfolio photo deleted successfully'
        ]);
    }
}