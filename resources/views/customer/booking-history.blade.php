@extends('layouts.app')

@section('title', 'Booking History')

@section('content')
    <div class="container" style="min-height: calc(100vh - 200px); padding: 30px; border-radius: 15px;">

        <h1 style="color: #667eea; margin-bottom: 30px; font-weight: 700;">
            Booking History
        </h1>
        <div class="my-4">
            <a href="{{ route('customer.dashboard') }}"
               class="btn"
               style="background: linear-gradient(135deg, #36d1dc 0%, #5b86e5 100%);
              color: white; border: none; border-radius: 8px;
              padding: 8px 16px; font-weight: 500;
              box-shadow: 0 2px 8px rgba(91, 134, 229, 0.4); text-decoration: none;">
                ← Back to Dashboard
            </a>
        </div>

        {{-- Search Form --}}
        <form action="{{ route('customer.bookingHistory') }}" method="GET" class="mb-4 d-flex align-items-center">
            <input type="text" name="search"
                   class="form-control me-2"
                   style="max-width: 300px;"
                   placeholder="Search bookings by vehicle..."
                   value="{{ request('search') }}">
            <button type="submit" class="btn me-2"
                    style="background: linear-gradient(135deg, #36d1dc 0%, #5b86e5 100%);
                       color: white; border: none; border-radius: 8px;
                       padding: 8px 16px; font-weight: 500;
                       box-shadow: 0 2px 8px rgba(91, 134, 229, 0.4);">
                Search
            </button>
            @if(request('search'))
                <a href="{{ route('customer.bookingHistory') }}"
                   class="btn"
                   style="background: linear-gradient(135deg, #36d1dc 0%, #5b86e5 100%);
                      color: white; border: none; border-radius: 8px;
                      padding: 8px 16px; font-weight: 500;
                      box-shadow: 0 2px 8px rgba(91, 134, 229, 0.4); text-decoration: none;">
                    Clear
                </a>
            @endif
        </form>


    @if($bookings->isEmpty())
            <p>You have no bookings yet.</p>
        @else
            <div class="table-responsive">
                <table class="table table-striped">
                    <thead>
                    <tr>
                        <th>Vehicle</th>
                        <th>Booking Date</th>
                        <th>Return Date</th>
                        <th>Total Price</th>
                        <th>Status</th>
                    </tr>
                    </thead>
                    <tbody>
                    @foreach ($bookings as $booking)
                        <tr>
                            <td>
                                <strong>{{ $booking->vehicle->name }}</strong>
                                ({{ $booking->vehicle->model }})
                            </td>
                            <td>{{ \Carbon\Carbon::parse($booking->booking_date)->format('M d, Y') }}</td>
                            <td>
                                @if($booking->return_date)
                                    {{ \Carbon\Carbon::parse($booking->return_date)->format('M d, Y') }}
                                @else
                                    <span class="text-muted">Not set</span>
                                @endif
                            </td>
                            <td>${{ number_format($booking->total_price, 2) }}</td>
                            <td>
                                <span class="badge bg-{{ $booking->status == 'confirmed' ? 'success' : 'warning' }}">
                                    {{ $booking->status }}
                                </span>
                            </td>
                        </tr>
                    @endforeach
                    </tbody>
                </table>
            </div>
        @endif

    </div>
@endsection
