@extends('layouts.app')

@section('content')
<div class="row justify-content-center">
    <div class="col-md-8">
        <div class="card shadow-sm">
            <div class="card-header bg-white">
                <h4 class="mb-0">Add New Property</h4>
            </div>
            <div class="card-body">
                <form action="{{ route('admin.properties.store') }}" method="POST">
                    @csrf

                    <div class="mb-3">
                        <label class="form-label">Property Title</label>
                        <input type="text" name="title" value="{{ old('title') }}"
                               class="form-control @error('title') is-invalid @enderror"
                               placeholder="e.g., Luxury 3 BHK Park Facing Flat" required>
                        @error('title') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>

                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Location / Sector</label>
                            <input type="text" name="location" value="{{ old('location') }}"
                                   class="form-control @error('location') is-invalid @enderror"
                                   placeholder="e.g., Dwarka Sector 12" required>
                            @error('location') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>

                        <div class="col-md-3 mb-3">
                            <label class="form-label">BHK</label>
                            <input type="number" name="bhk" value="{{ old('bhk', 2) }}" min="1" max="10"
                                   class="form-control @error('bhk') is-invalid @enderror" required>
                            @error('bhk') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>

                        <div class="col-md-3 mb-3">
                            <label class="form-label">Status</label>
                            <select name="status" class="form-select">
                                <option value="available" {{ old('status') == 'available' ? 'selected' : '' }}>Available</option>
                                <option value="sold" {{ old('status') == 'sold' ? 'selected' : '' }}>Sold</option>
                                <option value="rented" {{ old('status') == 'rented' ? 'selected' : '' }}>Rented</option>
                            </select>
                        </div>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Price (in INR)</label>
                        <input type="number" name="price" value="{{ old('price') }}"
                               class="form-control @error('price') is-invalid @enderror"
                               placeholder="e.g., 12500000" required>
                        <div class="form-text">Enter full numeric value (e.g., 15000000 for 1.5 Cr).</div>
                        @error('price') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Description & Key Amenities</label>
                        <textarea name="description" rows="3"
                                  class="form-control @error('description') is-invalid @enderror"
                                  placeholder="Near metro, covered parking, modular kitchen...">{{ old('description') }}</textarea>
                        <div class="form-text">The AI bot uses this description to answer buyer questions.</div>
                        @error('description') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>

                    <div class="d-flex justify-content-end gap-2">
                        <a href="{{ route('admin.properties.index') }}" class="btn btn-secondary">Cancel</a>
                        <button type="submit" class="btn btn-primary">Save Property</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
