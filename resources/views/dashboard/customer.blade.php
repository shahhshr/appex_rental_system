@extends('layouts.app')

@section('title', 'Customer Dashboard')

@section('content')
    <div class="container py-4"
         style="background: linear-gradient(135deg, #f8f9ff 0%, #f0f2ff 100%);
            min-height: calc(100vh - 200px);
            padding: 30px;
            border-radius: 15px;
            box-shadow: 0 4px 20px rgba(102, 126, 234, 0.1);">

        <h1 class="mb-4" style="color: #667eea; font-weight: 700;">
            Welcome, {{ auth()->user()->name }}!
        </h1>


        <div class="d-flex flex-column flex-md-row justify-content-between align-items-start align-items-md-center mb-3">
            <h3 style="color: #667eea;">Available Vehicles</h3>
            <div class="mt-2 mt-md-0">
                <a href="{{ route('customer.bookingHistory') }}"
                   class="btn mb-2 mb-md-0 me-0 me-md-2"
                   style="background: linear-gradient(135deg, #36d1dc 0%, #5b86e5 100%);
              color: white; border: none; border-radius: 8px;
              padding: 8px 16px; font-weight: 500;
              box-shadow: 0 2px 8px rgba(91, 134, 229, 0.4); text-decoration: none;">
                    View Booking History →
                </a>

                <a href="{{ route('customer.profile') }}"
                   class="btn mb-2 mb-md-0"
                   style="background: linear-gradient(135deg, #36d1dc 0%, #5b86e5 100%);
              color: white; border: none; border-radius: 8px;
              padding: 8px 16px; font-weight: 500;
              box-shadow: 0 2px 8px rgba(91, 134, 229, 0.4); text-decoration: none;">
                    Manage Profile
                </a>
            </div>
        </div>

        {{-- Search Form --}}
        <form action="{{ route('customer.dashboard') }}" method="GET" class="mb-3 d-flex align-items-center">
            <input type="text" name="search"
                   class="form-control me-2"
                   style="max-width: 300px;"
                   placeholder="Search vehicles..."
                   value="{{ request('search') }}">

            <button type="submit" class="btn me-2"
                    style="background: linear-gradient(135deg, #36d1dc 0%, #5b86e5 100%);
                   color: white; border: none; border-radius: 8px;
                   padding: 8px 16px; font-weight: 500;
                   box-shadow: 0 2px 8px rgba(91, 134, 229, 0.4);">
                Search
            </button>

            @if(request('search'))
                <a href="{{ route('customer.dashboard') }}"
                   class="btn"
                   style="background: linear-gradient(135deg, #36d1dc 0%, #5b86e5 100%);
                  color: white; border: none; border-radius: 8px;
                  padding: 8px 16px; font-weight: 500;
                  box-shadow: 0 2px 8px rgba(91, 134, 229, 0.4); text-decoration: none;">
                    Clear
                </a>
            @endif
        </form>


        {{-- Vehicles Grid --}}
        @if($availableVehicles->isEmpty())
            <p>No vehicles available at the moment.</p>
        @else
            <div class="row">
                @foreach ($availableVehicles as $vehicle)
                    <div class="col-md-6 mb-3">
                        <div class="card h-100" style="border-radius: 10px; box-shadow: 0 2px 10px rgba(102, 126, 234, 0.1);">
                            <div class="card-body d-flex flex-column">
                                @if($vehicle->image)
                                    <img src="{{ asset('storage/' . $vehicle->image) }}"
                                         alt="{{ $vehicle->name }}"
                                         class="img-thumbnail mb-2"
                                         style="width: 100%; height: 200px; object-fit: cover; border-radius: 8px;">
                                @endif
                                <h5 class="card-title">{{ $vehicle->name }} ({{ $vehicle->model }})</h5>
                                <p class="card-text">${{ number_format($vehicle->price_per_day, 2) }} / day</p>

                                <form action="{{ route('customer.bookVehicle', $vehicle->id) }}" method="POST" class="mt-auto">
                                    @csrf
                                    <div class="mb-2">
                                        <label for="return_date_{{ $vehicle->id }}" class="form-label">Return Date:</label>
                                        <input type="date"
                                               class="form-control"
                                               id="return_date_{{ $vehicle->id }}"
                                               name="return_date"
                                               min="{{ date('Y-m-d', strtotime('+1 day')) }}"
                                               required>
                                    </div>
                                    <button type="submit" class="btn btn-primary w-100">Book Now</button>
                                </form>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        @endif
    </div>

    {{-- Styles --}}
    <style>
        body {
            background: linear-gradient(135deg, #f5f7fa 0%, #e9ecf5 100%);
        }
        .card {
            transition: transform 0.2s;
            background: white;
        }
        .card:hover {
            transform: translateY(-5px);
        }
        .btn-primary {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            border: none;
        }
        .btn-primary:hover {
            background: linear-gradient(135deg, #5568d3 0%, #6a3d8f 100%);
        }
        .table {
            background: white;
            border-radius: 10px;
            overflow: hidden;
            box-shadow: 0 2px 10px rgba(102, 126, 234, 0.1);
        }
        .badge {
            font-size: 0.85em;
        }
        .alert {
            border-radius: 10px;
        }
    </style>
@endsection
