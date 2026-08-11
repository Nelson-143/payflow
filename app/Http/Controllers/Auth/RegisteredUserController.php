<?php

namespace app\Http\Controllers\Auth;

use Illuminate\Support\Facades\Log;
use app\Http\Controllers\Controller;
use App\Models\User;
use App\Models\Branch;
use App\Models\Account;
use Illuminate\Auth\Events\Registered;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules;
use app\Models\EmailVerification;
use Illuminate\Support\Facades\Mail;
use App\Mail\auth\VerifyEmail;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;
use Exception;
use Spatie\Permission\Models\Role;

class RegisteredUserController extends Controller
{
    /**
     * Show the registration form.
     */
    public function create()
    {
        return view('auth.register');
    }

    /**
     * Handle the registration request.
     */
    public function store(Request $request): RedirectResponse
    {
        // Validate the registration form inputs
        $request->validate([
            'username' => ['required', 'string', 'max:255', 'unique:users,username'],
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'email', 'max:255', 'unique:users,email'],
            'branch_name' => ['required', 'string', 'max:255'],
            'account_name' => ['required', 'string', 'max:255'],
            'password' => ['required', 'confirmed', Rules\Password::defaults()],
            'terms-of-service' => ['required'],
        ]);

        // Start a database transaction
        DB::beginTransaction();

        try {
            // Create a new account
            $account = Account::create([
                'name' => $request->account_name,
            ]);
            Log::info('Account created', ['account_id' => $account->id]);

            // Create a new branch and associate it with the account
            $branch = Branch::create([
                'name' => $request->branch_name,
                'account_id' => $account->id, // Associate the branch with the account
            ]);
            Log::info('Branch created', ['branch_id' => $branch->id, 'account_id' => $account->id]);

            // Create a new user and associate it with the account and branch
            $user = User::create([
                'uuid' => Str::uuid(),
                'username' => $request->username,
                'name' => $request->name,
                'email' => $request->email,
                'password' => Hash::make($request->password),
                'account_id' => $account->id, // Associate the user with the account
                'branch_id' => $branch->id, // Associate the user with the branch
            ]);
            Log::info('Account owner created', ['user_id' => $user->id, 'account_id' => $account->id]);

            // Log in the newly registered user
            Auth::login($user);

            // Generate and store the email verification token
            $token = Str::random(64);

            EmailVerification::create([
                'user_id' => $user->id,
                'email' => $user->email,
                'token' => hash('sha256', $token),
                'expires_at' => Carbon::now()->addHours(24),
            ]);
            Log::info('Email verification record created', [
                'user_id' => $user->id,
                'email' => $user->email,
            ]);


            // Send the verification email
            try {
                Mail::to($user->email)->send(
                    // ✅ CORRECT - pass array with 'token' key
                    new VerifyEmail(route('verification.verify', ['token' => $token]))
                );
                Log::info('Verification email sent', ['user_id' => $user->id, 'email' => $user->email]);
            } catch (Exception $mailException) {
                Log::error('Error sending verification email', [
                    'user_id' => $user->id,
                    'email' => $user->email,
                    'error' => $mailException->getMessage(),
                ]);
            }

            // This role administers only the newly-created tenant account.
            Role::firstOrCreate(['name' => 'Account Owner', 'guard_name' => 'web']);
            $user->assignRole('Account Owner');

            // Commit the transaction
            DB::commit();

            // Redirect to the dashboard with a notification
            return redirect()->route('dashboard')->with('status', 'Please check your email to verify your account.');
        } catch (Exception $e) {
            // Rollback the transaction in case of an error
            DB::rollBack();

            // Log the error for debugging
            Log::error('Error during registration', [
                'error' => $e->getMessage(),
                'user_data' => [
                    'username' => $request->username,
                    'email' => $request->email,
                    'branch_name' => $request->branch_name,
                    'account_name' => $request->account_name,
                ],
            ]);

            // Redirect back with an error message
            return redirect()->route('register')->withErrors(['error' => 'An error occurred during registration. Please try again.']);
        }
    }
}
