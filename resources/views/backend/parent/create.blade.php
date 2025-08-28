@extends('backend.layouts.app')

@section('content')
    <ul class="breadcrumb">
        <li><a href="#">Home</a></li>
        <li class="active">Create Parent</li>
    </ul>

    <div class="page-title">
        <h2><span class="fa fa-arrow-circle-o-left"></span> Parent</h2>
    </div>

    <div class="page-content-wrap">
        <div class="row">
            <div class="col-md-12">
                @include('_message')

                <form class="form-horizontal" action="{{ url('panel/parent/create') }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    <div class="panel panel-default">
                        <div class="panel-heading">
                            <h3 class="panel-title">Create Parent</h3>
                        </div>

                        <div class="panel-body">
                            @if (Auth::user()->is_admin == 1 || Auth::user()->is_admin == 2)
                                <div class="form-group">
                                    <label class="col-md-3 control-label">School Name<span class="required">*</span></label>
                                    <div class="col-md-6">
                                        <select class="form-control select SchoolChange" name="school_id" required>
                                            <option value="">Select School</option>
                                            @foreach ($getSchool as $school)
                                                <option value="{{ $school->id }}">{{ $school->name }}</option>
                                            @endforeach
                                        </select>
                                        @error('school_id')
                                            <span class="text-danger">{{ $message }}</span>
                                        @enderror
                                    </div>
                                </div>
                            @endif

                            <div class="form-group">
                                <label class="col-md-3 control-label">First Name <span class="required">*</span></label>
                                <div class="col-md-3">
                                    <input type="text" name="name" class="form-control" required value="{{ old('name') }}">
                                    @error('name')
                                        <span class="text-danger">{{ $message }}</span>
                                    @enderror
                                </div>

                                <label class="col-md-1 control-label">Last Name <span class="required">*</span></label>
                                <div class="col-md-3">
                                    <input type="text" name="last_name" class="form-control" required value="{{ old('last_name') }}">
                                    @error('last_name')
                                        <span class="text-danger">{{ $message }}</span>
                                    @enderror
                                </div>
                            </div>

                            <div class="form-group">
                                <label class="col-md-3 control-label">Gender <span class="required">*</span></label>
                                <div class="col-md-3">
                                    <select name="gender" class="form-control" required>
                                        <option value="">Select Gender</option>
                                        <option value="Male" {{ old('gender') == 'Male' ? 'selected' : '' }}>Male</option>
                                        <option value="Female" {{ old('gender') == 'Female' ? 'selected' : '' }}>Female</option>
                                    </select>
                                    @error('gender')
                                        <span class="text-danger">{{ $message }}</span>
                                    @enderror
                                </div>

                                <label class="col-md-1 control-label">Phone</label>
                                <div class="col-md-3">
                                    <input type="text" name="phone_number" class="form-control" value="{{ old('phone_number') }}">
                                    @error('phone_number')
                                        <span class="text-danger">{{ $message }}</span>
                                    @enderror
                                </div>
                            </div>

                            <div class="form-group">
                                <label class="col-md-3 control-label">Email <span class="required">*</span></label>
                                <div class="col-md-3">
                                    <input type="email" name="email" class="form-control" required value="{{ old('email') }}">
                                    @error('email')
                                        <span class="text-danger">{{ $message }}</span>
                                    @enderror
                                </div>

                                <label class="col-md-1 control-label">Password <span class="required">*</span></label>
                                <div class="col-md-3">
                                    <input type="password" name="password" class="form-control" required>
                                    @error('password')
                                        <span class="text-danger">{{ $message }}</span>
                                    @enderror
                                </div>
                            </div>

                            <div class="form-group">
                                <label class="col-md-3 control-label">Occupation</label>
                                <div class="col-md-3">
                                    <input type="text" name="occupation" class="form-control" value="{{ old('occupation') }}">
                                    @error('occupation')
                                        <span class="text-danger">{{ $message }}</span>
                                    @enderror
                                </div>

                                <label class="col-md-1 control-label">Status <span class="required">*</span></label>
                                <div class="col-md-3">
                                    <select name="status" class="form-control" required>
                                        <option value="1" {{ old('status') == '1' ? 'selected' : '' }}>Active</option>
                                        <option value="0" {{ old('status') == '0' ? 'selected' : '' }}>Inactive</option>
                                    </select>
                                    @error('status')
                                        <span class="text-danger">{{ $message }}</span>
                                    @enderror
                                </div>
                            </div>

                            <div class="form-group">
                                <label class="col-md-3 control-label">Current Address</label>
                                <div class="col-md-6">
                                    <textarea name="address" class="form-control" rows="2">{{ old('address') }}</textarea>
                                    @error('address')
                                        <span class="text-danger">{{ $message }}</span>
                                    @enderror
                                </div>
                            </div>

                            <div class="form-group">
                                <label class="col-md-3 control-label">Permanent Address</label>
                                <div class="col-md-6">
                                    <textarea name="permanent_address" class="form-control" rows="2">{{ old('permanent_address') }}</textarea>
                                    @error('permanent_address')
                                        <span class="text-danger">{{ $message }}</span>
                                    @enderror
                                </div>
                            </div>

                            <div class="form-group">
                                <label class="col-md-3 control-label">Profile Photo</label>
                                <div class="col-md-6">
                                    <input type="file" name="school_logo" class="form-control">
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

@section('script')
@endsection
