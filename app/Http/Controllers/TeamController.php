<?php
namespace app\Http\Controllers;

use app\Models\User;
use Spatie\Permission\Models\Role;
use Illuminate\Http\Request;
use app\Models\EmailVerification;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Mail;
use app\Mail\auth\VerifyEmail;
use Carbon\Carbon;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\Password;
use App\Models\AccountSubscription;

class TeamController extends Controller
{
    public function __construct()
    {
        $this->middleware(['auth']); // Ensure authentication
    }

    /**
     * Display the team management page (list users & manage them).
     */
    public function index(Request $request)

    {
       
        // Fetch users for the logged-in user's account
        $accountId = auth()->user()->account_id;
        $users = User::with('roles')
            ->where('account_id', $accountId) // Filter by account_id
            ->orderBy('name')
            ->paginate(min(max((int) $request->get('perPage', 25), 10), 100));

        // Fetch roles for the logged-in user's account (if roles are scoped to accounts)
        // Tenant owners may delegate daily work, but cannot create another owner
        // or a platform-level super administrator.
        $roles = Role::whereIn('name', ['Admin', 'User'])->orderBy('name')->get();

        return view('admin.team.index', compact('users', 'roles'));
    }

    /**
     * Store or update a user (handles both create & update).
     */
    public function storeOrUpdate(Request $request)
    {
        $accountId = auth()->user()->account_id;
        $request->validate([
            'name'     => 'required|string|max:255',
            'email'    => 'required|email|unique:users,email,' . $request->user_id,
            'password' => [$request->user_id ? 'nullable' : 'required', 'confirmed', Password::defaults()],
            'role'     => ['required', Rule::in(['Admin', 'User'])],
        ]);

        // Get the logged-in user's account_id
        // If updating an existing user
        if ($request->user_id) {
            $user = User::where('account_id', $accountId) // Ensure the user belongs to the same account
                ->findOrFail($request->user_id);
            abort_if($user->hasAnyRole(['Account Owner', 'Super Admin']), 403, 'The account owner cannot be changed here.');

            $user->update([
                'name'  => $request->name,
                'email' => $request->email,
            ]);

            if ($request->password) {
                $user->update(['password' => Hash::make($request->password)]);
            }

            $user->syncRoles([$request->role]); // Update role
            return redirect()->route('admin.team.index')->with('success', 'User updated successfully.');
        }

        // If creating a new user
        $subscription = AccountSubscription::with('plan')->where('account_id', $accountId)->first();
        if ($subscription?->plan?->user_limit && User::where('account_id', $accountId)->count() >= $subscription->plan->user_limit) {
            return back()->withInput()->with('error', "Your {$subscription->plan->name} plan allows {$subscription->plan->user_limit} users. Upgrade your plan to invite another team member.");
        }

        $user = User::create([
            'uuid'       => Str::uuid(),
            'name'       => $request->name,
            'email'      => $request->email,
            'password'   => Hash::make($request->password),
            'account_id' => $accountId, // Assign the logged-in user's account_id
            'branch_id'  => auth()->user()->branch_id,
        ]);

        // Assign the selected role to the user
        $user->assignRole($request->role);

        // Generate and store the email verification token
        $token = Str::random(64);
        EmailVerification::create([
            'user_id'    => $user->id,
            'email'      => $user->email,
            'token'     => hash('sha256', $token),
            'expires_at' => Carbon::now()->addHours(24),
        ]);

        // Send the verification email
        $verificationUrl = route('verification.verify', ['token' => $token]);
        Mail::to($user->email)->send(new VerifyEmail($verificationUrl));

        return redirect()->route('admin.team.index')->with('success', 'User created successfully. A verification email has been sent.');
    }

    /**
     * Delete a user.
     */
    public function destroy($userUuid)
    {
        $user = User::where('account_id', auth()->user()->account_id)->where('uuid', $userUuid)->firstOrFail();
        abort_if($user->is(auth()->user()), 422, 'You cannot remove your own account.');
        abort_if($user->hasAnyRole(['Account Owner', 'Super Admin']), 403, 'The account owner cannot be removed.');

        $user->delete();
        return redirect()->route('admin.team.index')->with('success', 'User deleted successfully.');
    }
}
