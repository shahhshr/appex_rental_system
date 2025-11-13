@extends('layouts.app')

@section('title', 'Feedback')

@section('content')
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-md-6">
                <div class="card">
                    <div class="card-header">
                        <h4 class="mb-0">We Value Your Feedback</h4>
                    </div>
                    <div class="card-body">
                        @if(session('success'))
                            <div class="alert alert-success">
                                {{ session('success') }}
                            </div>
                        @endif

                        <form method="POST" action="{{ route('feedback.store') }}">
                            @csrf

                            <div class="mb-3">
                                <label class="form-label">How would you rate our service?</label>
                                <div class="d-flex justify-content-between">
                                    @for($i = 1; $i <= 5; $i++)
                                        <div class="text-center">
                                            <input type="radio" name="rating" id="rating{{ $i }}" value="{{ $i }}" class="d-none" required>
                                            <label for="rating{{ $i }}" class="star-rating" style="font-size: 2rem; cursor: pointer;">
                                                ⭐
                                            </label>
                                            <div>{{ $i }}</div>
                                        </div>
                                    @endfor
                                </div>
                                @error('rating')
                                <div class="text-danger small">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="mb-3">
                                <label for="comment" class="form-label">Your Comments</label>
                                <textarea class="form-control" id="comment" name="comment" rows="4"
                                          placeholder="Please share your experience with us..." required></textarea>
                                @error('comment')
                                <div class="text-danger small">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="d-grid">
                                <button type="submit" class="btn btn-primary btn-lg">Submit Feedback</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <style>
        .star-rating:hover {
            transform: scale(1.2);
            transition: transform 0.2s;
        }
        input[type="radio"]:checked + .star-rating {
            color: gold;
        }
    </style>
@endsection
