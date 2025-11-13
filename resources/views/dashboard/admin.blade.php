@extends('layouts.app')

@section('content')
    <div class="container" style="background: linear-gradient(135deg, #f8f9ff 0%, #f0f2ff 100%); min-height: calc(100vh - 200px); padding: 30px; border-radius: 15px; box-shadow: 0 4px 20px rgba(102, 126, 234, 0.1);">
        <h1 style="color: #667eea; margin-bottom: 30px; font-weight: 700;">Admin Dashboard</h1>

        <a href="{{ route('admin.viewVehicles') }}"
           class="btn mb-3"
           style="background: linear-gradient(135deg, #36d1dc 0%, #5b86e5 100%);
          border: none;
          color: white;
          border-radius: 8px;
          padding: 8px 16px;
          font-weight: 500;
          box-shadow: 0 2px 8px rgba(91, 134, 229, 0.4);
          text-decoration: none;">
            View All Vehicles
        </a>

    @if(session('success'))
            <div class="alert alert-success">
                {{ session('success') }}
            </div>
        @endif

        <!-- Users Heading + Search Bar -->
        <div class="d-flex justify-content-between align-items-center mb-3" style="margin-top: 30px;">
            <h2 style="color: #667eea; font-weight: 700; margin: 0;">Users</h2>

            <form method="GET" action="{{ route('admin.dashboard') }}" class="d-flex" style="gap: 10px;">
                <input type="text" name="searchUser" value="{{ request('searchUser') }}"
                       placeholder="Search by name or email..."
                       class="form-control"
                       style="max-width: 250px; border: 2px solid #667eea; border-radius: 8px; padding: 8px;">
                <button type="submit"
                        class="btn"
                        style="background: linear-gradient(135deg, #36d1dc 0%, #5b86e5 100%);
                       color: white; border: none; border-radius: 8px; padding: 8px 15px;">
                    Search
                </button>
                @if(request('searchUser'))
                    <a href="{{ route('admin.dashboard') }}" class="btn"
                       style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
                      color: white; border: none; border-radius: 8px; padding: 8px 15px;">
                        Clear
                    </a>
                @endif
            </form>
        </div>

        <table class="table table-striped">
            <thead>
            <tr>
                <th>ID</th>
                <th>Name</th>
                <th>Email</th>
                <th>Actions</th>
            </tr>
            </thead>
            <tbody>
            @foreach($users as $user)
                <tr>
                    <td>{{ $user->id }}</td>
                    <td>{{ $user->name }}</td>
                    <td>{{ $user->email }}</td>
                    <td>
                        <form action="{{ route('admin.deleteUser', $user->id) }}" method="POST">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-danger btn-sm"
                                    onclick="return confirm('Are you sure you want to delete this user?')">
                                Delete
                            </button>
                        </form>
                    </td>
                </tr>
            @endforeach
            </tbody>
        </table>

    <style>
        body {
            background: linear-gradient(135deg, #f5f7fa 0%, #e9ecf5 100%);
        }
        .table {
            background: white;
            border-radius: 10px;
            overflow: hidden;
            box-shadow: 0 2px 10px rgba(102, 126, 234, 0.1);
        }
        .table thead tr {
            background-color: #667eea;
            border: 2px solid #4c63d2;
        }
        .table thead th {
            font-weight: 600;
            border-bottom: 2px solid #4c63d2;
        }
        .table img {
            border-radius: 5px;
            border: 2px solid #dee2e6;
        }
        .alert {
            border-radius: 10px;
        }
    </style>
@endsection
