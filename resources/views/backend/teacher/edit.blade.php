@extends('backend.layouts.app')

@section('content')
<!-- START BREADCRUMB -->
<ul class="breadcrumb">
    <li><a href="#">Home</a></li>
    <li class="active">Edit Teacher</li>
</ul>
<!-- END BREADCRUMB -->

<!-- PAGE TITLE -->
<div class="page-title">
    <h2><span class="fa fa-arrow-circle-o-left"></span> Edit Teacher</h2>
</div>
<!-- END PAGE TITLE -->

<!-- PAGE CONTENT WRAPPER -->
<div class="page-content-wrap">
    <div class="row">
        <div class="col-md-12">

            @include('_message')

            <form class="form-horizontal" action="{{ url('panel/teacher/edit/' . $getRecord->id) }}" method="POST" enctype="multipart/form-data">
                @csrf
                <div class="panel panel-default">
                    <div class="panel-heading">
                        <h3 class="panel-title">Edit Teacher</h3>
                    </div>

                    <div class="panel-body">

                        {{-- First & Last Name --}}
                        <div class="form-group">
                            <label class="col-md-3 control-label">Name</label>
                            <div class="col-md-3">
                                <input type="text" name="name" class="form-control" value="{{ $getRecord->name }}" />
                            </div>
                            <div class="col-md-3">
                                <input type="text" name="last_name" class="form-control" value="{{ $getRecord->last_name }}" />
                            </div>
                        </div>

                        {{-- Gender & Marital Status --}}
                        <div class="form-group">
                            <label class="col-md-3 control-label">Gender / Marital Status</label>
                            <div class="col-md-3">
                                <select class="form-control select" name="gender">
                                    <option value="">Select Gender</option>
                                    <option value="Male" {{ $getRecord->gender == 'Male' ? 'selected' : '' }}>Male</option>
                                    <option value="Female" {{ $getRecord->gender == 'Female' ? 'selected' : '' }}>Female</option>
                                </select>
                            </div>
                            <div class="col-md-3">
                                <input type="text" name="marital_status" class="form-control" value="{{ $getRecord->marital_status }}" />
                            </div>
                        </div>

                        {{-- Date of Birth & Joining --}}
                        <div class="form-group">
                            <label class="col-md-3 control-label">Date of Birth / Joining</label>
                            <div class="col-md-3">
                                <input type="date" name="date_of_birth" class="form-control" value="{{ $getRecord->date_of_birth }}" />
                            </div>
                            <div class="col-md-3">
                                <input type="date" name="date_of_joining" class="form-control" value="{{ $getRecord->date_of_joining }}" />
                            </div>
                        </div>

                        {{-- Phone & Email --}}
                        <div class="form-group">
                            <label class="col-md-3 control-label">Phone / Email</label>
                            <div class="col-md-3">
                                <input type="text" name="phone_number" class="form-control" value="{{ $getRecord->phone_number }}" />
                            </div>
                            <div class="col-md-3">
                                <input type="email" name="email" class="form-control" value="{{ $getRecord->email }}" />
                            </div>
                        </div>

                        {{-- Password & Status --}}
                        <div class="form-group">
                            <label class="col-md-3 control-label">Password / Status</label>
                            <div class="col-md-3">
                                <input type="password" name="password" class="form-control" placeholder="Leave blank to keep current" />
                            </div>
                            <div class="col-md-3">
                                <select class="form-control select" name="status">
                                    <option value="1" {{ $getRecord->status == 1 ? 'selected' : '' }}>Active</option>
                                    <option value="0" {{ $getRecord->status == 0 ? 'selected' : '' }}>Inactive</option>
                                </select>
                            </div>
                        </div>

                        {{-- Addresses --}}
                        <div class="form-group">
                            <label class="col-md-3 control-label">Current Address</label>
                            <div class="col-md-6">
                                <textarea class="form-control" name="address">{{ $getRecord->address }}</textarea>
                            </div>
                        </div>
                        <div class="form-group">
                            <label class="col-md-3 control-label">Permanent Address</label>
                            <div class="col-md-6">
                                <textarea class="form-control" name="permanent_address">{{ $getRecord->permanent_address }}</textarea>
                            </div>
                        </div>

                        {{-- Qualification & Experience --}}
                        <div class="form-group">
                            <label class="col-md-3 control-label">Qualification</label>
                            <div class="col-md-6">
                                <textarea class="form-control" name="qualification">{{ $getRecord->qualification }}</textarea>
                            </div>
                        </div>
                        <div class="form-group">
                            <label class="col-md-3 control-label">Work Experience</label>
                            <div class="col-md-6">
                                <textarea class="form-control" name="work_experience">{{ $getRecord->work_experience }}</textarea>
                            </div>
                        </div>

                        {{-- Note --}}
                        <div class="form-group">
                            <label class="col-md-3 control-label">Note</label>
                            <div class="col-md-6">
                                <textarea class="form-control" name="note">{{ $getRecord->note }}</textarea>
                            </div>
                        </div>

                        {{-- Profile Picture --}}
                        <div class="form-group">
                            <label class="col-md-3 control-label">Profile Photo</label>
                            <div class="col-md-6">
                                <input type="file" class="fileinput btn-primary" name="school_logo" id="filename" title="Browse file" />
                                @if($getRecord->school_logo)
                                    <br/>
                                    <img src="{{ url('upload/profile/'.$getRecord->school_logo) }}" width="80" />
                                @endif
                            </div>
                        </div>

                    </div>

                    <div class="panel-footer text-right">
                        <button class="btn btn-primary">Update</button>
                    </div>
                </div>
            </form>

        </div>
    </div>
</div>
@endsection
