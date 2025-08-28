<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use App\Models\ClassModel;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class ParentController extends Controller
{
    public function my_student($parent_id){
        $data['getMyStudent'] = User::getStudent(Auth::user()->id, Auth::user()->is_admin);
        $data['getRecord'] = User::getParentMyStudent($parent_id);
        $data['meta_title'] = 'My Student';
        $data['parent_id'] = $parent_id;
        return view('backend.parent.my_student', $data);
    }

    public function add_student($student_id, $parent_id){
        $user = User::getSingle($student_id);
        $user->parent_id = $parent_id;
        $user->save();
        return redirect()->back()->with('success', 'Student successfully assign.');
    }

    public function my_student_delete($student_id){
        $user = User::getSingle($student_id);
        $user->parent_id = null;
        $user->save();
        return redirect()->back()->with('success', 'Student successfully unassign.');
    }


    public function parent_list()
    {
        $data['getRecord'] = User::getParent(Auth::user()->id, Auth::user()->is_admin);
        $data['meta_title'] = 'Parent';
        return view('backend.parent.list', $data);
    }

    public function create_parent()
    {

        $data['getSchool'] = User::getSchoolAll();
        $data['meta_title'] = 'Create Parent';
        return view('backend.parent.create', $data);
    }

    public function insert_parent(Request $request)
    {
        $request->validate([
            'name'        => 'required|string|max:255',
            'last_name'         => 'required|string|max:255',
            'gender'            => 'required|in:Male,Female',
            'phone_number'      => 'nullable|string|max:20',
            'email'             => 'required|email|unique:users,email',
            'password'          => 'required|string|min:6',
            'status'            => 'required|in:0,1',
            'address'           => 'nullable|string',
            'permanent_address' => 'nullable|string',
            'school_logo'     => 'nullable|image|mimes:jpg,jpeg,png|max:2048',

        ]);

        $student = new User(); // assuming User model is also used for students
        $student->name              = $request->name;
        $student->last_name         = $request->last_name;
        $student->gender            = $request->gender;
        $student->phone_number      = $request->phone_number;
        $student->occupation      = $request->occupation;
        $student->email             = $request->email;
        $student->password          = Hash::make($request->password);
        $student->address           = $request->address;
        $student->permanent_address = $request->permanent_address;
        $student->status            = $request->status;
        $student->is_admin          = 7; // Parent role

        if (Auth::user()->is_admin == 1 || Auth::user()->is_admin == 2) {
            $student->created_by_id = $request->school_id;
        } else {
            $student->created_by_id = Auth::user()->id;
        }

        // Handle profile photo
        if ($request->hasFile('school_logo')) {
            $file = $request->file('school_logo');
            $filename = Str::random(12) . '.' . $file->getClientOriginalExtension();
            $file->move(public_path('upload/profile/'), $filename);
            $student->school_logo = $filename;
        }

        $student->save();

        return redirect('panel/parent')->with('success', 'Parent created successfully.');
    }

    public function edit_parent($id)
    {
        $data["getRecord"] = User::getSingle($id);
        $data['meta_title'] = 'Edit Parent';
        return view('backend.parent.edit', $data);
    }

    public function update_Parent(Request $request, $id)
    {
        $request->validate([
            'name'              => 'required|string|max:255',
            'last_name'         => 'required|string|max:255',
            'gender'            => 'required|in:Male,Female',
            'phone_number'      => 'nullable|string|max:20',
            'email'             => 'required|email|unique:users,email,' . $id,
            'password'          => 'nullable|string|min:6',
            'status'            => 'required|in:0,1',
            'address'           => 'nullable|string',
            'permanent_address' => 'nullable|string',
            'school_logo'       => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
        ]);

        $student = User::findOrFail($id);

        $student->name              = $request->name;
        $student->last_name         = $request->last_name;
        $student->gender            = $request->gender;
        $student->phone_number      = $request->phone_number;
        $student->occupation      = $request->occupation;
        $student->email             = $request->email;
        $student->address           = $request->address;
        $student->permanent_address = $request->permanent_address;
        $student->status            = $request->status;
        $student->is_admin          = 7; // Parent role


        if (!empty($request->password)) {
            $student->password = Hash::make($request->password);
        }

        if (Auth::user()->is_admin == 1 || Auth::user()->is_admin == 2) {
            $student->created_by_id = $request->school_id;
        } else {
            $student->created_by_id = Auth::user()->id;
        }

        // Handle profile photo update
        if ($request->hasFile('school_logo')) {
            $file = $request->file('school_logo');
            $filename = Str::random(12) . '.' . $file->getClientOriginalExtension();
            $file->move(public_path('upload/profile/'), $filename);
            $student->school_logo = $filename;
        }

        $student->save();

        return redirect('panel/parent')->with('success', 'Parent updated successfully.');
    }

    public function delete_Parent($id)
    {
        $user = User::getSingle($id);
        $user->is_delete = 1;
        $user->save();
        return redirect()->back()->with('success', 'Parent deleted successfully.');
    }
}
