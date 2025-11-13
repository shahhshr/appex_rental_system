<?php

namespace App\Http\Controllers;

use App\Models\Feedback;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class FeedbackController extends Controller
{
    /**
     * Show the feedback form
     */
    public function create()
    {
        return view('feedback');
    }

    /**
     * Store feedback
     */
    public function store(Request $request)
    {
        $request->validate([
            'rating' => 'required|integer|min:1|max:5',
            'comment' => 'required|string|max:1000',
        ]);

        // Create feedback
        Feedback::create([
            'user_id' => Auth::id(), // Will be null if guest
            'customer_name' => Auth::check() ? Auth::user()->name : 'Guest',
            'rating' => $request->rating,
            'comment' => $request->comment,
        ]);

        return redirect()->back()->with('success', 'Thank you for your feedback!');
    }

    /**
     * Show all feedbacks (for admin)
     */
    public function index()
    {
        $feedbacks = Feedback::orderBy('created_at', 'desc')->get();
        return view('admin.feedbacks', compact('feedbacks'));
    }
}
