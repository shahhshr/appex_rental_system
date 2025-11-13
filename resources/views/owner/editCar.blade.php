@extends('layouts.app')

@section('content')
    <div class="container">
        <h2>Edit Car</h2>

        <form action="{{ route('owner.updateCar', $car->id) }}" method="POST" enctype="multipart/form-data">
            @csrf
            @method('PUT')

            <div class="mb-3">
                <label for="name" class="form-label">Car Name:</label>
                <input type="text" name="name" class="form-control" value="{{ old('name', $car->name) }}" required>
                @error('name')
                <div class="text-danger">{{ $message }}</div>
                @enderror
            </div>

            <div class="mb-3">
                <label for="model" class="form-label">Car Model:</label>
                <input type="text" name="model" class="form-control" value="{{ old('model', $car->model) }}" required>
                @error('model')
                <div class="text-danger">{{ $message }}</div>
                @enderror
            </div>

            <div class="mb-3">
                <label for="price" class="form-label">Price per Day ($):</label>
                <input type="number" name="price" class="form-control" value="{{ old('price', $car->price_per_day) }}" step="0.01" min="0" required>
                @error('price')
                <div class="text-danger">{{ $message }}</div>
                @enderror
            </div>

            <div class="mb-3">
                <label for="image" class="form-label">Car Image:</label>
                <input type="file" name="image" class="form-control" accept="image/*">
                @if($car->image)
                    <div class="mt-2">
                        <p>Current Image:</p>
                        <img src="{{ asset('storage/' . $car->image) }}" alt="{{ $car->name }}" class="img-thumbnail" style="max-width: 200px; max-height: 150px;">
                        <div class="form-check mt-2">
                            <input type="checkbox" name="remove_image" value="1" class="form-check-input" id="remove_image">
                            <label for="remove_image" class="form-check-label">Remove current image</label>
                        </div>
                    </div>
                @else
                    <div class="mt-2">
                        <p class="text-muted">No image uploaded</p>
                    </div>
                @endif
                <small class="text-muted">Leave empty to keep current image. Accepted formats: JPG, PNG, JPEG, GIF. Max size: 2MB</small>
                @error('image')
                <div class="text-danger">{{ $message }}</div>
                @enderror
            </div>

            <div class="mb-3 form-check">
                <input type="checkbox" name="availability" value="1" class="form-check-input" id="availability" {{ old('availability', $car->is_available) ? 'checked' : '' }}>
                <label for="availability" class="form-check-label">Available for Rent</label>
            </div>

            <button type="submit" class="btn btn-success">Update Car</button>
            <a href="{{ route('owner.dashboard') }}" class="btn btn-secondary">Cancel</a>
        </form>
    </div>
@endsection
