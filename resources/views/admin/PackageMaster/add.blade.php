@extends('layouts.app')
@section('title', 'Add Package')
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/choices.js/public/assets/styles/choices.min.css" />
@section('content')
    <div class="main-content">
        <div class="page-content">
            <div class="container-fluid">

                <div class="container">
                    <div class="card">
                        <div class="d-flex justify-content-between card-header">
                            <h5 class="card-title mb-0">Add Package</h5>
                            <a href="{{ route('PackageMaster.index') }}" class="btn btn-sm btn-primary">
                                Back
                            </a>
                        </div>
                        @include('common.alert')

                        <form method="POST" action="{{ route('PackageMaster.store') }}" enctype="multipart/form-data">
                            @csrf

                            <div class="card-body">
                                <div class="row">
                                    <div class="col-md-3">
                                        <label>Name</label>
                                        <input type="text" name="name" class="form-control" required>
                                    </div>

                                    <div class="col-md-3">
                                        <label>Title</label>
                                        <input type="text" name="title" class="form-control" required>
                                    </div>

                                    <div class="col-md-3">
                                        <label>Rate</label>
                                        <input type="text" name="rate" class="form-control" required>
                                    </div>

                                    <div class="col-md-3">
                                        <label>Tests (Multiple)</label>
                                        <select name="tests[]" id="tests" class="form-control" multiple>
                                            @foreach ($tests as $test)
                                                <option value="{{ $test->id }}">{{ $test->name }}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="col-md-12">
                                        <label>Preparation</label>
                                        <textarea class="form-control" name="Preparation" rows="6"></textarea>
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="col-md-6">
                                        <label>Turnaround Time</label>
                                        <input type="text" name="turnaround_time" class="form-control" required>
                                    </div>
                                    <div class="col-md-6">
                                        <label>Image</label>
                                        <input type="file" name="image" class="form-control">
                                    </div>
                                </div>

                                <div class="mb-3">
                                    <label>Description</label>
                                    <textarea class="form-control ckeditor" name="description" rows="6"></textarea>
                                </div>

                                <div class="col-md-6 mt-2">

                                    <div class="form-group {{ $errors->has('metaTitle') ? 'has-error' : '' }} mb-2">

                                        <label for="metaTitle">*Meta Title</label>

                                        <input type="text" id="metaTitle" name="metaTitle" class="form-control"
                                            value="{{ old('metaTitle', isset($metaData) ? $metaData->metaTitle : '') }}"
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

                                            <textarea id="metaKeyword" name="metaKeyword" rows="7" class="form-control" required>{{ old('metaKeyword', isset($metaData) ? $metaData->metaKeyword : '') }}</textarea>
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
                                            <textarea id="metaDescription" name="metaDescription" rows="7" class="form-control">{{ old('metaDescription', isset($metaData) ? $metaData->metaDescription : '') }}</textarea>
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
                                    <textarea id="head" name="head" rows="8" class="form-control">{{ old('head', isset($metaData) ? $metaData->head : '') }}</textarea>
                                    @if ($errors->has('head'))
                                        <em class="invalid-feedback">
                                            {{ $errors->first('head') }}
                                        </em>
                                    @endif
                                </div>

                                <div class="form-group {{ $errors->has('body') ? 'has-error' : '' }} mb-2">
                                    <label for="body">Body</label>
                                    <textarea id="body" name="body" rows="8" class="form-control">{{ old('body', isset($metaData) ? $metaData->body : '') }}</textarea>
                                    @if ($errors->has('body'))
                                        <em class="invalid-feedback">
                                            {{ $errors->first('body') }}
                                        </em>
                                    @endif
                                </div>

                            </div>

                            <div class="card-footer">
                                <button class="btn btn-primary">Submit</button>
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
