<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use App\Models\ClassModel;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class StudentController extends Controller
{
    public function student_list()
    {
        $data['getRecord'] = User::getStudent(Auth::user()->id, Auth::user()->is_admin);
        $data['meta_title'] = 'Student';
        return view('backend.student.list', $data);
    }

    public function getclass(Request $request){
         $getClass = ClassModel::getRecordActive($request->school_id);
         $html = '';
         $html .= '<option value = "" >Select</option>';
         foreach($getClass as $class) {
            $html .= '<option value = "'.$class->id.'" >'.$class->name.'</option>';
         }  

         $json['success'] = $html;
         echo json_encode($json);
    }

    public function create_student()
    {
        $data['getClass'] = ClassModel::getRecordActive(Auth::user()->id);
        $data['getSchool'] = User::getSchoolAll();
        $data['meta_title'] = 'Create Student';
        return view('backend.student.create', $data);
    }

    public function insert_student(Request $request)
    {
        $request->validate([
            'name'        => 'required|string|max:255',
            'last_name'         => 'required|string|max:255',
            'addmission_number'  => 'required|string|max:50|unique:users,addmission_number',
            'roll_number'       => 'nullable|string|max:50',
            'class_id'          => 'required|exists:class,id',
            'gender'            => 'required|in:Male,Female',
            'date_of_birth'     => 'required|date',
            'addmission_date'    => 'required|date',
            'caste'             => 'nullable|string|max:100',
            'religion'          => 'nullable|string|max:100',
            'phone_number'      => 'nullable|string|max:20',
            'email'             => 'required|email|unique:users,email',
            'password'          => 'required|string|min:6',
            'status'            => 'required|in:0,1',
            'blood_group'       => 'nullable|string|max:10',
            'height'            => 'nullable|string|max:10',
            'weight'            => 'nullable|string|max:10',
            'address'           => 'nullable|string',
            'permanent_address' => 'nullable|string',
            'school_logo'     => 'nullable|image|mimes:jpg,jpeg,png|max:2048',

        ]);

        $student = new User(); // assuming User model is also used for students
        $student->name              = $request->name;
        $student->last_name         = $request->last_name;
        $student->addmission_number  = $request->addmission_number;
        $student->roll_number       = $request->roll_number;
        $student->class_id          = $request->class_id;
        $student->gender            = $request->gender;
        $student->date_of_birth     = $request->date_of_birth;
        $student->addmission_date    = $request->addmission_date;
        $student->caste             = $request->caste;
        $student->religion          = $request->religion;
        $student->phone_number      = $request->phone_number;
        $student->email             = $request->email;
        $student->password          = Hash::make($request->password);
        $student->status            = $request->status;
        $student->blood_group       = $request->blood_group;
        $student->height            = $request->height;
        $student->weight            = $request->weight;
        $student->address           = $request->address;
        $student->permanent_address = $request->permanent_address;
        $student->is_admin          = 6; // student role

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

        return redirect('panel/student')->with('success', 'Student created successfully.');
    }

    public function edit_student($id)
    {
        $getRecord = User::getSingle($id);
        $data['getRecord'] = $getRecord;
        $data['getSchool'] = User::getSchoolAll();
        $data['getClass'] = ClassModel::getRecordActive($getRecord->created_by_id);
        $data['meta_title'] = 'Edit Student';
        return view('backend.student.edit', $data);
    }

    public function update_student(Request $request, $id)
    {
        $request->validate([
            'name'              => 'required|string|max:255',
            'last_name'         => 'required|string|max:255',
            'addmission_number' => 'required|string|max:50|unique:users,addmission_number,' . $id,
            'roll_number'       => 'nullable|string|max:50',
            'class_id'          => 'required|exists:class,id',
            'gender'            => 'required|in:Male,Female',
            'date_of_birth'     => 'required|date',
            'addmission_date'   => 'required|date',
            'caste'             => 'nullable|string|max:100',
            'religion'          => 'nullable|string|max:100',
            'phone_number'      => 'nullable|string|max:20',
            'email'             => 'required|email|unique:users,email,' . $id,
            'password'          => 'nullable|string|min:6',
            'status'            => 'required|in:0,1',
            'blood_group'       => 'nullable|string|max:10',
            'height'            => 'nullable|string|max:10',
            'weight'            => 'nullable|string|max:10',
            'address'           => 'nullable|string',
            'permanent_address' => 'nullable|string',
            'school_logo'       => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
        ]);

        $student = User::findOrFail($id);

        $student->name              = $request->name;
        $student->last_name         = $request->last_name;
        $student->addmission_number = $request->addmission_number;
        $student->roll_number       = $request->roll_number;
        $student->class_id          = $request->class_id;
        $student->gender            = $request->gender;
        $student->date_of_birth     = $request->date_of_birth;
        $student->addmission_date   = $request->addmission_date;
        $student->caste             = $request->caste;
        $student->religion          = $request->religion;
        $student->phone_number      = $request->phone_number;
        $student->email             = $request->email;

        if (!empty($request->password)) {
            $student->password = Hash::make($request->password);
        }

        $student->status            = $request->status;
        $student->blood_group       = $request->blood_group;
        $student->height            = $request->height;
        $student->weight            = $request->weight;
        $student->address           = $request->address;
        $student->permanent_address = $request->permanent_address;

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

        return redirect('panel/student')->with('success', 'Student updated successfully.');
    }

     public function delete_student($id)
    {
        $user = User::getSingle($id);
        $user->is_delete = 1;
        $user->save();
        return redirect()->back()->with('success', 'Student deleted successfully.');
    }
}
