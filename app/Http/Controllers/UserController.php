<?php

namespace app\Http\Controllers;

use app\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use app\Http\Requests\User\StoreUserRequest;
use app\Http\Requests\User\UpdateUserRequest;

class UserController extends Controller
{
    public function index(Request $request)
    {
        $users = User::query()
            ->select(['id', 'uuid', 'name', 'username', 'email', 'photo', 'account_id', 'created_at'])
            ->where('account_id', auth()->user()->account_id)
            ->orderBy('name')
            ->paginate($request->get('perPage', 25));

        return view('users.index', [
            'users' => $users
        ]);
    }

    public function create()
    {
        return view('users.create');
    }

    public function store(StoreUserRequest $request)
    {
        $validated = $request->safe()->except(['photo', 'password_confirmation']);
        $validated['password'] = Hash::make($validated['password']);
        $validated['account_id'] = auth()->user()->account_id;

        $user = User::create($validated);

        /**
         * Handle upload an image
         */
        if($request->hasFile('photo')){
            $file = $request->file('photo');
            $filename = hexdec(uniqid()).'.'.$file->getClientOriginalExtension();

            $file->storeAs('profile/', $filename, 'public');
            $user->update([
                'photo' => $filename
            ]);
        }

        return redirect()
            ->route('users.index')
            ->with('success', 'New User has been created!');
    }

    public function show(User $user)
    {
        $this->authorizeAccountUser($user);

        return view('users.show', [
           'user' => $user
        ]);
    }

    public function edit(User $user)
    {
        $this->authorizeAccountUser($user);

        return view('users.edit', [
            'user' => $user
        ]);
    }

    public function update(UpdateUserRequest $request, User $user)
    {
        $this->authorizeAccountUser($user);

//        if ($validatedData['email'] != $user->email) {
//            $validatedData['email_verified_at'] = null;
//        }

        $user->update($request->safe()->except(['photo']));

        /**
         * Handle upload image with Storage.
         */
        if($request->hasFile('photo')){

            // Delete Old Photo
            if ($user->photo && Storage::disk('public')->exists('profile/' . $user->photo)) {
                Storage::disk('public')->delete('profile/' . $user->photo);
            }

            // Prepare New Photo
            $file = $request->file('photo');
            $fileName = hexdec(uniqid()).'.'.$file->getClientOriginalExtension();

            // Store an image to Storage
            $file->storeAs('profile/', $fileName, 'public');

            // Save DB
            $user->update([
                'photo' => $fileName
            ]);
        }

        return redirect()
            ->route('users.index')
            ->with('success', 'User has been updated!');
    }

    public function updatePassword(Request $request, String $username)
    {
        # Validation
        $validated = $request->validate([
            'password' => 'required|confirmed|min:8',
        ]);

        # Update the new Password
        $user = User::where('account_id', auth()->user()->account_id)
            ->where('username', $username)
            ->orWhere(function ($query) use ($username) {
                $query->where('account_id', auth()->user()->account_id)
                    ->where('name', $username);
            })
            ->firstOrFail();

        $user->update([
            'password' => Hash::make($validated['password'])
        ]);

        return redirect()
            ->route('users.index')
            ->with('success', 'User has been updated!');
    }

    public function destroy(User $user)
    {
        $this->authorizeAccountUser($user);

        /**
         * Delete photo if exists.
         */
        if ($user->photo && Storage::disk('public')->exists('profile/' . $user->photo)) {
            Storage::disk('public')->delete('profile/' . $user->photo);
        }

        $user->delete();

        return redirect()
            ->route('users.index')
            ->with('success', 'User has been deleted!');
    }

    private function authorizeAccountUser(User $user): void
    {
        abort_unless($user->account_id === auth()->user()->account_id, 403);
    }
}
