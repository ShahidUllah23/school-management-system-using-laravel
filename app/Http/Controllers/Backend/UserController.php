<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth as FacadesAuth;
use Illuminate\Support\Facades\Hash;

class UserController extends Controller
{
    public function change_password(){
        $data['meta_title'] = 'Change Password';
        return view('change_password', $data);
    }


public function update_password(Request $request)
{
    // Validate the form fields
    $request->validate([
        'current_password' => 'required',
        'new_password' => 'required|min:8|confirmed',
    ]);

    $user = User::findOrFail(FacadesAuth::user()->id);

    // Check if current password is correct
    if (!Hash::check($request->current_password, $user->password)) {
        return back()->withErrors(['current_password' => 'Your current password is incorrect.']);
    }

    // Update with new hashed password
    $user->password = Hash::make($request->new_password);
    $user->save();

    return back()->with('success', 'Your password has been updated successfully.');
}

public function edit_profile(){
        $data['meta_title'] = 'Edit Profile';
        return view('edit_profile', $data);
    }

public function update_profile(Request $request)
{
    $request->validate([
        'name'  => 'required|string|max:255',
        'last_name'   => 'nullable|string|max:255',
        'school_logo' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
    ]);

    $user = User::findOrFail(FacadesAuth::id());
    $user->fill($request->only('name', 'last_name'));

    if ($request->hasFile('school_logo')) {
        @unlink(public_path("upload/profile/{$user->school_logo}")); // delete old
        $filename = time() . '_' . uniqid() . '.' . $request->school_logo->extension();
        $request->school_logo->move(public_path('upload/profile'), $filename);
        $user->school_logo = $filename;
    }

    $user->save();

    return back()->with('success', 'Profile updated successfully.');
}

}
