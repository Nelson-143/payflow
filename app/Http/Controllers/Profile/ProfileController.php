<?php
// app/Http/Controllers/Profile/ProfileController.php

namespace App\Http\Controllers\Profile;

use App\Http\Controllers\Controller;
use App\Http\Requests\Profile\ProfileUpdateRequest;
use App\Http\Requests\Profile\AccountUpdateRequest;
use App\Models\User;
use App\Models\Account;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class ProfileController extends Controller
{
    /**
     * Show profile edit page with account settings
     */
    public function edit(Request $request)
    {
        $user = $request->user();
        $account = $user->account;

        // Get statistics for the account
        $stats = [
            'total_employees' => $account->employees()->count(),
            // 'total_branches' => $account->branches()->count(),
            // 'portal_users' => $account->users()->whereNotNull('employee_id')->count(),
        ];

        return view('profile.edit', compact('user', 'account', 'stats'));
    }

    /**
     * Update user profile information
     */
    public function update(ProfileUpdateRequest $request): RedirectResponse
    {
        $user = $request->user();

        $rules = [
            'name' => 'required|max:50',
            'photo' => 'nullable|file|mimes:jpg,jpeg,png,webp|max:1024',
            'email' => 'required|email|max:50|unique:users,email,' . $user->id,
            'username' => 'required|min:4|max:25|alpha_dash|unique:users,username,' . $user->id
        ];

        $validatedData = $request->validate($rules);

        if ($validatedData['email'] != $user->email) {
            $validatedData['email_verified_at'] = null;
        }

        // Handle upload image
        if ($file = $request->file('photo')) {
            $pool = app(\App\Services\AssetPool::class);
            if ($user->photo && str_contains($user->photo, '/')) $pool->delete($user->photo);
            $validatedData['photo'] = $pool->store($file, (int) $user->account_id, 'profile-photos');

        }


        $user->update($validatedData);

        return redirect()
            ->route('profile.edit')
            ->with('success', 'Profile has been updated successfully!');
    }

    /**
     * Update account/company information
     */
    public function updateAccount(AccountUpdateRequest $request): RedirectResponse
    {
        $user = $request->user();
        $account = $user->account;

        $validatedData = $request->validated();

        // Handle logo upload
        if ($file = $request->file('logo')) {
            $pool = app(\App\Services\AssetPool::class);
            if ($account->logo && str_contains($account->logo, '/')) $pool->delete($account->logo);
            $validatedData['logo'] = $pool->store($file, (int) $account->id, 'logos');

        }

        // Update account
        $account->update($validatedData);

        return redirect()
            ->route('profile.edit')
            ->with('success', 'Company information has been updated successfully!');
    }

    /**
     * Show company settings page
     */
    public function companySettings(Request $request)
    {
        $user = $request->user();
        $account = $user->account;

        return view('profile.company-settings', compact('user', 'account'));
    }

    /**
     * Update company settings (region, etc.)
     */
    public function updateCompanySettings(Request $request): RedirectResponse
    {
        $user = $request->user();
        $account = $user->account;

        $validated = $request->validate([
            'region' => 'required|in:mainland,zanzibar',
            'timezone' => 'required|string|max:50',
            'currency' => 'required|string|max:10',
            'language' => 'required|string|max:10',
            'date_format' => 'required|string|max:20',
            'week_start' => 'required|in:monday,sunday',
        ]);

        $account->update($validated);

        return redirect()
            ->route('profile.company-settings')
            ->with('success', 'Company settings have been updated successfully!');
    }

    /**
     * Show store settings page
     */
    public function storeSettings()
    {
        $user = auth()->user();

        return view('profile.store-settings', compact('user'));
    }

    /**
     * Update store settings
     */
    public function updateStoreSettings(Request $request): RedirectResponse
    {
        $request->validate([
            'store_name' => 'required|max:50',
            'store_address' => 'required|max:255',
            'store_phone' => 'required|min:10|max:20',
            'store_email' => 'required|email|max:50|unique:users,store_email,' . auth()->id(),
        ]);

        User::find(auth()->id())->update([
            'store_name' => $request->store_name,
            'store_address' => $request->store_address,
            'store_phone' => $request->store_phone,
            'store_email' => $request->store_email,
        ]);

        return redirect()
            ->route('profile.store-settings')
            ->with('success', 'Store information has been updated successfully!');
    }

    /**
     * Show billing settings page
     */
    public function billingSettings(Request $request)
    {
        $user = $request->user();
        $account = $user->account;

        return view('profile.billing-settings', compact('user', 'account'));
    }

    /**
     * Update subscription plan
     */
    public function updateSubscription(Request $request): RedirectResponse
    {
        $user = $request->user();
        $account = $user->account;

        $request->validate([
            'subscription_plan' => 'required|in:basic,professional,enterprise',
        ]);

        $account->update([
            'subscription_plan' => $request->subscription_plan,
        ]);

        return redirect()
            ->route('profile.billing-settings')
            ->with('success', 'Subscription plan has been updated successfully!');
    }

    /**
     * Delete user account
     */
    public function destroy(Request $request): RedirectResponse
    {
        $request->validateWithBag('userDeletion', [
            'password' => ['required', 'current_password'],
        ]);

        $user = $request->user();

        Auth::logout();

        $user->delete();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->to('/');
    }
}
