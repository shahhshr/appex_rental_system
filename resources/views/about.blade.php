@extends('layouts.app')

@section('content')
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-md-8">
                <div class="card">
                    <div class="card-header">{{ __('About Us') }}</div>

                    <div class="card-body">
                        <h3>Welcome to {{ config('app.name', 'Laravel') }}</h3>
                        <p>This is a Apex Rental System where you can book vehicle.</p>

                        <h5>Our Mission</h5>
                        <p>To provide excellent service and build amazing web applications.</p>

                        <h5>Contact Information</h5>
                        <p>Email: Apexrentalsysytem@gmail.com</p>
                        <p>Phone: +1 (555) 123-4567</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
