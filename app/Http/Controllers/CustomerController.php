<?php
namespace App\Http\Controllers;

use App\Models\Vehicle;
use App\Models\Booking;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class CustomerController extends Controller
{
    public function dashboard(Request $request)
    {
        $query = Vehicle::where('is_available', 1);

        // Filter by search keyword
        if ($request->filled('search')) {
            $search = $request->input('search');
            $query->where(function($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                    ->orWhere('model', 'like', "%{$search}%");
            });
        }

        $availableVehicles = $query->get();

        return view('dashboard.customer', compact('availableVehicles'));
    }


    public function bookVehicle(Request $request, $id)
    {
        $request->validate([
            'return_date' => 'required|date|after:today'
        ]);

        $vehicle = Vehicle::where('id', $id)->where('is_available', 1)->first();

        if ($vehicle) {
            $bookingDate = now();
            $returnDate = \Carbon\Carbon::parse($request->return_date);
            $days = $bookingDate->diffInDays($returnDate);
            $totalPrice = $vehicle->price_per_day * max(1, $days); // At least 1 day

            Booking::create([
                'vehicle_id' => $vehicle->id,
                'customer_id' => auth()->id(),
                'booking_date' => $bookingDate,
                'return_date' => $returnDate,
                'total_price' => $totalPrice,
                'status' => 'confirmed',
            ]);

            $vehicle->update(['is_available' => 0]);

            return redirect()->route('customer.dashboard')->with('success', 'Vehicle booked successfully!');
        }

        return redirect()->route('customer.dashboard')->with('error', 'Vehicle is no longer available.');
    }



    public function profile()
    {
        return view('profile.manage', ['user' => auth()->user()]);
    }

    public function updateProfile(Request $request)
    {
        // Validate form input
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255|unique:users,email,' . auth()->user()->id,
            'password' => 'nullable|min:8',
        ]);

        // Update the authenticated user's data
        $user = auth()->user();
        $user->name = $request->input('name');
        $user->email = $request->input('email');

        if ($request->filled('password')) {
            $user->password = bcrypt($request->input('password'));
        }

        $user->save();

        return redirect()->route('customer.dashboard')->with('success', 'Profile updated successfully.');
    }
    public function bookingHistory(Request $request)
    {
        // Start query for the logged-in customer's bookings
        $query = Booking::with('vehicle')
            ->where('customer_id', auth()->id());

        // Apply search filter if present
        if ($request->filled('search')) {
            $search = $request->input('search');
            $query->whereHas('vehicle', function($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                    ->orWhere('model', 'like', "%{$search}%");
            });
        }

        $bookings = $query->get();

        return view('customer.booking-history', compact('bookings'));
    }



}
