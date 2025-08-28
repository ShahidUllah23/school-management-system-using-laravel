@extends('backend.layouts.app')

@section('content')
    <!-- START BREADCRUMB -->
    <ul class="breadcrumb">
        <li><a href="#">Home</a></li>
        <li class="active">Admin</li>
    </ul>
    <!-- END BREADCRUMB -->

    <!-- PAGE TITLE -->
    <div class="page-title">
        <h2><span class="fa fa-arrow-circle-o-left"></span> Admin</h2>
    </div>
    <!-- END PAGE TITLE -->

    <!-- PAGE CONTENT WRAPPER -->
    <div class="page-content-wrap">
        <div class="row">
            <div class="col-md-12">
                @include('_message')

                <!-- Search Panel -->
                <div class="panel panel-default">
                    <div class="panel-heading">
                        <h3 class="panel-title">Search Admin</h3>
                    </div>
                    <div class="panel-body">
                        <form action="" method="GET">
                            <div class="col-md-2">
                                <label>ID</label>
                                <input type="text" value="{{ Request::get('id') }}" name="id" placeholder="ID" class="form-control">
                            </div>
                            <div class="col-md-2">
                                <label>Name</label>
                                <input type="text" value="{{ Request::get('name') }}" name="name" placeholder="Admin Name" class="form-control">
                            </div>
                            <div class="col-md-2">
                                <label>Email</label>
                                <input type="text" name="email" value="{{ Request::get('email') }}" placeholder="Email" class="form-control">
                            </div>
                            <div class="col-md-2">
                                <label>Address</label>
                                <input type="text" name="address" value="{{ Request::get('address') }}" placeholder="Address" class="form-control">
                            </div>
                            <div class="col-md-2">
                                <label>Status</label>
                                <select class="form-control select" name="status">
                                    <option value="">Select</option>
                                    <option {{ Request::get('status') == '1' ? 'selected' : '' }} value="1">Active</option>
                                    <option {{ Request::get('status') == '100' ? 'selected' : '' }} value="100">Inactive</option>
                                </select>
                            </div>
                            <div class="col-md-2">
                                <label>Role</label>
                                <select class="form-control select" name="is_admin">
                                    <option value="">Select</option>
                                    <option {{ Request::get('is_admin') == '1' ? 'selected' : '' }} value="1">Super Admin</option>
                                    <option {{ Request::get('is_admin') == '2' ? 'selected' : '' }} value="2">Admin</option>
                                </select>
                            </div>
                            <div style="clear:both;"></div>
                            <br>
                            <div class="col-md-12">
                                <button type="submit" class="btn btn-primary">Search</button>
                                <a href="{{ url('panel/admin') }}" class="btn btn-success">Reset</a>
                            </div>
                        </form>
                    </div>
                </div>

                <!-- Admin List Panel -->
                <div class="panel panel-default">
                    <div class="panel-heading">
                        <h3 class="panel-title">Admin List</h3>
                        <a class="btn btn-primary pull-right" href="{{ url('panel/admin/create') }}">Create Admin</a>
                    </div>

                    <div class="panel-body">
                        <div class="table-responsive" style="border-radius:8px; overflow-x:auto; box-shadow:0 2px 8px rgba(0,0,0,0.05);">
                            <table class="table table-striped table-hover align-middle" style="min-width:950px;">
                                <thead style="background:#343a40; color:white;">
                                    <tr>
                                        <th>#</th>
                                        <th>Profile</th>
                                        <th>Admin Name</th>
                                        <th>Email</th>
                                        <th>Address</th>
                                        <th>Status</th>
                                        <th>Role</th>
                                        <th>Created Date</th>
                                        <th>Action</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @forelse ($getRecord as $value)
                                        <tr>
                                            <td>{{ $value->id }}</td>
                                            <td>
                                                @if (!empty($value->getLogo()))
                                                    <img src="{{ $value->getLogo() }}" alt="" style="width:45px; height:45px; border-radius:50%; object-fit:cover;">
                                                @endif
                                            </td>
                                            <td><strong>{{ $value->name }}</strong></td>
                                            <td>{{ $value->email }}</td>
                                            <td>{{ $value->address }}</td>
                                            <td>
                                                <span style="padding:4px 8px; border-radius:4px; font-size:12px; color:white; background:{{ $value->status == '1' ? '#28a745' : '#dc3545' }};">
                                                    {{ $value->status == '1' ? 'Active' : 'Inactive' }}
                                                </span>
                                            </td>
                                            <td>
                                                <span style="padding:4px 8px; border-radius:4px; font-size:12px; color:white; background:{{ $value->is_admin == '1' ? '#007bff' : '#ffc107' }};">
                                                    {{ $value->is_admin == '1' ? 'Super Admin' : 'Admin' }}
                                                </span>
                                            </td>
                                            <td>{{ date('d-m-Y H:i A', strtotime($value->created_at)) }}</td>
                                            <td>
                                                <a href="{{ url('panel/admin/edit/' . $value->id) }}" class="btn btn-sm btn-outline-primary">
                                                    <i class="fa fa-pencil"></i>
                                                </a>
                                                <a href="{{ url('panel/admin/delete/' . $value->id) }}" onclick="return confirm('Are you sure you want to delete this admin?');" class="btn btn-sm btn-outline-danger">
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
    </div>
@endsection

@section('script')
@endsection
