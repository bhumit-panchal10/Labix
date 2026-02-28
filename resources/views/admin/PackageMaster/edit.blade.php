@extends('layouts.app')
@section('title', 'Edit Package')
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/choices.js/public/assets/styles/choices.min.css" />
@section('content')
    <div class="main-content">
        <div class="page-content">
            <div class="container-fluid">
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
                                <div class="row">
                                    {{-- Name --}}
                                    <div class="col-md-3">
                                        <label>Name <span class="text-danger">*</span></label>
                                        <input type="text" name="name" class="form-control"
                                            value="{{ old('name', $package->name) }}" required>
                                        @error('name')
                                            <span class="text-danger">{{ $message }}</span>
                                        @enderror
                                    </div>

                                    {{-- Title --}}
                                    <div class="col-md-3">
                                        <label>Title <span class="text-danger">*</span></label>
                                        <input type="text" name="title" class="form-control"
                                            value="{{ old('title', $package->title) }}" required>
                                        @error('title')
                                            <span class="text-danger">{{ $message }}</span>
                                        @enderror
                                    </div>

                                    {{-- Rate --}}
                                    <div class="col-md-3">
                                        <label>Rate <span class="text-danger">*</span></label>
                                        <input type="text" name="rate" class="form-control"
                                            value="{{ old('rate', $package->rate) }}"
                                            oninput="this.value = this.value.replace(/[^0-9]/g, '');" required>
                                        @error('rate')
                                            <span class="text-danger">{{ $message }}</span>
                                        @enderror
                                    </div>

                                    {{-- Multiple Test Select --}}
                                    <div class="col-md-3">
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
                                </div>

                                <div class="mb-3">
                                    <label>Preparation</label>
                                    <textarea class="form-control" name="Preparation" id="Preparation" rows="6">{{ old('Preparation', $package->Preparation) }}</textarea>
                                </div>
                                <div class="row">

                                    <div class="col-md-3">
                                        <label>Turnaround Time <span class="text-danger">*</span></label>
                                        <input type="text" name="TurnaroundTime" class="form-control"
                                            value="{{ old('TurnaroundTime', $package->TurnaroundTime) }}" required>
                                        @error('TurnaroundTime')
                                            <span class="text-danger">{{ $message }}</span>
                                        @enderror
                                    </div>

                                    {{-- Image --}}
                                    <div class="col-md-3">
                                        <label>Image</label>
                                        <input type="file" name="image" class="form-control">
                                    </div>

                                    {{-- Old Image Preview --}}
                                    @if ($package->image)
                                        <div class="col-md-3">
                                            <label>Current Image:</label><br>
                                            <img src="{{ asset('uploads/Package/' . $package->image) }}" width="100"
                                                style="border-radius:8px;">
                                        </div>
                                    @endif

                                </div>

                                {{-- Description --}}
                                <div class="mb-3">
                                    <label>Description</label>
                                    <textarea class="form-control" name="description" id="description" rows="6">{{ old('description', $package->description) }}</textarea>
                                </div>

                                <div class="col-md-6 mt-2">

                                    <div class="form-group {{ $errors->has('metaTitle') ? 'has-error' : '' }} mb-2">

                                        <label for="metaTitle">*Meta Title</label>

                                        <input type="text" id="metaTitle" name="metaTitle" class="form-control"
                                            value="{{ old('metaTitle', isset($package) ? $package->meta_title : '') }}"
                                            required>
                                        @if ($errors->has('metaTitle'))
                                            <em class="invalid-feedback">
                                                {{ $errors->first('metaTitle') }}
                                            </em>
                                        @endif
                                    </div>
                                </div>

                                <div class="row">
                                    <div class="col-md-6 mt-2">
                                        <div class="form-group {{ $errors->has('metaKeyword') ? 'has-error' : '' }} mb-2">

                                            <label for="metaKeyword">*Meta Keyword</label>

                                            <textarea id="metaKeyword" name="metaKeyword" rows="7" class="form-control" required>{{ old('metaKeyword', isset($package) ? $package->meta_keyword : '') }}</textarea>
                                            @if ($errors->has('metaKeyword'))
                                                <em class="invalid-feedback">
                                                    {{ $errors->first('metaKeyword') }}
                                                </em>
                                            @endif
                                        </div>
                                    </div>

                                    <div class="col-md-6 mt-2">
                                        <div
                                            class="form-group {{ $errors->has('metaDescription') ? 'has-error' : '' }} mb-2">
                                            <label for="metaDescription">Meta Description</label>
                                            <textarea id="metaDescription" name="metaDescription" rows="7" class="form-control">{{ old('metaDescription', isset($package) ? $package->meta_desc : '') }}</textarea>
                                            @if ($errors->has('metaDescription'))
                                                <em class="invalid-feedback">
                                                    {{ $errors->first('metaDescriptions') }}
                                                </em>
                                            @endif
                                        </div>
                                    </div>
                                </div>

                                <div class="form-group {{ $errors->has('head') ? 'has-error' : '' }} mb-2">
                                    <label for="head">Head</label>
                                    <textarea id="head" name="head" rows="8" class="form-control">{{ old('head', isset($package) ? $package->head : '') }}</textarea>
                                    @if ($errors->has('head'))
                                        <em class="invalid-feedback">
                                            {{ $errors->first('head') }}
                                        </em>
                                    @endif
                                </div>

                                <div class="form-group {{ $errors->has('body') ? 'has-error' : '' }} mb-2">
                                    <label for="body">Body</label>
                                    <textarea id="body" name="body" rows="8" class="form-control">{{ old('body', isset($package) ? $package->body : '') }}</textarea>
                                    @if ($errors->has('body'))
                                        <em class="invalid-feedback">
                                            {{ $errors->first('body') }}
                                        </em>
                                    @endif
                                </div>

                            </div>

                            <div class="card-footer text-end">
                                <button type="submit" class="btn btn-primary">Update</button>
                                <a href="{{ route('PackageMaster.index') }}" class="btn btn-secondary">Cancel</a>
                            </div>

                        </form>
                    </div>
                </div>
            </div>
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
