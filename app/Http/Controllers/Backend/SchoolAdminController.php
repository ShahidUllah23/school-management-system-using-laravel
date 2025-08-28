<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class SchoolAdminController extends Controller
{
    public function school_admin_list()
    {
        $data['getRecord'] = User::getSchoolAdmin(Auth::user()->id, Auth::user()->is_admin);
        $data['meta_title'] = 'School Admin';
        return view('backend.school_admin.list', $data);
    }

    public function create_school_admin()
    {
        $data['getSchool'] = User::getSchoolAll();
        $data['meta_title'] = 'Create School Admin';
        return view('backend.school_admin.create', $data);
    }

    public function insert_school_admin(Request $request)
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
        $user->is_admin = 4;

        if (Auth::user()->is_admin == 1 || Auth::user()->is_admin == 2) {
            $user->created_by_id = $request->school_id;
        } else {
            $user->created_by_id      = Auth::user()->id;
        }
         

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

        return redirect('panel/school_admin')->with('success', 'School Admin created successfully.');
    }

    public function edit_school_admin($id)
    {
        $data['getRecord'] = User::getSingle($id);
        $data['meta_title'] = 'Edit School Admin';
        return view('backend.school_admin.edit', $data);
    }

    public function update_school_admin(Request $request, $id)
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

        return redirect('panel/school_admin')->with('success', 'School Admin updated successfully.');
    }

    public function delete_school_admin($id)
    {
        $user = User::getSingle($id);
        $user->is_delete = 1;
        $user->save();
        return redirect()->back()->with('success', 'School Admin deleted successfully.');
    }
}
