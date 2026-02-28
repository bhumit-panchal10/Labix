@extends('layouts.app')
@section('title', 'Package Description')

@section('content')
    <div class="main-content">
        <div class="page-content">
            <div class="container-fluid">

                <div class="card">
                    <div class="card-header">
                        <h5>Package Description - {{ $package->name }}</h5>
                    </div>

                    <form method="POST" action="{{ route('PackageDescription.store') }}">
                        @csrf

                        <input type="hidden" name="Package_id" value="{{ $package->id }}">

                        <div class="card-body">

                            <div class="mb-3">
                                <label>Who Should Consider It</label>
                                <textarea class="form-control" name="Who_should_consider_it" rows="4">
                                {{ $description->Who_should_consider_it ?? '' }}
                            </textarea>
                            </div>

                            <div class="mb-3">
                                <label>What It Helps With</label>
                                <textarea class="form-control" name="What_it_helps_with" rows="4">
                                {{ $description->What_it_helps_with ?? '' }}
                            </textarea>
                            </div>

                            <div class="mb-3">
                                <label>How Often To Repeat</label>
                                <textarea class="form-control" name="How_often_to_repeat" rows="4">
                                {{ $description->How_often_to_repeat ?? '' }}
                            </textarea>
                            </div>

                        </div>

                        <div class="card-footer text-end">
                            <button class="btn btn-primary">Save</button>
                            <a href="{{ route('PackageMaster.index') }}" class="btn btn-secondary">Cancel</a>
                        </div>

                    </form>
                </div>

            </div>
        </div>
    </div>
@endsection
