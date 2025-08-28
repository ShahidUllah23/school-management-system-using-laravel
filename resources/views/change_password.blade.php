@extends('backend.layouts.app')

@section('content')
    <!-- START BREADCRUMB -->
    <ul class="breadcrumb">
        <li><a href="#">Home</a></li>
        <li class="active">Change Password</li>
    </ul>
    <!-- END BREADCRUMB -->

    <!-- PAGE TITLE -->
    <div class="page-title">
        <h2><span class="fa fa-arrow-circle-o-left"></span> Change Password</h2>
    </div>
    <!-- END PAGE TITLE -->

    <!-- PAGE CONTENT WRAPPER -->
    <div class="page-content-wrap">
        <div class="row">
            <div class="col-md-12">

                {{-- Global Success/Error Flash Messages --}}
                @include('_message')

                <form class="form-horizontal" action="" method="POST">
                    @csrf
                    <div class="panel panel-default">
                        <div class="panel-heading">
                            <h3 class="panel-title"><span class="fa fa-key"></span> Change Password</h3>
                        </div>

                        <div class="panel-body">

                            {{-- Current Password --}}
                            <div class="form-group{{ $errors->has('current_password') ? ' has-error' : '' }}">
                                <label class="col-md-3 col-xs-12 control-label">Current Password <span class="required">*</span></label>
                                <div class="col-md-6 col-xs-12">
                                    <div class="input-group">
                                        <span class="input-group-addon"><span class="fa fa-lock"></span></span>
                                        <input id="current_password" type="password" name="current_password" class="form-control"
                                            placeholder="Enter your current password" required>
                                    </div>
                                    @if ($errors->has('current_password'))
                                        <span class="text-danger">{{ $errors->first('current_password') }}</span>
                                    @endif
                                </div>
                            </div>

                            {{-- New Password --}}
                            <div class="form-group{{ $errors->has('new_password') ? ' has-error' : '' }}">
                                <label class="col-md-3 col-xs-12 control-label">New Password <span class="required">*</span></label>
                                <div class="col-md-6 col-xs-12">
                                    <div class="input-group">
                                        <span class="input-group-addon"><span class="fa fa-key"></span></span>
                                        <input id="new_password" type="password" name="new_password" class="form-control"
                                            placeholder="Enter new password" required>
                                    </div>
                                    @if ($errors->has('new_password'))
                                        <span class="text-danger">{{ $errors->first('new_password') }}</span>
                                    @endif
                                </div>
                            </div>

                            {{-- Confirm New Password --}}
                            <div class="form-group{{ $errors->has('new_password_confirmation') ? ' has-error' : '' }}">
                                <label class="col-md-3 col-xs-12 control-label">Confirm New Password <span class="required">*</span></label>
                                <div class="col-md-6 col-xs-12">
                                    <div class="input-group">
                                        <span class="input-group-addon"><span class="fa fa-check"></span></span>
                                        <input id="new_password_confirmation" type="password" name="new_password_confirmation" class="form-control"
                                            placeholder="Re-enter new password" required>
                                    </div>
                                    @if ($errors->has('new_password_confirmation'))
                                        <span class="text-danger">{{ $errors->first('new_password_confirmation') }}</span>
                                    @endif
                                </div>
                            </div>

                        </div>

                        <div class="panel-footer">
                            <button class="btn btn-primary pull-right"><i class="fa fa-save"></i> Update Password</button>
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
