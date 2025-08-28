<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class TeacherController extends Controller
{
    public function teacher_list()
    {
        $data['getRecord'] = User::getTeacher(Auth::user()->id, Auth::user()->is_admin);
        $data['meta_title'] = 'Teacher';
        return view('backend.teacher.list', $data);
    }

    public function create_teacher()
    {
        $data['getSchool'] = User::getSchoolAll();
        $data['meta_title'] = 'Create Teacher';
        return view('backend.teacher.create', $data);
    }

    public function insert_teacher(Request $request)
    {
        $request->validate([
            'name'               => 'required|string|max:255',
            'last_name'          => 'required|string|max:255',
            'gender'             => 'required|in:Male,Female',
            'marital_status'     => 'required|string|max:50',
            'date_of_birth'      => 'required|date',
            'date_of_joining'    => 'required|date',
            'mobile_number'      => 'required|string|max:20',
            'email'              => 'required|email|unique:users,email',
            'password'           => 'required|string|min:6',

        ]);

        $user = new User();
        $user->name               = $request->name;
        $user->last_name          = $request->last_name;
        $user->gender             = $request->gender;
        $user->marital_status     = $request->marital_status;
        $user->date_of_birth      = $request->date_of_birth;
        $user->date_of_joining    = $request->date_of_joining;
        $user->phone_number       = $request->mobile_number;
        $user->email              = $request->email;
        $user->password           = Hash::make($request->password);
        $user->status             = $request->status;
        $user->address            = $request->address;
        $user->permanent_address  = $request->permanent_address;
        $user->qualification      = $request->qualification;
        $user->work_experience    = $request->work_experience;
        $user->note               = $request->note;
        $user->is_admin           = 5;
        if (Auth::user()->is_admin == 1 || Auth::user()->is_admin == 2) {
            $user->created_by_id = $request->school_id;
        } else {
            $user->created_by_id      = Auth::user()->id;
        }


        if ($request->hasFile('school_logo')) {
            $file = $request->file('school_logo');
            $filename = Str::random(12) . '.' . $file->getClientOriginalExtension();
            $file->move(public_path('upload/profile/'), $filename);
            $user->school_logo = $filename;
        }

        $user->save();

        return redirect('panel/teacher')->with('success', 'Teacher created successfully.');
    }

    public function edit_teacher($id)
    {
        $data['getRecord'] = User::getSingle($id);
        $data['meta_title'] = 'Edit Teacher';
        return view('backend.teacher.edit', $data);
    }

    public function update_teacher(Request $request, $id)
    {
        // Get user first so we can use $user->id in validation
        $user = User::getSingle($id);

        // Now validate the input
        $request->validate([
            'name'               => 'required|string|max:255',
            'last_name'          => 'required|string|max:255',
            'gender'             => 'nullable|in:Male,Female',
            'marital_status'     => 'nullable|string|max:50',
            'date_of_birth'      => 'nullable|date',
            'date_of_joining'    => 'nullable|date',
            'mobile_number'      => 'nullable|string|max:20',
            'email' => 'required|email:rfc,dns|unique:users,email,' . $id,
            'password'           => 'nullable|string|min:6',
        ]);

        // Update fields
        $user->name               = $request->name;
        $user->last_name          = $request->last_name;
        $user->gender             = $request->gender;
        $user->marital_status     = $request->marital_status;
        $user->date_of_birth      = $request->date_of_birth;
        $user->date_of_joining    = $request->date_of_joining;
        $user->phone_number       = $request->mobile_number;
        $user->email              = $request->email;

        if (!empty($request->password)) {
            $user->password = Hash::make($request->password);
        }

        $user->status             = $request->status;
        $user->address            = $request->address;
        $user->permanent_address  = $request->permanent_address;
        $user->qualification      = $request->qualification;
        $user->work_experience    = $request->work_experience;
        $user->note               = $request->note;

        // Handle profile image
        if ($request->hasFile('school_logo')) {
            $file = $request->file('school_logo');
            $filename = Str::random(12) . '.' . $file->getClientOriginalExtension();
            $file->move(public_path('upload/profile/'), $filename);
            $user->school_logo = $filename;
        }

        $user->save();

        return redirect('panel/teacher')->with('success', 'Teacher updated successfully.');
    }

    public function delete_teacher($id)
    {
        $user = User::getSingle($id);
        $user->is_delete = 1;
        $user->save();
        return redirect()->back()->with('success', 'Teacher deleted successfully.');
    }
}
