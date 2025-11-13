@extends('layouts.app')

@section('content')
    <div class="container">
        <h2>Add New Car</h2>

        <form action="{{ route('owner.storeCar') }}" method="POST" enctype="multipart/form-data">
            @csrf

            <div class="mb-3">
                <label for="name" class="form-label">Car Name:</label>
                <input type="text" name="name" class="form-control" value="{{ old('name') }}" required>
                @error('name')
                <div class="text-danger">{{ $message }}</div>
                @enderror
            </div>

            <div class="mb-3">
                <label for="model" class="form-label">Car Model:</label>
                <input type="text" name="model" class="form-control" value="{{ old('model') }}" required>
                @error('model')
                <div class="text-danger">{{ $message }}</div>
                @enderror
            </div>

            <div class="mb-3">
                <label for="price" class="form-label">Price per Day ($):</label>
                <input type="number" name="price" class="form-control" value="{{ old('price') }}" step="0.01" min="0" required>
                @error('price')
                <div class="text-danger">{{ $message }}</div>
                @enderror
            </div>

            <div class="mb-3">
                <label for="image" class="form-label">Car Image:</label>
                <input type="file" name="image" class="form-control" accept="image/*">
                <small class="text-muted">Accepted formats: JPG, PNG, JPEG, GIF. Max size: 2MB</small>
                @error('image')
                <div class="text-danger">{{ $message }}</div>
                @enderror
            </div>

            <div class="mb-3 form-check">
                <input type="checkbox" name="availability" value="1" class="form-check-input" id="availability" {{ old('availability') ? 'checked' : '' }}>
                <label for="availability" class="form-check-label">Available for Rent</label>
            </div>

            <button type="submit" class="btn btn-primary">Add Car</button>
            <a href="{{ route('owner.dashboard') }}" class="btn btn-secondary">Cancel</a>
        </form>
    </div>
@endsection
