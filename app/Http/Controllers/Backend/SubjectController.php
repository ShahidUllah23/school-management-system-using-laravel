<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use App\Models\SubjectModel;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;


class SubjectController extends Controller
{
    public function subject_list()
    {
        $data['getRecord'] = SubjectModel::getRecord(Auth::user()->id, Auth::user()->is_admin);
        $data['meta_title'] = 'Subject';
        return view('backend.subject.list', $data);
    }

    public function create_subject()
    {
        $data['meta_title'] = 'Create Subject';
        return view('backend.subject.create', $data);
    }

    public function insert_subject(Request $request)
    {

        $save = new SubjectModel();
        $save->name = trim($request->name);
        $save->type = trim($request->type);
        $save->status = trim($request->status);
        $save->created_by_id = Auth::user()->id;
        // ✅ Handle file upload

        $save->save();

        return redirect('panel/subject')->with('success', 'Subject created successfully.');
    }

    public function edit_subject($id)
    {
        $data['getRecord'] = SubjectModel::getSingle($id);
        $data['meta_title'] = 'Edit Subject';
        return view('backend.subject.edit', $data);
    }

    public function update_subject(Request $request, $id)
    {
        $save = SubjectModel::findOrFail($id);
        // ✅ Assign values
        $save->name    = trim($request->name);
        $save->type = trim($request->type);
        $save->status  = trim($request->status);
        $save->save();
        return redirect('panel/subject')->with('success', 'Subject updated successfully.');
    }

    public function delete_subject($id)
    {
        $save = SubjectModel::getSingle($id);
        $save->is_delete = 1;
        $save->save();
        return redirect()->back()->with('success', 'Subject deleted successfully.');
    }

    public function assign_subject_list(){
         $data['getRecord'] = SubjectModel::getRecord(Auth::user()->id, Auth::user()->is_admin);
        $data['meta_title'] = 'Assign Subject';
        return view('backend.assign_subject.list', $data);
    }
}
