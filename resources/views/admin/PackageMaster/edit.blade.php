@extends('layouts.app')
@section('title', 'Edit Package')
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/choices.js/public/assets/styles/choices.min.css" />
@section('content')

    <div class="container">
        <div class="card">
            <div class="card-header d-flex justify-content-between">
                <h5>Edit Package</h5>
                <a href="{{ route('PackageMaster.index') }}" class="btn btn-sm btn-secondary">Back</a>
            </div>

            <form method="POST" action="{{ route('PackageMaster.update') }}" enctype="multipart/form-data">
                @csrf

                <input type="hidden" name="packageid" value="{{ $package->id }}">

                <div class="card-body">

                    {{-- Name --}}
                    <div class="mb-3">
                        <label>Name <span class="text-danger">*</span></label>
                        <input type="text" name="name" class="form-control" value="{{ old('name', $package->name) }}"
                            required>
                        @error('name')
                            <span class="text-danger">{{ $message }}</span>
                        @enderror
                    </div>

                    {{-- Title --}}
                    <div class="mb-3">
                        <label>Title <span class="text-danger">*</span></label>
                        <input type="text" name="title" class="form-control"
                            value="{{ old('title', $package->title) }}" required>
                        @error('title')
                            <span class="text-danger">{{ $message }}</span>
                        @enderror
                    </div>

                    {{-- Rate --}}
                    <div class="mb-3">
                        <label>Rate <span class="text-danger">*</span></label>
                        <input type="text" name="rate" class="form-control" value="{{ old('rate', $package->rate) }}"
                            oninput="this.value = this.value.replace(/[^0-9]/g, '');" required>
                        @error('rate')
                            <span class="text-danger">{{ $message }}</span>
                        @enderror
                    </div>

                    {{-- Multiple Test Select --}}
                    <div class="mb-3">
                        <label>Select Tests (Multiple)</label>
                        <select name="tests[]" id="tests" class="form-control" multiple>
                            @foreach ($tests as $test)
                                <option value="{{ $test->id }}"
                                    {{ in_array($test->id, $selectedTests) ? 'selected' : '' }}>
                                    {{ $test->name }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    {{-- Description --}}
                    <div class="mb-3">
                        <label>Description</label>
                        <textarea class="form-control" name="description" id="description" rows="6">{{ old('description', $package->description) }}</textarea>
                    </div>

                    {{-- Image --}}
                    <div class="mb-3">
                        <label>Image</label>
                        <input type="file" name="image" class="form-control">
                    </div>

                    {{-- Old Image Preview --}}
                    @if ($package->image)
                        <div class="mb-3">
                            <label>Current Image:</label><br>
                            <img src="{{ asset('uploads/Package/' . $package->image) }}" width="100"
                                style="border-radius:8px;">
                        </div>
                    @endif

                </div>

                <div class="card-footer text-end">
                    <button type="submit" class="btn btn-primary">Update</button>
                    <a href="{{ route('PackageMaster.index') }}" class="btn btn-secondary">Cancel</a>
                </div>

            </form>
        </div>
    </div>

@endsection


@section('scripts')
    <script src="https://cdn.jsdelivr.net/npm/choices.js/public/assets/scripts/choices.min.js"></script>
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const element = document.getElementById('tests');
            const choices = new Choices(element, {
                removeItemButton: true,
                placeholderValue: 'Select Tests',
                searchEnabled: true,
                searchPlaceholderValue: 'Search here...',
            });
        });
    </script>
    <script src="https://cdn.ckeditor.com/4.21.0/standard/ckeditor.js"></script>
    <script>
        CKEDITOR.replace('description');
    </script>

@endsection
