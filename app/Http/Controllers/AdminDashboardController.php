<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Vehicle; // Use Vehicle model instead of Car
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage; // Add this for image deletion

class AdminDashboardController extends Controller
{
    public function index(Request $request)
    {
        $searchUser = $request->input('searchUser');

        $users = User::query()
            ->when($searchUser, function ($query, $searchUser) {
                $query->where('name', 'like', "%{$searchUser}%")
                    ->orWhere('email', 'like', "%{$searchUser}%");
            })
            ->get();

        $vehicles = Vehicle::with('owner')->get();

        return view('dashboard.admin', compact('users', 'vehicles', 'searchUser'));
    }


    public function deleteUser($id)
    {
        $user = User::findOrFail($id);
        $user->delete();

        return redirect()->route('admin.dashboard')->with('success', 'User deleted successfully');
    }

    public function deleteVehicle($id)
    {
        $vehicle = Vehicle::findOrFail($id); // Use Vehicle model

        // Delete image if exists (same as in owner controller)
        if ($vehicle->image) {
            Storage::disk('public')->delete($vehicle->image);
        }

        $vehicle->delete();

        return redirect()->route('admin.dashboard')->with('success', 'Vehicle deleted successfully');
    }

    public function viewVehicles(Request $request)
    {
        $search = $request->input('search');

        $vehicles = \App\Models\Vehicle::query()
            ->when($search, function ($query, $search) {
                $query->where('name', 'like', "%{$search}%")
                    ->orWhere('model', 'like', "%{$search}%")
                    ->orWhere('owner_id', 'like', "%{$search}%");
            })
            ->get();

        return view('admin.viewVehicles', compact('vehicles', 'search'));
    }


}
