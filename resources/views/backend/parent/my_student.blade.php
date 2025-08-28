@extends('backend.layouts.app')

@section('content')
    <!-- START BREADCRUMB -->
    <ul class="breadcrumb">
        <li><a href="#">Home</a></li>
        <li class="active">My Children</li>
    </ul>
    <!-- END BREADCRUMB -->

    <!-- PAGE TITLE -->
    <div class="page-title">
        <h2><span class="fa fa-users"></span> My Children</h2>
    </div>
    <!-- END PAGE TITLE -->

    <!-- PAGE CONTENT WRAPPER -->
    <div class="page-content-wrap">

        <!-- START SEARCH PANEL -->
        <div class="row">
            <div class="col-md-12">
                @include('_message')

                <div class="panel panel-default">
                    <div class="panel-heading">
                        <h3 class="panel-title">Search Your Child</h3>
                    </div>

                    <div class="panel-body">
                        <form action="" method="GET">
                            <div class="col-md-2">
                                <label>ID</label>
                                <input type="text" value="{{ Request::get('id') }}" name="id" placeholder="ID"
                                    class="form-control">
                            </div>

                            <div class="col-md-2">
                                <label>First Name</label>
                                <input type="text" name="name" value="{{ Request::get('name') }}"
                                    placeholder="First Name" class="form-control">
                            </div>

                            <div class="col-md-2">
                                <label>Last Name</label>
                                <input type="text" name="last_name" value="{{ Request::get('last_name') }}"
                                    placeholder="Last Name" class="form-control">
                            </div>

                            <div class="col-md-2">
                                <label>Email</label>
                                <input type="text" name="email" value="{{ Request::get('email') }}" placeholder="Email"
                                    class="form-control">
                            </div>

                            <div class="col-md-2">
                                <label>Status</label>
                                <select class="form-control" name="status">
                                    <option value="">Select</option>
                                    <option {{ Request::get('status') == '1' ? 'selected' : '' }} value="1">Active
                                    </option>
                                    <option {{ Request::get('status') == '100' ? 'selected' : '' }} value="100">Inactive
                                    </option>
                                </select>
                            </div>

                            <div style="clear:both;"></div>
                            <br>
                            <div class="col-md-12">
                                <button type="submit" class="btn btn-primary">Search</button>
                                <a href="{{ url('panel/parent/my_student/' . $parent_id) }}" class="btn btn-default">Reset</a>
                            </div>
                        </form>
                    </div>
                </div>

                @if (request()->anyFilled(['id', 'name', 'last_name', 'email', 'status']))
                    <!-- START RESULT TABLE -->
                    <div class="panel panel-default">
                        <div class="panel-heading">
                            <h3 class="panel-title">Search Results</h3>
                        </div>

                        <div class="panel-body">
                            <div class="table-responsive"
                                style="border-radius:8px; overflow-x:auto; box-shadow:0 2px 8px rgba(0,0,0,0.05);">
                                <table class="table table-striped table-hover align-middle" style="min-width:1000px;">
                                    <thead style="background:#343a40; color:white;">
                                        <tr>
                                            <th>ID</th>
                                            <th>Profile</th>
                                            <th>First Name</th>
                                            <th>Last Name</th>
                                            <th>Email</th>
                                            <th>Gender</th>
                                            <th>Phone No</th>
                                            <th>Parent Name</th>
                                            <th>Created At</th>
                                            <th>Action</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @forelse ($getMyStudent as $value)
                                            <tr>
                                                <td>{{ $value->id }}</td>
                                                <td>
                                                    @if (!empty($value->getLogo()))
                                                        <img src="{{ $value->getLogo() }}" alt="Profile"
                                                            style="width:45px; height:45px; border-radius:50%; object-fit:cover;">
                                                    @endif
                                                </td>
                                                <td><strong>{{ $value->name }}</strong></td>
                                                <td>{{ $value->last_name }}</td>
                                                <td>{{ $value->email }}</td>
                                                <td>{{ ucfirst($value->gender) }}</td>
                                                <td>{{ $value->phone_number }}</td>
                                                <th>
                                                    @if (!empty($value->getParentData))
                                                         {{ $value->getParentData->name . ' ' . $value->getParentData->last_name }}
                                                    @endif
                                                </th>
                                                <td>{{ date('d-m-Y H:i A', strtotime($value->created_at)) }}</td>
                                                <td>
                                                    <a href="{{ url('panel/parent/add_student/' . $value->id . '/' . $parent_id) }}"
                                                        class="btn btn-sm btn-success">
                                                        Add to Parent
                                                    </a>
                                                </td>
                                            </tr>
                                        @empty
                                            <tr>
                                                <td colspan="100%" class="text-center text-muted">No children found matching
                                                    the criteria.</td>
                                            </tr>
                                        @endforelse
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                @endif
                <div class="panel-body">
                    <div class="table-responsive"
                        style="border-radius:8px; overflow-x:auto; box-shadow:0 2px 8px rgba(0,0,0,0.05);">
                        <table class="table table-striped table-hover align-middle" style="min-width:1000px;">
                            <thead style="background:#343a40; color:white;">
                                <tr>
                                    <th>ID</th>
                                    <th>Profile</th>
                                    <th>First Name</th>
                                    <th>Last Name</th>
                                    <th>Email</th>
                                    <th>Gender</th>
                                    <th>Phone No</th>
                                    <th>Created At</th>
                                    <th>Action</th>

                                </tr>
                            </thead>
                            <tbody>
                                @forelse ($getRecord as $value)
                                    <tr>
                                        <td>{{ $value->id }}</td>
                                        <td>
                                            @if (!empty($value->getLogo()))
                                                <img src="{{ $value->getLogo() }}" alt="Profile"
                                                    style="width:45px; height:45px; border-radius:50%; object-fit:cover;">
                                            @endif
                                        </td>
                                        <td><strong>{{ $value->name }}</strong></td>
                                        <td>{{ $value->last_name }}</td>
                                        <td>{{ $value->email }}</td>
                                        <td>{{ ucfirst($value->gender) }}</td>
                                        <td>{{ $value->phone_number }}</td>
                                        <td>{{ date('d-m-Y H:i A', strtotime($value->created_at)) }}</td>
                                        <td>
                                            <a href="{{ url('panel/parent/my_student_delete/' . $value->id) }}"
                                                onclick="return confirm('Are you sure you want to delete this student?');"
                                                class="btn btn-sm btn-outline-danger">
                                                <i class="fa fa-times"></i>
                                            </a>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="100%" class="text-center text-muted">No children found matching the
                                            criteria.</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
        <!-- END SEARCH PANEL -->

    </div>
@endsection
