<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Log;
use App\Models\User;

class AuthController extends Controller
{
    public function showLoginForm()
    {
        return view('login-new');
    }

    /**
     * Show registration form (currently redirecting to login if dedicated view not present).
     */
    public function showRegistrationForm()
    {
        // If a dedicated registration view exists, render it; otherwise, reuse login.
        if (view()->exists('register')) {
            return view('register');
        }
        return redirect()->route('login');
    }

    /**
     * Handle user registration.
     */
    public function register(Request $request)
    {
        $data = $request->validate([
            'name' => ['required','string','max:255'],
            'email' => ['required','email:rfc,dns','max:255','unique:users,email'],
            'password' => ['required','string','min:8','confirmed'],
            'user_type' => ['required','in:student,alumni,faculty'],
            'registration_number' => ['nullable','string','max:50'],
        ]);

        $user = User::create([
            'name' => $data['name'],
            'email' => strtolower($data['email']),
            'password' => Hash::make($data['password']),
            'user_type' => $data['user_type'],
            'registration_number' => $data['registration_number'] ?? null,
            'onboarding_completed' => false,
        ]);

        Auth::login($user);
        $request->session()->regenerate();

        return redirect()->route('onboarding.show')->with('success', 'Welcome! Let\'s complete your profile.');
    }

    public function login(Request $request)
    {
        // Validate the credentials (add sane max length to reduce abuse / large payloads)
        $request->validate([
            'identifier' => 'required|string|max:150',
            'password' => 'required|string|max:200',
        ]);

        // Normalize / sanitize inputs
        $identifier = trim($request->input('identifier'));
        $password = $request->input('password'); // password kept as-is (spaces may be intentional)

        // Unified single trip lookup to reduce timing differences (still preserves priority by ordering conditions)
        // We first attempt registration_number, then email (only if valid format), then name.
        $user = User::query()
            ->when(true, function($q) use ($identifier) {
                $q->where('registration_number', $identifier);
            })
            ->when(filter_var($identifier, FILTER_VALIDATE_EMAIL), function($q) use ($identifier) {
                $q->orWhere('email', strtolower($identifier));
            })
            ->orWhere(function($q) use ($identifier) { // final fallback name match
                $q->where('name', $identifier);
            })
            ->first();

        // Check password in a way that reduces timing differences between existing and non-existing users
        // Use a known bcrypt hash as a constant-time fallback when user isn't found
        $passwordValid = $user
            ? Hash::check($password, $user->password)
            : Hash::check($password, '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi'); // hash for 'password'

        // Proceed only if we have a user AND the password matched
        if ($user && $passwordValid) {
            // Check if user is banned
            if ($user->banned) {
                return back()->withErrors([
                    'identifier' => 'Your account has been suspended. Please contact administration.',
                ]);
            }

            // Log the user in (regenerate session ID right after for fixation protection)
            Auth::login($user);
            $request->session()->regenerate();

            // Opportunistically upgrade hash if algorithm / cost changed
            if (Hash::needsRehash($user->password)) {
                try {
                    $user->password = Hash::make($password);
                    $user->save();
                } catch (\Exception $e) {
                    Log::warning('Password rehash failed for user '.$user->id.': '.$e->getMessage());
                }
            }

            // Update login tracking
            $this->updateLoginTracking($user);

            // If admin, force mark onboarding complete & redirect to admin dashboard
            if ($user->is_admin) {
                if (!$user->onboarding_completed) {
                    $user->onboarding_completed = true;
                    $user->save();
                }
                return redirect()->route('admin.dashboard')->with('success', 'Welcome admin, ' . $user->name . '!');
            }

            // Check if user has completed onboarding (non-admin users)
            if (!$user->onboarding_completed) {
                return redirect()->route('onboarding.show')->with('success', 'Welcome! Let\'s set up your profile.');
            }

            // Redirect to normal user dashboard if onboarding is complete
            return redirect()->intended('/dashboard')->with('success', 'Welcome back, ' . $user->name . '!');
        }

        // Login failed (use generic message for all cases)
        return back()->withErrors([
            'identifier' => 'The provided credentials do not match our records.',
        ])->withInput($request->only('identifier'));
    }

    public function logout(Request $request)
    {
        Auth::logout();
        // Invalidate current session & regenerate token to prevent reuse
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect()->route('login')->with('success', 'You have been logged out.');
    }

    /**
     * Update login tracking for user
     */
    private function updateLoginTracking(User $user)
    {
        try {
            $user->update([
                'last_login_at' => now(),
                'login_count' => $user->login_count + 1
            ]);
        } catch (\Exception $e) {
            // Log but don't fail login if tracking fails
            Log::warning('Login tracking update failed: ' . $e->getMessage());
        }
    }
}
