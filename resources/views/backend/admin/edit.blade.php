@extends('backend.layouts.app')

@section('content')
    <!-- START BREADCRUMB -->
    <ul class="breadcrumb">
        <li><a href="#">Home</a></li>
        <li class="active">Edit Admin</li>
    </ul>
    <!-- END BREADCRUMB -->

    <!-- PAGE TITLE -->
    <div class="page-title">
        <h2><span class="fa fa-arrow-circle-o-left"></span>Admin</h2>
    </div>
    <!-- END PAGE TITLE -->

    <!-- PAGE CONTENT WRAPPER -->
    <div class="page-content-wrap">
        <div class="row">
            <div class="col-md-12">

                {{-- Global Success/Error Flash Messages --}}
                @include('_message')

                <form class="form-horizontal" action="{{ url('panel/admin/edit/' . $getRecord->id) }}" method="POST"
                    enctype="multipart/form-data">
                    @csrf
                    <div class="panel panel-default">
                        <div class="panel-heading">
                            <h3 class="panel-title">Edit Admin</h3>
                        </div>

                        <div class="panel-body">

                            {{-- School Name --}}
                            <div class="form-group{{ $errors->has('name') ? ' has-error' : '' }}">
                                <label class="col-md-3 col-xs-12 control-label">Admin Name</label>
                                <div class="col-md-6 col-xs-12">
                                    <div class="input-group">
                                        <span class="input-group-addon"><span class="fa fa-pencil"></span></span>
                                        <input type="text" name="name" class="form-control"
                                            value="{{ old('name', $getRecord->name) }}" />
                                    </div>
                                    @if ($errors->has('name'))
                                        <span class="text-danger">{{ $errors->first('name') }}</span>
                                    @endif
                                </div>
                            </div>

                            {{-- School Logo --}}
                            <div class="form-group{{ $errors->has('school_logo') ? ' has-error' : '' }}">
                                <label class="col-md-3 col-xs-12 control-label">Profile</label>
                                <div class="col-md-6 col-xs-12">
                                    <input type="file" class="fileinput btn-primary" name="school_logo" id="filename"
                                        title="Browse file" />
                                    @if (!empty($getRecord->getLogo()))
                                        <img style="width:50px;height:50px;border-radius:50%;"
                                            src="{{ $getRecord->getLogo() }}" alt="">
                                    @endif
                                    @if ($errors->has('school_logo'))
                                        <span class="text-danger">{{ $errors->first('school_logo') }}</span>
                                    @endif
                                </div>
                            </div>

                            {{-- Email --}}
                            <div class="form-group{{ $errors->has('email') ? ' has-error' : '' }}">
                                <label class="col-md-3 col-xs-12 control-label">Email</label>
                                <div class="col-md-6 col-xs-12">
                                    <div class="input-group">
                                        <span class="input-group-addon"><span class="fa fa-pencil"></span></span>
                                        <input type="text" name="email" class="form-control"
                                            value="{{ old('email', $getRecord->email) }}" />
                                    </div>
                                    @if ($errors->has('email'))
                                        <span class="text-danger">{{ $errors->first('email') }}</span>
                                    @endif
                                </div>
                            </div>

                            {{-- Password --}}
                            <div class="form-group{{ $errors->has('password') ? ' has-error' : '' }}">
                                <label class="col-md-3 col-xs-12 control-label">Password</label>
                                <div class="col-md-6 col-xs-12">
                                    <div class="input-group">
                                        <span class="input-group-addon"><span class="fa fa-unlock-alt"></span></span>
                                        <input type="text" name="password" class="form-control" />
                                    </div>
                                    @if ($errors->has('password'))
                                        <span class="text-danger">{{ $errors->first('password') }}</span>
                                    @endif
                                    (Leave blank if you do not want to change the password.)
                                </div>
                            </div>

                            {{-- Address --}}
                            <div class="form-group{{ $errors->has('address') ? ' has-error' : '' }}">
                                <label class="col-md-3 col-xs-12 control-label">Address</label>
                                <div class="col-md-6 col-xs-12">
                                    <textarea class="form-control" name="address">{{ old('address', $getRecord->address) }}</textarea>
                                    @if ($errors->has('address'))
                                        <span class="text-danger">{{ $errors->first('address') }}</span>
                                    @endif
                                </div>
                            </div>

                            {{-- Status --}}
                            <div class="form-group{{ $errors->has('status') ? ' has-error' : '' }}">
                                <label class="col-md-3 col-xs-12 control-label">Status</label>
                                <div class="col-md-6 col-xs-12">
                                    <select class="form-control select" name="status">
                                        <option value="1" {{ $getRecord->status == 1 ? 'selected' : '' }}>Active
                                        </option>
                                        <option value="0" {{ $getRecord->status == 0 ? 'selected' : '' }}>Inactive
                                        </option>
                                    </select>
                                    @if ($errors->has('status'))
                                        <span class="text-danger">{{ $errors->first('status') }}</span>
                                    @endif
                                </div>
                            </div>

                            <div class="form-group{{ $errors->has('is_admin') ? ' has-error' : '' }}">
                                <label class="col-md-3 col-xs-12 control-label">Role</label>
                                <div class="col-md-6 col-xs-12">
                                    <select class="form-control select" name="is_admin">
                                        <option value="1" {{ $getRecord->is_admin == 1 ? 'selected' : '' }}>Super
                                            Admin
                                        </option>
                                        <option value="2" {{ $getRecord->is_admin == 2 ? 'selected' : '' }}>
                                            Admin
                                        </option>
                                    </select>
                                    @if ($errors->has('is_admin'))
                                        <span class="text-danger">{{ $errors->first('is_admin') }}</span>
                                    @endif
                                </div>
                            </div>

                        </div>

                        <div class="panel-footer">
                            <button class="btn btn-primary pull-right">Submit</button>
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
