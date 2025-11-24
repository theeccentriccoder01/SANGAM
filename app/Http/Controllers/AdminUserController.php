<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Maatwebsite\Excel\Facades\Excel;
use App\Imports\UsersImport;
use Illuminate\Validation\Rule;

class AdminUserController extends Controller
{
    public function index()
    {
        $users = User::all();
        return view('admin.users.index', compact('users'));
    }

    public function show(User $user)
    {
        // Basic stats and recent activity
        $posts = method_exists($user, 'posts')
            ? $user->posts()
                ->notHidden()
                ->withCount([
                    'likes',
                    'comments as comments_count' => function($q){ $q->notHidden(); }
                ])
                ->latest()
                ->limit(10)
                ->get()
            : collect();
        $comments = method_exists($user, 'comments') ? $user->comments()->latest()->limit(10)->get() : collect();

        $overview = [
            'email' => $user->email,
            'user_type' => $user->user_type,
            'department' => $user->department,
            'current_course' => $user->current_course,
            'onboarding_completed' => (bool)$user->onboarding_completed,
            'profile_completion_percentage' => $user->profile_completion_percentage,
            'last_login_at' => $user->last_login_at,
            'login_count' => $user->login_count,
            'banned' => (bool)$user->banned,
            'is_verified' => (bool)$user->is_verified,
        ];

        return view('admin.users.show', compact('user','overview','posts','comments'));
    }


    public function store(Request $request)
    {
        try {
            $validatedData = $request->validate([
                'name' => [
                    'required',
                    'string',
                    'min:2',
                    'max:255',
                    'regex:/^[a-zA-Z\s\.\-\']+$/' // Only letters, spaces, dots, hyphens, apostrophes
                ],
                'email' => [
                    'required',
                    'email:rfc,dns',
                    'unique:users,email',
                    'max:255'
                ],
                'password' => [
                    'required',
                    'min:6',
                    'max:255',
                    // Complexity temporarily relaxed (no regex) – revisit later for stronger policy
                ],
                'user_type' => [
                    'required',
                    Rule::in(['student', 'alumni', 'faculty'])
                ],
                'registration_number' => [
                    'nullable',
                    'string',
                    'unique:users,registration_number',
                    'required_if:user_type,student',
                    'regex:/^[A-Z0-9]{6,12}$/' // 6-12 characters, uppercase letters and numbers only
                ],
            ], [
                // Custom error messages
                'name.required' => 'Full name is required.',
                'name.min' => 'Name must be at least 2 characters long.',
                'name.regex' => 'Name can only contain letters, spaces, dots, hyphens, and apostrophes.',
                'email.email' => 'Please provide a valid email address.',
                'email.unique' => 'This email address is already registered.',
                'password.min' => 'Password must be at least 8 characters long.',
                // Removed complexity message (regex disabled)
                'user_type.required' => 'Please select a user type.',
                'user_type.in' => 'User type must be student, alumni, or faculty.',
                'registration_number.required_if' => 'Registration number is required for students.',
                'registration_number.unique' => 'This registration number is already in use.',
                'registration_number.regex' => 'Registration number must be 6-12 characters long and contain only uppercase letters and numbers.',
            ]);

            // Additional validation based on user type
            if ($validatedData['user_type'] === 'student' && empty($validatedData['registration_number'])) {
                return back()->withErrors(['registration_number' => 'Registration number is required for students.'])->withInput();
            }

            $user = User::create([
                'name' => $validatedData['name'],
                'email' => strtolower($validatedData['email']),
                'password' => Hash::make($validatedData['password']),
                'user_type' => $validatedData['user_type'],
                'registration_number' => $validatedData['registration_number'] ?? null,
                'is_admin' => false, // Explicitly set to false for new users
            ]);

            return redirect()->back()->with('success', 'User "' . $user->name . '" added successfully!');

        } catch (\Illuminate\Validation\ValidationException $e) {
            return back()->withErrors($e->errors())->withInput();
        } catch (\Exception $e) {
            Log::error('User creation failed: ' . $e->getMessage());
            return back()->withErrors(['general' => 'Failed to create user. Please try again.'])->withInput();
        }
    }

    public function import(Request $request)
    {
        try {
            $request->validate([
                'csv_file' => [
                    'required',
                    'file',
                    'mimes:csv,txt',
                    'max:5120' // 5MB max file size
                ]
            ], [
                'csv_file.required' => 'Please select a CSV file to import.',
                'csv_file.mimes' => 'File must be a CSV or TXT file.',
                'csv_file.max' => 'File size must not exceed 5MB.',
            ]);

            $importedCount = Excel::import(new UsersImport, $request->file('csv_file'));

            return back()->with('success', 'Users imported successfully from CSV file!');

        } catch (\Illuminate\Validation\ValidationException $e) {
            return back()->withErrors($e->errors());
        } catch (\Maatwebsite\Excel\Validators\ValidationException $e) {
            $failures = $e->failures();
            $errorMessages = [];

            foreach ($failures as $failure) {
                $errorMessages[] = "Row {$failure->row()}: " . implode(', ', $failure->errors());
            }

            return back()->withErrors([
                'import' => 'CSV validation failed:',
                'details' => $errorMessages
            ]);
        } catch (\Exception $e) {
            Log::error('CSV import failed: ' . $e->getMessage());
            return back()->withErrors(['import' => 'Import failed. Please check your CSV format and try again.']);
        }
    }

    public function destroy($id)
    {
        try {
            $user = User::findOrFail($id);

            // Prevent deletion of admin users
            if ($user->is_admin) {
                return redirect()->back()->withErrors(['delete' => 'Cannot delete admin users.']);
            }

            // Prevent self-deletion
            if (Auth::id() === $user->id) {
                return redirect()->back()->withErrors(['delete' => 'You cannot delete your own account.']);
            }

            $userName = $user->name;
            $user->delete();

            return redirect()->back()->with('success', "User '{$userName}' has been removed successfully.");

        } catch (\Illuminate\Database\Eloquent\ModelNotFoundException $e) {
            return redirect()->back()->withErrors(['delete' => 'User not found.']);
        } catch (\Exception $e) {
            Log::error('User deletion failed: ' . $e->getMessage());
            return redirect()->back()->withErrors(['delete' => 'Failed to delete user. Please try again.']);
        }
    }

    public function ban($id)
    {
        try {
            $user = User::findOrFail($id);

            // Prevent banning admin users
            if ($user->is_admin) {
                return redirect()->back()->withErrors(['ban' => 'Cannot ban admin users.']);
            }

            // Prevent self-banning
            if (Auth::id() === $user->id) {
                return redirect()->back()->withErrors(['ban' => 'You cannot ban yourself.']);
            }

            // Toggle banned status
            $user->update(['banned' => !$user->banned]);

            $status = $user->banned ? 'banned' : 'unbanned';

            return redirect()->back()->with('success', "User '{$user->name}' has been {$status} successfully.");

        } catch (\Illuminate\Database\Eloquent\ModelNotFoundException $e) {
            return redirect()->back()->withErrors(['ban' => 'User not found.']);
        } catch (\Exception $e) {
            Log::error('User ban/unban failed: ' . $e->getMessage());
            return redirect()->back()->withErrors(['ban' => 'Failed to update user status. Please try again.']);
        }
    }

    public function unban($id)
    {
        // This method can use the same logic as ban since ban() toggles the status
        return $this->ban($id);
    }

    /**
     * Force logout a user by invalidating all their sessions and revoking tokens.
     */
    public function forceLogout($id)
    {
        try {
            $user = User::findOrFail($id);

            // Prevent self-action and admin-on-admin without explicit policy
            if (Auth::id() === $user->id) {
                return redirect()->back()->withErrors(['force_logout' => 'You cannot force logout yourself.']);
            }
            if ($user->is_admin) {
                return redirect()->back()->withErrors(['force_logout' => 'Cannot force logout another admin.']);
            }

            // Invalidate database sessions for this user (database driver assumed)
            try {
                DB::table(config('session.table', 'sessions'))
                    ->where('user_id', $user->getAuthIdentifier())
                    ->delete();
            } catch (\Throwable $e) {
                Log::warning('Session purge failed for user '.$user->id.': '.$e->getMessage());
            }

            // Revoke API tokens if model supports tokens relation (e.g., Sanctum)
            if (method_exists($user, 'tokens')) {
                try {
                    $user->tokens()->delete();
                } catch (\Throwable $e) {
                    Log::warning('Token revoke failed for user '.$user->id.': '.$e->getMessage());
                }
            }

            return redirect()->back()->with('success', "User '{$user->name}' has been logged out from all devices.");

        } catch (\Illuminate\Database\Eloquent\ModelNotFoundException $e) {
            return redirect()->back()->withErrors(['force_logout' => 'User not found.']);
        } catch (\Exception $e) {
            Log::error('Force logout failed: ' . $e->getMessage());
            return redirect()->back()->withErrors(['force_logout' => 'Failed to force logout user.']);
        }
    }
}
