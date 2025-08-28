<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;


class AdminController extends Controller
{
    public function admin_list()
    {
        $data['getRecord'] = User::getAdmin();
        $data['meta_title'] = 'Admin';
        return view('backend.admin.list', $data);
    }

    public function create_admin()
    {
        $data['meta_title'] = 'Create Admin';
        return view('backend.admin.create', $data);
    }

    public function insert_admin(Request $request)
    {
        // ✅ Validation
        $request->validate([
            'name'         => 'required|string|max:255',
            'email'        => 'required|email|unique:users,email',
            'password'     => 'required|min:5',
            'address'      => 'nullable|string|max:255',
            'status'       => 'required|in:0,1',
            'school_logo'  => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048', // optional and must be image
        ]);

        $user = new User();
        $user->name = trim($request->name);
        $user->email = trim($request->email);
        $user->password = Hash::make(trim($request->password));
        $user->address = trim($request->address);
        $user->status = trim($request->status);
        $user->is_admin = trim($request->is_admin);
        $user->created_by_id = Auth::user()->id;

        // ✅ Handle file upload
        if ($request->hasFile('school_logo')) {
            $ext = $request->file('school_logo')->getClientOriginalExtension();
            $file = $request->file('school_logo');
            $randomStr = date('ymdhis') . Str::random(20);
            $filename = strtolower($randomStr) . '.' . $ext;
            $file->move(public_path('upload/profile/'), $filename);
            $user->school_logo = $filename;
        }

        $user->save();

        return redirect('panel/admin')->with('success', 'Admin created successfully.');
    }

    public function edit_admin($id)
    {
        $data['getRecord'] = User::getSingle($id);
        $data['meta_title'] = 'Edit Admin';
        return view('backend.admin.edit', $data);
    }

    public function update_admin(Request $request, $id)
    {
        $user = User::findOrFail($id);

        // ✅ Validation
        $request->validate([
            'name'        => 'required|string|max:255',
            'email'       => 'required|email|unique:users,email,' . $user->id,
            'password'    => 'nullable|min:5',
            'address'     => 'nullable|string|max:255',
            'status'      => 'required|in:0,1',
            'school_logo' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
        ]);

        // ✅ Assign values
        $user->name    = trim($request->name);
        $user->email   = trim($request->email);
        $user->address = trim($request->address);
        $user->status  = trim($request->status);
        $user->is_admin = trim($request->is_admin);

        // ✅ If password is provided, update it
        if (!empty($request->password)) {
            $user->password = Hash::make(trim($request->password));
        }

        // ✅ Handle file upload
        if ($request->hasFile('school_logo')) {
            $file = $request->file('school_logo');
            $ext = $file->getClientOriginalExtension();
            $randomStr = date('ymdhis') . Str::random(20);
            $filename = strtolower($randomStr) . '.' . $ext;
            $file->move(public_path('upload/profile/'), $filename);
            $user->school_logo = $filename;
        }

        $user->save();

        return redirect('panel/admin')->with('success', 'Admin updated successfully.');
    }

    public function delete_admin($id)
    {
        $user = User::getSingle($id);
        $user->is_delete = 1;
        $user->save();
        return redirect()->back()->with('success', 'Admin deleted successfully.');
    }
}
