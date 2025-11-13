@extends('layouts.app')

@section('content')
    <div class="container" style="background: linear-gradient(135deg, #f8f9ff 0%, #f0f2ff 100%); min-height: calc(100vh - 200px); padding: 30px; border-radius: 15px; box-shadow: 0 4px 20px rgba(102, 126, 234, 0.1);">
        <h2 style="color: #667eea; margin-bottom: 30px; font-weight: 700;">Customer Bookings</h2>

        <a href="{{ route('owner.dashboard') }}"
           class="btn mb-3"
           style="background: linear-gradient(135deg, #36d1dc 0%, #5b86e5 100%);
          border: none;
          color: white;
          border-radius: 8px;
          padding: 8px 16px;
          font-weight: 500;
          box-shadow: 0 2px 8px rgba(91, 134, 229, 0.4);
          text-decoration: none;">
            ← Back to Dashboard
        </a>


    @if($bookings->count() > 0)
            <div class="table-responsive">
                <table class="table table-striped table-bordered">
                    <thead class="table-dark">
                    <tr>
                        <th>Customer Name</th>
                        <th>Email</th>
                        <th>Car</th>
                        <th>Model</th>
                        <th>Booking Date</th>
                        <th>Return Date</th>
                        <th>Total Price</th>
                        <th>Status</th>
                    </tr>
                    </thead>
                    <tbody>
                    @foreach($bookings as $booking)
                        <tr>
                            <td>{{ $booking->customer_name }}</td>
                            <td>{{ $booking->customer_email }}</td>
                            <td>{{ $booking->vehicle_name }}</td>
                            <td>{{ $booking->vehicle_model }}</td>
                            <td>{{ $booking->booking_date }}</td>
                            <td>{{ $booking->return_date }}</td>
                            <td>${{ number_format($booking->total_price, 2) }}</td>
                            <td>
                                <span class="badge
                                    @if($booking->status == 'confirmed') bg-success
                                    @elseif($booking->status == 'pending') bg-warning
                                    @else bg-danger @endif">
                                    {{ ucfirst($booking->status) }}
                                </span>
                            </td>
                        </tr>
                    @endforeach
                    </tbody>
                </table>
            </div>
        @else
            <div class="alert alert-info">No customer has booked your cars yet.</div>
        @endif
    </div>
@endsection
