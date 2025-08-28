@extends('backend.layouts.app')

@section('content')
    <!-- START BREADCRUMB -->
    <ul class="breadcrumb">
        <li><a href="#">Home</a></li>
        <li class="active">Edit Student</li>
    </ul>
    <!-- END BREADCRUMB -->

    <!-- PAGE TITLE -->
    <div class="page-title">
        <h2><span class="fa fa-arrow-circle-o-left"></span> Edit Student</h2>
    </div>
    <!-- END PAGE TITLE -->

    <!-- PAGE CONTENT WRAPPER -->
    <div class="page-content-wrap">
        <div class="row">
            <div class="col-md-12">

                @include('_message')

                <form class="form-horizontal" action="{{ url('panel/student/edit/' . $getRecord->id) }}" method="POST"
                    enctype="multipart/form-data">
                    @csrf
                    

                    <div class="panel panel-default">
                        <div class="panel-heading">
                            <h3 class="panel-title">Edit Student</h3>
                        </div>

                        <div class="panel-body">
                            @if (Auth::user()->is_admin == 1 || Auth::user()->is_admin == 2)
                                <div class="form-group">
                                    <label class="col-md-3 control-label">School Name<span class="required">*</span></label>
                                    <div class="col-md-6">
                                        <select class="form-control select" name="school_id" required>
                                            <option value="">Select School</option>
                                            @foreach ($getSchool as $school)
                                                <option value="{{ $school->id }}" {{ $getRecord->created_by_id == $school->id ? 'selected' : '' }}>
                                                    {{ $school->name }}
                                                </option>
                                            @endforeach
                                        </select>
                                        @error('school_id')
                                            <span class="text-danger">{{ $message }}</span>
                                        @enderror
                                    </div>
                                </div>
                            @endif

                            {{-- First Name & Last Name --}}
                            <div class="form-group">
                                <label class="col-md-3 control-label">First Name <span class="required">*</span></label>
                                <div class="col-md-3">
                                    <input type="text" name="name" class="form-control" required
                                        value="{{ old('name', $getRecord->name) }}">
                                    @error('name')
                                        <span class="text-danger">{{ $message }}</span>
                                    @enderror
                                </div>

                                <label class="col-md-1 control-label">Last Name <span class="required">*</span></label>
                                <div class="col-md-3">
                                    <input type="text" name="last_name" class="form-control" required
                                        value="{{ old('last_name', $getRecord->last_name) }}">
                                    @error('last_name')
                                        <span class="text-danger">{{ $message }}</span>
                                    @enderror
                                </div>
                            </div>

                            {{-- Admission Number & Roll Number --}}
                            <div class="form-group">
                                <label class="col-md-3 control-label">Admission No. <span class="required">*</span></label>
                                <div class="col-md-3">
                                    <input type="text" name="addmission_number" class="form-control" required
                                        value="{{ old('addmission_number', $getRecord->addmission_number) }}">
                                    @error('addmission_number')
                                        <span class="text-danger">{{ $message }}</span>
                                    @enderror
                                </div>

                                <label class="col-md-1 control-label">Roll No.</label>
                                <div class="col-md-3">
                                    <input type="text" name="roll_number" class="form-control"
                                        value="{{ old('roll_number', $getRecord->roll_number) }}">
                                    @error('roll_number')
                                        <span class="text-danger">{{ $message }}</span>
                                    @enderror
                                </div>
                            </div>

                            {{-- Class & Gender --}}
                            <div class="form-group">
                                <label class="col-md-3 control-label">Class<span class="required">*</span></label>
                                <div class="col-md-3">
                                    <select name="class_id" class="form-control" required>
                                        <option value="">Select Class</option>
                                        @foreach ($getClass as $class)
                                            <option value="{{ $class->id }}" {{ $getRecord->class_id == $class->id ? 'selected' : '' }}>
                                                {{ $class->name }}
                                            </option>
                                        @endforeach
                                    </select>
                                </div>
                                @error('class_id')
                                    <span class="text-danger">{{ $message }}</span>
                                @enderror

                                <label class="col-md-1 control-label">Gender <span class="required">*</span></label>
                                <div class="col-md-3">
                                    <select class="form-control" name="gender" required>
                                        <option value="">Select Gender</option>
                                        <option value="Male" {{ $getRecord->gender == 'Male' ? 'selected' : '' }}>Male</option>
                                        <option value="Female" {{ $getRecord->gender == 'Female' ? 'selected' : '' }}>Female</option>
                                    </select>
                                    @error('gender')
                                        <span class="text-danger">{{ $message }}</span>
                                    @enderror
                                </div>
                            </div>

                            {{-- Date of Birth & Admission Date --}}
                            <div class="form-group">
                                <label class="col-md-3 control-label">Date of Birth <span class="required">*</span></label>
                                <div class="col-md-3">
                                    <input type="date" name="date_of_birth" class="form-control" required
                                        value="{{ old('date_of_birth', $getRecord->date_of_birth) }}">
                                    @error('date_of_birth')
                                        <span class="text-danger">{{ $message }}</span>
                                    @enderror
                                </div>

                                <label class="col-md-1 control-label">Admission Date <span class="required">*</span></label>
                                <div class="col-md-3">
                                    <input type="date" name="addmission_date" class="form-control" required
                                        value="{{ old('addmission_date', $getRecord->addmission_date) }}">
                                    @error('addmission_date')
                                        <span class="text-danger">{{ $message }}</span>
                                    @enderror
                                </div>
                            </div>

                            {{-- Caste & Religion --}}
                            <div class="form-group">
                                <label class="col-md-3 control-label">Caste</label>
                                <div class="col-md-3">
                                    <input type="text" name="caste" class="form-control"
                                        value="{{ old('caste', $getRecord->caste) }}">
                                    @error('caste')
                                        <span class="text-danger">{{ $message }}</span>
                                    @enderror
                                </div>

                                <label class="col-md-1 control-label">Religion</label>
                                <div class="col-md-3">
                                    <input type="text" name="religion" class="form-control"
                                        value="{{ old('religion', $getRecord->religion) }}">
                                    @error('religion')
                                        <span class="text-danger">{{ $message }}</span>
                                    @enderror
                                </div>
                            </div>

                            {{-- Phone & Email --}}
                            <div class="form-group">
                                <label class="col-md-3 control-label">Phone Number</label>
                                <div class="col-md-3">
                                    <input type="text" name="phone_number" class="form-control"
                                        value="{{ old('phone_number', $getRecord->phone_number) }}">
                                    @error('phone_number')
                                        <span class="text-danger">{{ $message }}</span>
                                    @enderror
                                </div>

                                <label class="col-md-1 control-label">Email <span class="required">*</span></label>
                                <div class="col-md-3">
                                    <input type="email" name="email" class="form-control" required
                                        value="{{ old('email', $getRecord->email) }}">
                                    @error('email')
                                        <span class="text-danger">{{ $message }}</span>
                                    @enderror
                                </div>
                            </div>

                            {{-- Status --}}
                            <div class="form-group">
                                <label class="col-md-3 control-label">Status <span class="required">*</span></label>
                                <div class="col-md-3">
                                    <select class="form-control" name="status" required>
                                        <option value="1" {{ $getRecord->status == 1 ? 'selected' : '' }}>Active</option>
                                        <option value="0" {{ $getRecord->status == 0 ? 'selected' : '' }}>Inactive</option>
                                    </select>
                                    @error('status')
                                        <span class="text-danger">{{ $message }}</span>
                                    @enderror
                                </div>
                                <label class="col-md-1 control-label">Password<span class="required">*</span></label>
                                <div class="col-md-3">
                                    <input placeholder="leave blank to keep current" type="password" name="password" class="form-control"
                                        value="{{ old('password') }}">
                                    @error('password')
                                        <span class="text-danger">{{ $message }}</span>
                                    @enderror
                                </div>
                            </div>

                            {{-- Blood Group, Height, Weight --}}
                            <div class="form-group">
                                <label class="col-md-3 control-label">Blood Group</label>
                                <div class="col-md-2">
                                    <input type="text" name="blood_group" class="form-control"
                                        value="{{ old('blood_group', $getRecord->blood_group) }}">
                                </div>

                                <label class="col-md-1 control-label">Height</label>
                                <div class="col-md-2">
                                    <input type="text" name="height" class="form-control"
                                        value="{{ old('height', $getRecord->height) }}">
                                </div>

                                <label class="col-md-1 control-label">Weight</label>
                                <div class="col-md-2">
                                    <input type="text" name="weight" class="form-control"
                                        value="{{ old('weight', $getRecord->weight) }}">
                                </div>
                            </div>

                            {{-- Address --}}
                            <div class="form-group">
                                <label class="col-md-3 control-label">Current Address</label>
                                <div class="col-md-6">
                                    <textarea name="address" class="form-control" rows="3">{{ old('address', $getRecord->address) }}</textarea>
                                </div>
                            </div>

                            <div class="form-group">
                                <label class="col-md-3 control-label">Permanent Address</label>
                                <div class="col-md-6">
                                    <textarea name="permanent_address" class="form-control" rows="3">{{ old('permanent_address', $getRecord->permanent_address) }}</textarea>
                                </div>
                            </div>

                            {{-- Profile Picture --}}
                            <div class="form-group">
                                <label class="col-md-3 control-label">Profile Photo</label>
                                <div class="col-md-6">
                                    @if ($getRecord->school_logo)
                                        <p><img src="{{ asset('upload/profile/' . $getRecord->school_logo) }}" width="80" height="80" style="border-radius:50%"></p>
                                    @endif
                                    <input type="file" class="form-control" name="school_logo">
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
