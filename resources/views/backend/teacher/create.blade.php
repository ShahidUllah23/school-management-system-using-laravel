@extends('backend.layouts.app')

@section('content')
    <!-- START BREADCRUMB -->
    <ul class="breadcrumb">
        <li><a href="#">Home</a></li>
        <li class="active">Create Teacher</li>
    </ul>
    <!-- END BREADCRUMB -->

    <!-- PAGE TITLE -->
    <div class="page-title">
        <h2><span class="fa fa-arrow-circle-o-left"></span> Teacher</h2>
    </div>
    <!-- END PAGE TITLE -->

    <!-- PAGE CONTENT WRAPPER -->
    <div class="page-content-wrap">
        <div class="row">
            <div class="col-md-12">

                @include('_message')

                <form class="form-horizontal" action="{{ url('panel/teacher/create') }}" method="POST"
                    enctype="multipart/form-data">
                    @csrf
                    <div class="panel panel-default">
                        <div class="panel-heading">
                            <h3 class="panel-title">Create Teacher</h3>
                        </div>

                        <div class="panel-body">
                            @if (Auth::user()->is_admin == 1 || Auth::user()->is_admin == 2)
                                <div class="form-group">
                                    <label class="col-md-3 control-label">School Name<span class="required">*</span></label>
                                    <div class="col-md-6">
                                        <select class="form-control select" name="school_id" required>
                                            <option value="">Select School</option>
                                            @foreach ($getSchool as $school)
                                                <option value="{{ $school->id }}">
                                                    {{ $school->name }}
                                                </option>
                                            @endforeach
                                        </select>
                                        @error('gender')
                                            <span class="text-danger">{{ $message }}</span>
                                        @enderror
                                    </div>
                                </div>
                            @endif


                            {{-- First & Last Name --}}
                            <div class="form-group">
                                <label class="col-md-3 control-label">Name <span class="required">*</span></label>
                                <div class="col-md-3">
                                    <input type="text" name="name" class="form-control" placeholder="First Name"
                                        value="{{ old('name') }}" required />
                                    @error('name')
                                        <span class="text-danger">{{ $message }}</span>
                                    @enderror
                                </div>
                                <div class="col-md-3">
                                    <input type="text" name="last_name" class="form-control" placeholder="Last Name"
                                        value="{{ old('last_name') }}" required />
                                    @error('last_name')
                                        <span class="text-danger">{{ $message }}</span>
                                    @enderror
                                </div>
                            </div>

                            {{-- Gender & Marital Status --}}
                            <div class="form-group">
                                <label class="col-md-3 control-label">Gender / Marital Status <span
                                        class="required">*</span></label>
                                <div class="col-md-3">
                                    <select class="form-control select" name="gender" required>
                                        <option value="">Select Gender</option>
                                        <option value="Male" {{ old('gender') == 'Male' ? 'selected' : '' }}>Male</option>
                                        <option value="Female" {{ old('gender') == 'Female' ? 'selected' : '' }}>Female
                                        </option>
                                    </select>
                                    @error('gender')
                                        <span class="text-danger">{{ $message }}</span>
                                    @enderror
                                </div>
                                <div class="col-md-3">
                                    <input type="text" name="marital_status" class="form-control"
                                        placeholder="Marital Status" value="{{ old('marital_status') }}" required />
                                    @error('marital_status')
                                        <span class="text-danger">{{ $message }}</span>
                                    @enderror
                                </div>
                            </div>

                            {{-- Date of Birth & Joining --}}
                            <div class="form-group">
                                <label class="col-md-3 control-label">Date of Birth / Joining <span
                                        class="required">*</span></label>
                                <div class="col-md-3">
                                    <input type="date" name="date_of_birth" class="form-control"
                                        value="{{ old('date_of_birth') }}" required />
                                    @error('date_of_birth')
                                        <span class="text-danger">{{ $message }}</span>
                                    @enderror
                                </div>
                                <div class="col-md-3">
                                    <input type="date" name="date_of_joining" class="form-control"
                                        value="{{ old('date_of_joining') }}" required />
                                    @error('date_of_joining')
                                        <span class="text-danger">{{ $message }}</span>
                                    @enderror
                                </div>
                            </div>

                            {{-- Phone & Email --}}
                            <div class="form-group">
                                <label class="col-md-3 control-label">Phone / Email <span class="required">*</span></label>
                                <div class="col-md-3">
                                    <input type="text" name="mobile_number" class="form-control"
                                        placeholder="Phone Number" value="{{ old('mobile_number') }}" required />
                                    @error('mobile_number')
                                        <span class="text-danger">{{ $message }}</span>
                                    @enderror
                                </div>
                                <div class="col-md-3">
                                    <input type="email" name="email" class="form-control" placeholder="Email Address"
                                        value="{{ old('email') }}" required />
                                    @error('email')
                                        <span class="text-danger">{{ $message }}</span>
                                    @enderror
                                </div>
                            </div>

                            {{-- Password & Status --}}
                            <div class="form-group">
                                <label class="col-md-3 control-label">Password / Status <span
                                        class="required">*</span></label>
                                <div class="col-md-3">
                                    <input type="password" name="password" class="form-control" placeholder="Password"
                                        required />
                                    @error('password')
                                        <span class="text-danger">{{ $message }}</span>
                                    @enderror
                                </div>
                                <div class="col-md-3">
                                    <select class="form-control select" name="status" required>
                                        <option value="1" {{ old('status') == '1' ? 'selected' : '' }}>Active
                                        </option>
                                        <option value="0" {{ old('status') == '0' ? 'selected' : '' }}>Inactive
                                        </option>
                                    </select>
                                    @error('status')
                                        <span class="text-danger">{{ $message }}</span>
                                    @enderror
                                </div>
                            </div>

                            {{-- Addresses --}}
                            <div class="form-group">
                                <label class="col-md-3 control-label">Current Address <span
                                        class="required">*</span></label>
                                <div class="col-md-6">
                                    <textarea class="form-control" name="address" required>{{ old('address') }}</textarea>
                                    @error('address')
                                        <span class="text-danger">{{ $message }}</span>
                                    @enderror
                                </div>
                            </div>
                            <div class="form-group">
                                <label class="col-md-3 control-label">Permanent Address <span
                                        class="required">*</span></label>
                                <div class="col-md-6">
                                    <textarea class="form-control" name="permanent_address" required>{{ old('permanent_address') }}</textarea>
                                    @error('permanent_address')
                                        <span class="text-danger">{{ $message }}</span>
                                    @enderror
                                </div>
                            </div>

                            {{-- Qualification & Experience --}}
                            <div class="form-group">
                                <label class="col-md-3 control-label">Qualification <span
                                        class="required">*</span></label>
                                <div class="col-md-6">
                                    <textarea class="form-control" name="qualification" required>{{ old('qualification') }}</textarea>
                                    @error('qualification')
                                        <span class="text-danger">{{ $message }}</span>
                                    @enderror
                                </div>
                            </div>
                            <div class="form-group">
                                <label class="col-md-3 control-label">Work Experience <span
                                        class="required">*</span></label>
                                <div class="col-md-6">
                                    <textarea class="form-control" name="work_experience" required>{{ old('work_experience') }}</textarea>
                                    @error('work_experience')
                                        <span class="text-danger">{{ $message }}</span>
                                    @enderror
                                </div>
                            </div>

                            {{-- Note --}}
                            <div class="form-group">
                                <label class="col-md-3 control-label">Note</label>
                                <div class="col-md-6">
                                    <textarea class="form-control" name="note" required>{{ old('note') }}</textarea>
                                    @error('note')
                                        <span class="text-danger">{{ $message }}</span>
                                    @enderror
                                </div>
                            </div>

                            {{-- Profile Picture --}}
                            <div class="form-group">
                                <label class="col-md-3 control-label">Profile Photo</label>
                                <div class="col-md-6">
                                    <input type="file" class="fileinput btn-primary" name="school_logo"
                                        id="filename" title="Browse file" />
                                    @error('school_logo')
                                        <span class="text-danger">{{ $message }}</span>
                                    @enderror
                                </div>
                            </div>

                        </div>

                        <div class="panel-footer text-right">
                            <button class="btn btn-primary">Submit</button>
                        </div>
                    </div>
                </form>

            </div>
        </div>
    </div>
@endsection
