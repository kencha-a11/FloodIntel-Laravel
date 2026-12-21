<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;

class ProfileWebController extends Controller
{
    /*
    |--------------------------------------------------------------------------
    | FIELD REPORTER PROFILE
    |--------------------------------------------------------------------------
    */

    public function update(Request $request)
    {
        $user = $request->user();

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => [
                'required',
                'email',
                'max:255',
                Rule::unique('users', 'email')->ignore($user->id),
            ],
            'phone' => ['nullable', 'string', 'max:20'],
        ]);

        $user->name = $validated['name'];
        $user->email = $validated['email'];
        $user->phone = $validated['phone'] ?? null;
        $user->save();

        return redirect()
            ->route('field-reports.index')
            ->with('success', 'Your profile has been updated.')
            ->withFragment('profile');
    }

    public function updatePassword(Request $request)
    {
        $validated = $request->validate([
            'current_password' => ['required', 'current_password'],
            'password' => ['required', 'string', 'min:8', 'confirmed'],
        ]);

        $user = $request->user();

        $user->password = Hash::make($validated['password']);
        $user->save();

        return redirect()
            ->route('field-reports.index')
            ->with('success', 'Your password has been changed.')
            ->withFragment('profile');
    }

    /*
    |--------------------------------------------------------------------------
    | BDRRMO OFFICER PROFILE
    |--------------------------------------------------------------------------
    */

    public function bdrrmoIndex(Request $request)
    {
        $user = $request->user();

        return view('bdrrmo.profile.index', compact('user'));
    }

    public function updateBdrrmo(Request $request)
    {
        $user = $request->user();

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => [
                'required',
                'email',
                'max:255',
                Rule::unique('users', 'email')->ignore($user->id),
            ],
            'phone' => ['nullable', 'string', 'max:20'],
        ]);

        $user->name = $validated['name'];
        $user->email = $validated['email'];
        $user->phone = $validated['phone'] ?? null;
        $user->save();

        return redirect()
            ->route('bdrrmo.profile.index')
            ->with('success', 'Your profile information has been updated.');
    }

    public function updateBdrrmoPassword(Request $request)
    {
        $validated = $request->validate([
            'current_password' => ['required', 'current_password'],
            'password' => ['required', 'string', 'min:8', 'confirmed'],
        ]);

        $user = $request->user();

        $user->password = Hash::make($validated['password']);
        $user->save();

        return redirect()
            ->route('bdrrmo.profile.index')
            ->with('success', 'Your password has been changed successfully.');
    }

    /*
    |--------------------------------------------------------------------------
    | MDRRMO OFFICER PROFILE
    |--------------------------------------------------------------------------
    */

    public function mdrrmoIndex(Request $request)
    {
        $user = $request->user();

        return view('mdrrmo.profile.index', compact('user'));
    }

    public function updateMdrrmo(Request $request)
    {
        $user = $request->user();

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => [
                'required',
                'email',
                'max:255',
                Rule::unique('users', 'email')->ignore($user->id),
            ],
            'phone' => ['nullable', 'string', 'max:30'],
        ]);

        $user->name = $validated['name'];
        $user->email = $validated['email'];
        $user->phone = $validated['phone'] ?? null;
        $user->save();

        return redirect()
            ->route('mdrrmo.profile.index')
            ->with('success', 'Your profile has been updated.');
    }

    public function updateMdrrmoPassword(Request $request)
    {
        $validated = $request->validate([
            'current_password' => ['required', 'current_password'],
            'password' => ['required', 'string', 'min:8', 'confirmed'],
        ]);

        $user = $request->user();

        $user->password = $validated['password'];
        $user->save();

        return redirect()
            ->route('mdrrmo.profile.index')
            ->with('success', 'Your password has been changed.');
    }
}
