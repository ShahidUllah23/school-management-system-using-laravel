@extends('backend.layouts.app')

@section('content')
<ul class="breadcrumb">
    <li><a href="#">Home</a></li>
    <li class="active">Edit Parent</li>
</ul>

<div class="page-title">
    <h2><span class="fa fa-arrow-circle-o-left"></span> Edit Parent</h2>
</div>

<div class="page-content-wrap">
    <div class="row">
        <div class="col-md-12">
            @include('_message')

            <form class="form-horizontal" action="{{ url('panel/parent/edit/' . $getRecord->id) }}" method="POST"
                enctype="multipart/form-data">
                @csrf

                <div class="panel panel-default">
                    <div class="panel-heading">
                        <h3 class="panel-title">Edit Parent</h3>
                    </div>

                    <div class="panel-body">
                        {{-- First Name & Last Name --}}
                        <div class="form-group">
                            <label class="col-md-3 control-label">First Name <span class="required">*</span></label>
                            <div class="col-md-3">
                                <input type="text" name="name" class="form-control" required
                                    value="{{ old('name', $getRecord->name) }}">
                            </div>

                            <label class="col-md-1 control-label">Last Name <span class="required">*</span></label>
                            <div class="col-md-3">
                                <input type="text" name="last_name" class="form-control" required
                                    value="{{ old('last_name', $getRecord->last_name) }}">
                            </div>
                        </div>

                        {{-- Occupation & Address --}}
                        <div class="form-group">
                            <label class="col-md-3 control-label">Occupation</label>
                            <div class="col-md-3">
                                <input type="text" name="occupation" class="form-control"
                                    value="{{ old('occupation', $getRecord->occupation) }}">
                            </div>

                            <label class="col-md-1 control-label">Address</label>
                            <div class="col-md-3">
                                <textarea name="address" class="form-control">{{ old('address', $getRecord->address) }}</textarea>
                            </div>
                        </div>

                        {{-- Phone & Email --}}
                        <div class="form-group">
                            <label class="col-md-3 control-label">Phone Number</label>
                            <div class="col-md-3">
                                <input type="text" name="phone_number" class="form-control"
                                    value="{{ old('phone_number', $getRecord->phone_number) }}">
                            </div>

                            <label class="col-md-1 control-label">Email <span class="required">*</span></label>
                            <div class="col-md-3">
                                <input type="email" name="email" class="form-control" required
                                    value="{{ old('email', $getRecord->email) }}">
                            </div>
                        </div>

                        {{-- Gender & Status --}}
                        <div class="form-group">
                            <label class="col-md-3 control-label">Gender</label>
                            <div class="col-md-3">
                                <select name="gender" class="form-control">
                                    <option value="">Select</option>
                                    <option value="Male" {{ $getRecord->gender == 'Male' ? 'selected' : '' }}>Male</option>
                                    <option value="Female" {{ $getRecord->gender == 'Female' ? 'selected' : '' }}>Female</option>
                                </select>
                            </div>

                            <label class="col-md-1 control-label">Status</label>
                            <div class="col-md-3">
                                <select name="status" class="form-control">
                                    <option value="1" {{ $getRecord->status == 1 ? 'selected' : '' }}>Active</option>
                                    <option value="0" {{ $getRecord->status == 0 ? 'selected' : '' }}>Inactive</option>
                                </select>
                            </div>
                        </div>

                        {{-- Password --}}
                        <div class="form-group">
                            <label class="col-md-3 control-label">Password</label>
                            <div class="col-md-6">
                                <input type="password" name="password" class="form-control"
                                    placeholder="Leave blank to keep current">
                            </div>
                        </div>

                        {{-- Profile Photo --}}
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
