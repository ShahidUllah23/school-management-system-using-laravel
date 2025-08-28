@extends('backend.layouts.app')

@section('content')
    <!-- START BREADCRUMB -->
    <ul class="breadcrumb">
        <li><a href="#">Home</a></li>
        <li class="active">Assign Subject Class</li>
    </ul>
    <!-- END BREADCRUMB -->

    <!-- PAGE TITLE -->
    <div class="page-title">
        <h2><span class="fa fa-arrow-circle-o-left"></span>Assign Subject Class</h2>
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
                        <h3 class="panel-title">Search Assign Subject Class</h3>
                    </div>
                    <div class="panel-body">
                        <form action="" method="GET">
                            <div class="col-md-2">
                                <label>ID</label>
                                <input type="text" value="{{ Request::get('id') }}" name="id" placeholder="ID" class="form-control">
                            </div>
                            <div class="col-md-2">
                                <label>Name</label>
                                <input type="text" value="{{ Request::get('name') }}" name="name" placeholder="Search By Name" class="form-control">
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
                                <a href="{{ url('panel/assign-subject') }}" class="btn btn-success">Reset</a>
                            </div>
                        </form>
                    </div>
                </div>

                <!-- Subject List Panel -->
                <div class="panel panel-default">
                    <div class="panel-heading">
                        <h3 class="panel-title">Assign Subject Class List</h3>
                        <a class="btn btn-primary pull-right" href="{{ url('panel/subject/create') }}">Create Assign Subject</a>
                    </div>
                    <div class="panel-body">
                        <div class="table-responsive" style="border-radius:8px; overflow-x:auto; box-shadow:0 2px 8px rgba(0,0,0,0.05);">
                            <table class="table table-striped table-hover align-middle" style="min-width:750px;">
                                <thead style="background:#343a40; color:white;">
                                    <tr>
                                        <th>#</th>
                                        <th>Subject Name</th>
                                        <th>Type</th>
                                        <th>Status</th>
                                        <th>Created Date</th>
                                        <th>Action</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @forelse ($getRecord as $value)
                                        <tr>
                                            <td>{{ $value->id }}</td>
                                            <td><strong>{{ $value->name }}</strong></td>
                                            <td>
                                                <span style="padding:4px 8px; border-radius:4px; font-size:12px; color:white; background:{{ $value->type == 'Theory' ? '#28a745' : '#dc3545' }};">
                                                    {{ $value->type == 'Theory' ? 'Theory' : 'Practical' }}
                                                </span>
                                            </td>
                                            <td>
                                                <span style="padding:4px 8px; border-radius:4px; font-size:12px; color:white; background:{{ $value->status == '1' ? '#28a745' : '#dc3545' }};">
                                                    {{ $value->status == '1' ? 'Active' : 'Inactive' }}
                                                </span>
                                            </td>
                                            <td>{{ date('d-m-Y H:i A', strtotime($value->created_at)) }}</td>
                                            <td>
                                                <a href="{{ url('panel/assign-subject/edit/' . $value->id) }}" class="btn btn-sm btn-outline-primary">
                                                    <i class="fa fa-pencil"></i>
                                                </a>
                                                <a href="{{ url('panel/assign-subject/delete/' . $value->id) }}" onclick="return confirm('Are you sure you want to delete this subject?');" class="btn btn-sm btn-outline-danger">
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
