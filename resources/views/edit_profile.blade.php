@extends('backend.layouts.app')

@section('content')
    <!-- START BREADCRUMB -->
    <ul class="breadcrumb">
        <li><a href="#">Home</a></li>
        <li class="active">My Account</li>
    </ul>
    <!-- END BREADCRUMB -->

    <!-- PAGE TITLE -->
    <div class="page-title">
        <h2><span class="fa fa-user"></span> My Account</h2>
    </div>
    <!-- END PAGE TITLE -->

    <!-- PAGE CONTENT WRAPPER -->
    <div class="page-content-wrap">
        <div class="row">
            <div class="col-md-12">

                {{-- Global Success/Error Flash Messages --}}
                @include('_message')

                <form class="form-horizontal" action="" method="POST" enctype="multipart/form-data">
                    @csrf
                    <div class="panel panel-default">
                        <div class="panel-heading">
                            <h3 class="panel-title"><span class="fa fa-user"></span> My Account Details</h3>
                        </div>

                        <div class="panel-body">

                            @if (Auth::user()->is_admin == 3)
                                <div class="form-group{{ $errors->has('name') ? ' has-error' : '' }}">
                                    <label class="col-md-3 col-xs-12 control-label">School Name <span
                                            class="required">*</span></label>
                                    <div class="col-md-6 col-xs-12">
                                        <input type="text" name="name" class="form-control"
                                            value="{{ old('name', Auth::user()->name) }}" placeholder="Enter first name">
                                        @if ($errors->has('name'))
                                            <span class="text-danger">{{ $errors->first('name') }}</span>
                                        @endif
                                    </div>
                                </div>
                            @else
                                {{-- First Name --}}
                                <div class="form-group{{ $errors->has('name') ? ' has-error' : '' }}">
                                    <label class="col-md-3 col-xs-12 control-label">First Name <span
                                            class="required">*</span></label>
                                    <div class="col-md-6 col-xs-12">
                                        <input type="text" name="name" class="form-control"
                                            value="{{ old('name', Auth::user()->name) }}" placeholder="Enter first name">
                                        @if ($errors->has('name'))
                                            <span class="text-danger">{{ $errors->first('name') }}</span>
                                        @endif
                                    </div>
                                </div>

                                {{-- Last Name --}}
                                <div class="form-group{{ $errors->has('last_name') ? ' has-error' : '' }}">
                                    <label class="col-md-3 col-xs-12 control-label">Last Name <span
                                            class="required">*</span></label>
                                    <div class="col-md-6 col-xs-12">
                                        <input type="text" name="last_name" class="form-control"
                                            value="{{ old('last_name', Auth::user()->last_name) }}"
                                            placeholder="Enter last name">
                                        @if ($errors->has('last_name'))
                                            <span class="text-danger">{{ $errors->first('last_name') }}</span>
                                        @endif
                                    </div>
                                </div>
                            @endif


                            {{-- Profile Picture --}}
                            <div class="form-group{{ $errors->has('school_logo') ? ' has-error' : '' }}">
                                <label class="col-md-3 col-xs-12 control-label">Profile Picture</label>
                                <div class="col-md-6 col-xs-12">
                                    @if (Auth::user()->school_logo)
                                        <div class="mb-2">
                                            <img src="{{ asset('upload/profile/' . Auth::user()->school_logo) }}"
                                                alt="Profile Picture" style="max-height: 100px; border-radius: 5px;">
                                        </div>
                                    @endif
                                    <input type="file" name="school_logo" class="form-control">
                                    @if ($errors->has('school_logo'))
                                        <span class="text-danger">{{ $errors->first('school_logo') }}</span>
                                    @endif
                                </div>
                            </div>

                        </div>

                        <div class="panel-footer">
                            <button class="btn btn-primary pull-right"><i class="fa fa-save"></i> Update Profile</button>
                        </div>
                    </div>
                </form>

            </div>
        </div>
    </div>
    <!-- END PAGE CONTENT WRAPPER -->
@endsection

@section('script')
@endsection
