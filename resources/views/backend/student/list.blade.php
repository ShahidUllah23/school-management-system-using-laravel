@extends('backend.layouts.app')

@section('content')
    <!-- START BREADCRUMB -->
    <ul class="breadcrumb">
        <li><a href="#">Home</a></li>
        <li class="active">Student</li>
    </ul>
    <!-- END BREADCRUMB -->

    <!-- PAGE TITLE -->
    <div class="page-title">
        <h2><span class="fa fa-arrow-circle-o-left"></span> Student</h2>
    </div>
    <!-- END PAGE TITLE -->

    <!-- PAGE CONTENT WRAPPER -->
    <div class="page-content-wrap">

        <!-- START RESPONSIVE TABLES -->
        <div class="row">
            <div class="col-md-12">
                @include('_message')

                <!-- Search Panel -->
                <div class="panel panel-default">
                    <div class="panel-heading">
                        <h3 class="panel-title">Search Student</h3>
                    </div>

                    <div class="panel-body">
                        <form action="" method="GET">
                            <div class="col-md-2">
                                <label>ID</label>
                                <input type="text" value="{{ Request::get('id') }}" name="id" placeholder="ID" class="form-control">
                            </div>

                            <div class="col-md-2">
                                <label>First Name</label>
                                <input type="text" name="name" value="{{ Request::get('name') }}" placeholder="First Name" class="form-control">
                            </div>

                            <div class="col-md-2">
                                <label>Last Name</label>
                                <input type="text" name="last_name" value="{{ Request::get('last_name') }}" placeholder="Last Name" class="form-control">
                            </div>

                            <div class="col-md-2">
                                <label>Email</label>
                                <input type="text" name="email" value="{{ Request::get('email') }}" placeholder="Email" class="form-control">
                            </div>

                            <div class="col-md-2">
                                <label>Admission Number</label>
                                <input type="text" name="addmission_number" value="{{ Request::get('addmission_number') }}" placeholder="Admission Number" class="form-control">
                            </div>

                            <div class="col-md-2">
                                <label>Status</label>
                                <select class="form-control select" name="status">
                                    <option value="">Select</option>
                                    <option {{ Request::get('status') == '1' ? 'selected' : '' }} value="1">Active</option>
                                    <option {{ Request::get('status') == '100' ? 'selected' : '' }} value="100">Inactive</option>
                                </select>
                            </div>

                            <div style="clear:both;"></div>
                            <br>
                            <div class="col-md-12">
                                <button type="submit" class="btn btn-primary">Search</button>
                                <a href="{{ url('panel/student') }}" class="btn btn-success">Reset</a>
                            </div>
                        </form>
                    </div>
                </div>

                <!-- Student List Panel -->
                <div class="panel panel-default">
                    <div class="panel-heading">
                        <h3 class="panel-title">Student List</h3>
                        <a class="btn btn-primary pull-right" href="{{ url('panel/student/create') }}">Create Student</a>
                    </div>

                    <div class="panel-body">
                        <div class="table-responsive" style="border-radius:8px; overflow-x:auto; box-shadow:0 2px 8px rgba(0,0,0,0.05);">
                            <table class="table table-striped table-hover align-middle" style="min-width:1400px;">
                                <thead style="background:#343a40; color:white;">
                                    <tr>
                                        <th>#</th>
                                        @if (Auth::user()->is_admin == 1 || Auth::user()->is_admin == 2)
                                            <th>School Name</th>
                                        @endif
                                        <th>Profile</th>
                                        <th>Admission Number</th>
                                        <th>Roll Number</th>
                                        <th>First Name</th>
                                        <th>Last Name</th>
                                        <th>Email</th>
                                        <th>Gender</th>
                                        <th>Date Of Birth</th>
                                        <th>Admission Date</th>
                                        <th>Phone No</th>
                                        <th>Class</th>
                                        <th>Address</th>
                                        <th>Status</th>
                                        <th>Created Date</th>
                                        <th>Action</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @forelse ($getRecord as $value)
                                        <tr>
                                            <td>{{ $value->id }}</td>
                                            @if (Auth::user()->is_admin == 1 || Auth::user()->is_admin == 2)
                                                <td>{{ optional($value->getCreatedBy)->name }}</td>
                                            @endif
                                            <td>
                                                @if (!empty($value->getLogo()))
                                                    <img src="{{ $value->getLogo() }}" alt="" style="width:45px; height:45px; border-radius:50%; object-fit:cover;">
                                                @endif
                                            </td>
                                            <td>{{ $value->addmission_number }}</td>
                                            <td>{{ $value->roll_number }}</td>
                                            <td><strong>{{ $value->name }}</strong></td>
                                            <td>{{ $value->last_name }}</td>
                                            <td>{{ $value->email }}</td>
                                            <td>{{ $value->gender }}</td>
                                            <td>{{ date('d-m-Y', strtotime($value->date_of_birth)) }}</td>
                                            <td>{{ date('d-m-Y', strtotime($value->addmission_date)) }}</td>
                                            <td>{{ $value->phone_number }}</td>
                                            <td>{{ $value->getClass->name }}</td>
                                            <td>{{ $value->address }}</td>
                                            <td>
                                                <span style="padding:4px 8px; border-radius:4px; font-size:12px; color:white; background:{{ $value->status == '1' ? '#28a745' : '#dc3545' }};">
                                                    {{ $value->status == '1' ? 'Active' : 'Inactive' }}
                                                </span>
                                            </td>
                                            <td>{{ date('d-m-Y H:i A', strtotime($value->created_at)) }}</td>
                                            <td>
                                                <a href="{{ url('panel/student/edit/' . $value->id) }}" class="btn btn-sm btn-outline-primary">
                                                    <i class="fa fa-pencil"></i>
                                                </a>
                                                <a href="{{ url('panel/student/delete/' . $value->id) }}" onclick="return confirm('Are you sure you want to delete this student?');" class="btn btn-sm btn-outline-danger">
                                                    <i class="fa fa-times"></i>
                                                </a>
                                            </td>
                                        </tr>
                                    @empty
                                        <tr>
                                            <td colspan="100%" class="text-center text-muted">No records found</td>
                                        </tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>

                <!-- Pagination -->
                <div class="pull-right">
                    {{ $getRecord->appends(request()->query())->links() }}
                </div>
            </div>
        </div>
        <!-- END RESPONSIVE TABLES -->

    </div>
@endsection

@section('script')
@endsection
