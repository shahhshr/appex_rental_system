@extends('layouts.app')

@section('content')
    <div class="container" style="background: linear-gradient(135deg, #f8f9ff 0%, #f0f2ff 100%); min-height: calc(100vh - 200px); padding: 30px; border-radius: 15px; box-shadow: 0 4px 20px rgba(102, 126, 234, 0.1);">
        <!-- Owner Name Header -->
        <h1 style="color: #667eea; margin-bottom: 10px; font-weight: 700;">
            Welcome, {{ Auth::user()->name }}
        </h1>

        <h2 style="color: #667eea; margin-bottom: 30px; font-weight: 700;">Owner Dashboard</h2>


        @if(session('success'))
            <div class="alert alert-success">
                {{ session('success') }}
            </div>
        @endif

        @if(session('error'))
            <div class="alert alert-danger">
                {{ session('error') }}
            </div>
        @endif

        <!-- Action Buttons -->
        <div class="mb-4">
            <a href="{{ route('owner.addCar') }}" class="btn btn-primary">Add Car</a>
            <a href="{{ route('owner.bookings') }}" class="btn btn-info">View Customer Bookings</a>
        </div>

        <h3 style="color: #667eea; margin-top: 20px; margin-bottom: 20px;">Your Cars</h3>

        @if($cars->count() > 0)
            <div class="table-responsive">
                <table class="table table-striped table-bordered">
                    <thead class="table-dark">
                    <tr>
                        <th>Image</th>
                        <th>Car Name</th>
                        <th>Model</th>
                        <th>Price per Day</th>
                        <th>Status</th>
                        <th>Actions</th>
                    </tr>
                    </thead>
                    <tbody>
                    @foreach($cars as $car)
                        <tr>
                            <td>
                                @if($car->image)
                                    <img src="{{ asset('storage/' . $car->image) }}"
                                         alt="{{ $car->name }}"
                                         class="img-thumbnail"
                                         style="width: 80px; height: 60px; object-fit: cover;">
                                @else
                                    <div class="text-muted" style="width: 80px; height: 60px; display: flex; align-items: center; justify-content: center; border: 1px dashed #ccc;">
                                        No Image
                                    </div>
                                @endif
                            </td>
                            <td>{{ $car->name }}</td>
                            <td>{{ $car->model }}</td>
                            <td>${{ number_format($car->price_per_day, 2) }}</td>
                            <td>
                                @if($car->is_available)
                                    <span class="badge bg-success">Available</span>
                                @else
                                    <span class="badge bg-danger">Not Available</span>
                                @endif
                            </td>
                            <td>
                                <div class="btn-group" role="group">
                                    <a href="{{ route('owner.editCar', $car->id) }}" class="btn btn-warning btn-sm">Edit</a>
                                    <form action="{{ route('owner.deleteCar', $car->id) }}" method="POST" style="display:inline;">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-danger btn-sm"
                                                onclick="return confirm('Are you sure you want to delete this car?')">
                                            Delete
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @endforeach
                    </tbody>
                </table>
            </div>
        @else
            <div class="alert alert-info">
                You haven't added any cars yet. <a href="{{ route('owner.addCar') }}">Add your first car</a>.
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
        .table img {
            border-radius: 5px;
            border: 2px solid #dee2e6;
        }
        .btn-group .btn {
            margin-right: 5px;
        }
        .badge {
            font-size: 0.85em;
        }
        .alert {
            border-radius: 10px;
        }
        .btn-primary {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            border: none;
        }
        .btn-primary:hover {
            background: linear-gradient(135deg, #5568d3 0%, #6a3d8f 100%);
        }
        .btn-info {
            background: linear-gradient(135deg, #36d1dc 0%, #5b86e5 100%);
            border: none;
            color: white;
        }
        .btn-info:hover {
            background: linear-gradient(135deg, #2cbbc6 0%, #4b73c8 100%);
        }
    </style>
@endsection
