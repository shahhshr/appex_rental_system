@extends('layouts.app')

@section('title', 'Manage Profile')

@section('content')
    <div class="container">

        {{-- Heading with Back Button --}}
        <div class="d-flex flex-column flex-md-row justify-content-between align-items-start align-items-md-center mb-4">
            <h1 style="color: #667eea; font-weight: 700; margin-bottom: 10px;">
                Manage Your Profile
            </h1>

            <a href="{{ route('customer.dashboard') }}"
               class="btn"
               style="background: linear-gradient(135deg, #36d1dc 0%, #5b86e5 100%);
                  color: white; border: none; border-radius: 8px;
                  padding: 8px 16px; font-weight: 500;
                  box-shadow: 0 2px 8px rgba(91, 134, 229, 0.4); text-decoration: none;">
                ← Back to Dashboard
            </a>
        </div>

        {{-- Profile Form --}}
        <form method="POST" action="{{ route('customer.updateProfile') }}">
            @csrf
            <!-- Name Input -->
            <div class="mb-3">
                <label for="name" class="form-label">Name:</label>
                <input type="text" id="name" name="name" value="{{ $user->name }}" class="form-control" required>
            </div>

            <!-- Email Input -->
            <div class="mb-3">
                <label for="email" class="form-label">Email:</label>
                <input type="email" id="email" name="email" value="{{ $user->email }}" class="form-control" required>
            </div>

            <!-- Password Input -->
            <div class="mb-3">
                <label for="password" class="form-label">Password (Leave empty to keep current):</label>
                <input type="password" id="password" name="password" class="form-control">
            </div>

            <!-- Submit Button -->
            <button type="submit" class="btn"
                    style="background: linear-gradient(135deg, #36d1dc 0%, #5b86e5 100%);
               color: white; border: none; border-radius: 8px;
               padding: 8px 16px; font-weight: 500;
               box-shadow: 0 2px 8px rgba(91, 134, 229, 0.4);">
                Update Profile
            </button>
        </form>
    </div>
@endsection
