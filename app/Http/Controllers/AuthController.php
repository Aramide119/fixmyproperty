<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\VerificationCode;
use App\Notifications\SendVerificationCode;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Notification;
use Illuminate\Validation\Rules;

class AuthController extends Controller
{
    /**
     * Show client login form (email input).
     */
    public function showClientLogin()
    {
        return view('auth.client-login');
    }

    /**
     * Show artisan login form (email input).
     */
    public function showArtisanLogin()
    {
        return view('auth.artisan-login');
    }

    /**
     * Show client registration form.
     */
    public function showClientRegister()
    {
        return view('auth.client-register');
    }

    /**
     * Show artisan registration form.
     */
    public function showArtisanRegister()
    {
        return view('auth.artisan-register');
    }

    /**
     * Send verification code for client login.
     */
    public function sendClientLoginCode(Request $request)
    {
        $request->validate([
            'email' => ['required', 'email', 'exists:users,email'],
        ]);

        // Check if user is a client
        $user = User::where('email', $request->email)->first();
        if ($user->user_type == 'client') {
                   // Generate and send verification code
        $verification = VerificationCode::createForEmail($request->email, 'login', 'client');
        
        Notification::route('mail', $request->email)
            ->notify(new SendVerificationCode($verification->code, 'login', 'client'));

        // Store email in session for verification step
        session(['verification_email' => $request->email, 'verification_type' => 'client_login']);

        return redirect()->route('client.verify.show')
            ->with('success', 'A verification code has been sent to your email.');
        }
      if ($user->user_type == 'artisan') {
            // Generate and send verification code
        $verification = VerificationCode::createForEmail($request->email, 'login', 'artisan');
        
        Notification::route('mail', $request->email)
            ->notify(new SendVerificationCode($verification->code, 'login', 'artisan'));

        // Store email in session for verification step
        session(['verification_email' => $request->email, 'verification_type' => 'artisan_login']);

        return redirect()->route('client.verify.show')
            ->with('success', 'A verification code has been sent to your email.');
        }

          return back()->withErrors([
                'email' => 'This email is not registered.',
            ])->onlyInput('email');

    }



    /**
     * Show client verification code form.
     */
    public function showClientVerify()
    {
        if (!session('verification_email')) {
            return redirect()->route('client.login');
        }

        return view('auth.client-verify');
    }


    /**
     * Verify client login code.
     */
    public function verifyClientLogin(Request $request)
    {
        $request->validate([
            'code' => ['required', 'string', 'size:6'],
        ]);

        $email = session('verification_email');
        $type = session('verification_type');

        if ($email && $type == 'client_login') {
            // Log the user in
            $user = User::where('email', $email)->where('user_type', 'client')->first();
            Auth::login($user, true); // Remember user

            // Clear session
            session()->forget(['verification_email', 'verification_type']);

            return redirect()->route('client.dashboard')
                ->with('success', 'Welcome back!');
        }

        if ($email && $type == 'artisan_login') {
              $user = User::where('email', $email)->where('user_type', 'artisan')->first();
            Auth::login($user, true); // Remember user

            // Clear session
            session()->forget(['verification_email', 'verification_type']);

            return redirect()->route('artisan.dashboard')
                ->with('success', 'Welcome back!');
        }
         return redirect()->route('client.login')
                ->withErrors(['code' => 'Session expired. Please try again.']);

    }



    /**
     * Handle client registration - Step 1: Basic info and send code.
     */
    public function clientRegister(Request $request)
    {
        $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'email', 'max:255', 'unique:users'],
            'phone' => ['required', 'string', 'max:20'],
            'password' => ['required', 'confirmed', Rules\Password::defaults()],
        ]);

        // Store registration data in session
        session([
            'registration_data' => [
                'name' => $request->name,
                'email' => $request->email,
                'phone' => $request->phone,
                'password' => $request->password,
                'user_type' => 'client',
            ],
            'verification_email' => $request->email,
            'verification_type' => 'client_register',
        ]);

        // Generate and send verification code
        $verification = VerificationCode::createForEmail($request->email, 'register', 'client');
        
        Notification::route('mail', $request->email)
            ->notify(new SendVerificationCode($verification->code, 'register', 'client'));

        return redirect()->route('client.verify.show')
            ->with('success', 'A verification code has been sent to your email.');
    }

    /**
     * Handle artisan registration - Step 1: Basic info and send code.
     */
    public function artisanRegister(Request $request)
    {
        $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'email', 'max:255', 'unique:users'],
            'phone' => ['required', 'string', 'max:20'],
            'password' => ['required', 'confirmed', Rules\Password::defaults()],
        ]);

        // Store registration data in session
        session([
            'registration_data' => [
                'name' => $request->name,
                'email' => $request->email,
                'phone' => $request->phone,
                'password' => $request->password,
                'user_type' => 'artisan',
            ],
            'verification_email' => $request->email,
            'verification_type' => 'artisan_register',
        ]);

        // Generate and send verification code
        $verification = VerificationCode::createForEmail($request->email, 'register', 'artisan');
        
        Notification::route('mail', $request->email)
            ->notify(new SendVerificationCode($verification->code, 'register', 'artisan'));

        return redirect()->route('artisan.verify.show')
            ->with('success', 'A verification code has been sent to your email.');
    }

    /**
     * Complete client registration after code verification.
     */
    public function completeClientRegistration(Request $request)
    {
        $request->validate([
            'code' => ['required', 'string', 'size:6'],
        ]);

        $email = session('verification_email');
        $type = session('verification_type');
        $registrationData = session('registration_data');

        if (!$email || $type !== 'client_register' || !$registrationData) {
            return redirect()->route('client.register')
                ->withErrors(['code' => 'Session expired. Please try again.']);
        }

        // Verify the code
        if (!VerificationCode::verify($email, $request->code, 'register', 'client')) {
            return back()->withErrors([
                'code' => 'Invalid or expired verification code.',
            ])->onlyInput('code');
        }

        // Create the user
        $user = User::create([
            'name' => $registrationData['name'],
            'email' => $registrationData['email'],
            'phone' => $registrationData['phone'],
            'password' => Hash::make($registrationData['password']),
            'user_type' => 'client',
            'is_active' => true,
            'email_verified_at' => now(), // Email is verified via code
        ]);

        // Log the user in
        Auth::login($user);

        // Clear session
        session()->forget(['verification_email', 'verification_type', 'registration_data']);

        return redirect()->route('client.dashboard')
            ->with('success', 'Welcome to Fix My Property! Your account has been created successfully.');
    }

    /**
     * Complete artisan registration after code verification.
     */
    public function completeArtisanRegistration(Request $request)
    {
        $request->validate([
            'code' => ['required', 'string', 'size:6'],
        ]);

        $email = session('verification_email');
        $type = session('verification_type');
        $registrationData = session('registration_data');

        if (!$email || $type !== 'artisan_register' || !$registrationData) {
            return redirect()->route('artisan.register')
                ->withErrors(['code' => 'Session expired. Please try again.']);
        }

        // Verify the code
        if (!VerificationCode::verify($email, $request->code, 'register', 'artisan')) {
            return back()->withErrors([
                'code' => 'Invalid or expired verification code.',
            ])->onlyInput('code');
        }

        // Create the user
        $user = User::create([
            'name' => $registrationData['name'],
            'email' => $registrationData['email'],
            'phone' => $registrationData['phone'],
            'password' => Hash::make($registrationData['password']),
            'user_type' => 'artisan',
            'is_active' => true,
            'email_verified_at' => now(), // Email is verified via code
        ]);

        // Log the user in
        Auth::login($user);

        // Clear session
        session()->forget(['verification_email', 'verification_type', 'registration_data']);

        return redirect()->route('artisan.profile.edit')
            ->with('success', 'Welcome! Please complete your profile to start receiving job opportunities.');
    }

    /**
     * Resend verification code.
     */
    public function resendCode(Request $request)
    {
        $email = session('verification_email');
        $type = session('verification_type');

        if (!$email || !$type) {
            return back()->withErrors(['error' => 'Session expired. Please start over.']);
        }

        // Determine the verification type and user type
        [$userType, $action] = explode('_', $type);
        
        // Generate and send new code
        $verification = VerificationCode::createForEmail($email, $action, $userType);
        
        Notification::route('mail', $email)
            ->notify(new SendVerificationCode($verification->code, $action, $userType));

        return back()->with('success', 'A new verification code has been sent to your email.');
    }

    /**
     * Handle logout.
     */
    public function logout(Request $request)
    {
        $userType = Auth::user()->user_type;

        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        // Redirect based on user type
        if ($userType === 'artisan') {
            return redirect()->route('artisan.login')->with('success', 'You have been logged out successfully.');
        }

        return redirect()->route('client.login')->with('success', 'You have been logged out successfully.');
    }
}