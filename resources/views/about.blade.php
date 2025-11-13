@extends('layouts.app')

@section('content')
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-md-8">
                <div class="card">
                    <div class="card-header">{{ __('About Us') }}</div>

                    <div class="card-body">
                        <h3>Welcome to {{ config('app.name', 'Laravel') }}</h3>
                        <p>This is a simple about page for our application. Here you can add information about your company, team, or project.</p>

                        <h5>Our Mission</h5>
                        <p>To provide excellent service and build amazing web applications using Laravel.</p>

                        <h5>Contact Information</h5>
                        <p>Email: info@example.com</p>
                        <p>Phone: +1 (555) 123-4567</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
