<?php

namespace App\Http\Controllers;

use App\Models\Vehicle;
use App\Models\Booking;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class OwnerDashboardController extends Controller
{
    public function index()
    {
        $owner_id = auth()->id();

        // Fetch only the cars owned by logged-in owner
        $cars = Vehicle::where('owner_id', $owner_id)->get();

        // ✅ No more bookings here
        return view('dashboard.owner', compact('cars'));
    }

    public function create()
    {
        return view('owner.addCar');
    }

    public function edit($id)
    {
        $car = Vehicle::where('owner_id', auth()->id())->findOrFail($id);
        return view('owner.editCar', compact('car'));
    }

    public function storeCar(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'model' => 'required|string|max:255',
            'price' => 'required|numeric|min:0',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'availability' => 'boolean'
        ]);

        $imagePath = null;
        if ($request->hasFile('image')) {
            $imagePath = $request->file('image')->store('vehicles', 'public');
        }

        Vehicle::create([
            'name' => $request->name,
            'model' => $request->model,
            'price_per_day' => $request->price,
            'image' => $imagePath,
            'is_available' => $request->availability ?? false,
            'owner_id' => auth()->id()
        ]);

        return redirect()->route('owner.dashboard')->with('success', 'Car added successfully!');
    }

    public function updateCar(Request $request, $id)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'model' => 'required|string|max:255',
            'price' => 'required|numeric|min:0',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'availability' => 'boolean',
            'remove_image' => 'boolean'
        ]);

        $car = Vehicle::where('owner_id', auth()->id())->findOrFail($id);

        $imagePath = $car->image;

        if ($request->remove_image) {
            Storage::disk('public')->delete($car->image);
            $imagePath = null;
        } elseif ($request->hasFile('image')) {
            Storage::disk('public')->delete($car->image);
            $imagePath = $request->file('image')->store('vehicles', 'public');
        }

        $car->update([
            'name' => $request->name,
            'model' => $request->model,
            'price_per_day' => $request->price,
            'image' => $imagePath,
            'is_available' => $request->availability ?? false
        ]);

        return redirect()->route('owner.dashboard')->with('success', 'Car updated successfully!');
    }

    public function deleteCar($id)
    {
        $car = Vehicle::where('owner_id', auth()->id())->findOrFail($id);

        if ($car->image) {
            Storage::disk('public')->delete($car->image);
        }

        $car->delete();

        return redirect()->route('owner.dashboard')->with('success', 'Car deleted successfully!');
    }

    // ✅ Bookings now handled separately
    public function viewBookings()
    {
        $owner_id = auth()->id();

        $cars = Vehicle::where('owner_id', $owner_id)->pluck('id');

        $bookings = Booking::whereIn('vehicle_id', $cars)
            ->join('users', 'bookings.customer_id', '=', 'users.id')
            ->join('vehicles', 'bookings.vehicle_id', '=', 'vehicles.id')
            ->select(
                'bookings.*',
                'users.name as customer_name',
                'users.email as customer_email',
                'vehicles.name as vehicle_name',
                'vehicles.model as vehicle_model'
            )
            ->get();

        return view('owner.bookings', compact('bookings'));
    }
}
