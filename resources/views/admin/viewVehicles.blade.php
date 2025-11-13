@extends('layouts.app')

@section('content')
    <div class="container" style="background: linear-gradient(135deg, #f8f9ff 0%, #f0f2ff 100%); min-height: calc(100vh - 200px); padding: 30px; border-radius: 15px; box-shadow: 0 4px 20px rgba(102, 126, 234, 0.1);">
        <h1 style="color: #667eea; margin-bottom: 30px; font-weight: 700;">All Vehicles</h1>

        <!-- Search Bar -->
        <form method="GET" action="{{ route('admin.viewVehicles') }}" class="d-flex mb-4" style="gap: 10px;">
            <input type="text" name="search" value="{{ request('search') }}"
                   placeholder="Search by name, model, or owner ID..."
                   class="form-control"
                   style="max-width: 300px; border: 2px solid #667eea; border-radius: 8px; padding: 8px;">
            <button type="submit"
                    class="btn btn-primary"
                    style="background: linear-gradient(135deg, #36d1dc 0%, #5b86e5 100%); border: none;">
                Search
            </button>
            @if(request('search'))
                <a href="{{ route('admin.viewVehicles') }}" class="btn btn-secondary"
                   style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); border: none; color: white;">
                    Clear
                </a>
            @endif
        </form>

        <!-- Back Button -->
        <a href="{{ route('admin.dashboard') }}" class="btn btn-info mb-3"
           style="background: linear-gradient(135deg, #36d1dc 0%, #5b86e5 100%); border: none; color: white;">
            ← Back to Dashboard
        </a>

        @if($vehicles->count() > 0)
            <table class="table table-striped">
                <thead>
                <tr>
                    <th>Image</th>
                    <th>ID</th>
                    <th>Name</th>
                    <th>Model</th>
                    <th>Price per Day</th>
                    <th>Availability</th>
                    <th>Owner ID</th>
                    <th>Actions</th>
                </tr>
                </thead>
                <tbody>
                @foreach($vehicles as $vehicle)
                    <tr>
                        <td>
                            @if($vehicle->image)
                                <img src="{{ asset('storage/' . $vehicle->image) }}"
                                     alt="{{ $vehicle->name }}"
                                     class="img-thumbnail"
                                     style="width: 80px; height: 60px; object-fit: cover;">
                            @else
                                <div class="text-muted" style="width: 80px; height: 60px; display: flex; align-items: center; justify-content: center; border: 1px dashed #ccc;">
                                    No Image
                                </div>
                            @endif
                        </td>
                        <td>{{ $vehicle->id }}</td>
                        <td>{{ $vehicle->name }}</td>
                        <td>{{ $vehicle->model }}</td>
                        <td>${{ number_format($vehicle->price_per_day, 2) }}</td>
                        <td>
                            @if($vehicle->is_available)
                                <span class="badge bg-success">Available</span>
                            @else
                                <span class="badge bg-danger">Not Available</span>
                            @endif
                        </td>
                        <td>{{ $vehicle->owner_id }}</td>
                        <td>
                            <form action="{{ route('admin.deleteVehicle', $vehicle->id) }}" method="POST">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-danger btn-sm"
                                        onclick="return confirm('Are you sure you want to delete this vehicle?')">
                                    Delete
                                </button>
                            </form>
                        </td>
                    </tr>
                @endforeach
                </tbody>
            </table>
        @else
            <div class="alert alert-info">
                No vehicles found.
            </div>
        @endif
    </div>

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
