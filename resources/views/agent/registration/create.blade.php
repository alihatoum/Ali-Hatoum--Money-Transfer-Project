@extends('layouts.app')

@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card">
                <div class="card-header">{{ __('Become an Agent') }}</div>

                <div class="card-body">
                    <form method="POST" action="{{ route('agent.register.store') }}" enctype="multipart/form-data">
                        @csrf

                        <div class="row mb-3">
                            <label for="business_name" class="col-md-4 col-form-label text-md-end">{{ __('Business Name') }}</label>

                            <div class="col-md-6">
                                <input id="business_name" type="text" class="form-control @error('business_name') is-invalid @enderror" name="business_name" value="{{ old('business_name') }}" required autocomplete="business_name" autofocus>

                                @error('business_name')
                                    <span class="invalid-feedback" role="alert">
                                        <strong>{{ $message }}</strong>
                                    </span>
                                @enderror
                            </div>
                        </div>

                        <div class="row mb-3">
                            <label for="license_number" class="col-md-4 col-form-label text-md-end">{{ __('License Number') }}</label>

                            <div class="col-md-6">
                                <input id="license_number" type="text" class="form-control @error('license_number') is-invalid @enderror" name="license_number" value="{{ old('license_number') }}" required>

                                @error('license_number')
                                    <span class="invalid-feedback" role="alert">
                                        <strong>{{ $message }}</strong>
                                    </span>
                                @enderror
                            </div>
                        </div>

                        <div class="row mb-3">
                            <label for="document" class="col-md-4 col-form-label text-md-end">{{ __('Document (PDF/Image)') }}</label>

                            <div class="col-md-6">
                                <input id="document" type="file" class="form-control @error('document') is-invalid @enderror" name="document" required>

                                @error('document')
                                    <span class="invalid-feedback" role="alert">
                                        <strong>{{ $message }}</strong>
                                    </span>
                                @enderror
                            </div>
                        </div>

                        <div class="row mb-3">
                            <label for="latitude" class="col-md-4 col-form-label text-md-end">{{ __('Latitude') }}</label>
                            <div class="col-md-6">
                                <input id="latitude" type="text" class="form-control" name="latitude" value="{{ old('latitude') }}">
                            </div>
                        </div>

                        <div class="row mb-3">
                            <label for="longitude" class="col-md-4 col-form-label text-md-end">{{ __('Longitude') }}</label>
                            <div class="col-md-6">
                                <input id="longitude" type="text" class="form-control" name="longitude" value="{{ old('longitude') }}">
                            </div>
                        </div>

                        <div class="row mb-3">
                            <label for="working_hours" class="col-md-4 col-form-label text-md-end">{{ __('Working Hours (JSON)') }}</label>
                            <div class="col-md-6">
                                <textarea id="working_hours" class="form-control" name="working_hours">{{ old('working_hours') }}</textarea>
                            </div>
                        </div>

                        <div class="row mb-0">
                            <div class="col-md-6 offset-md-4">
                                <button type="submit" class="btn btn-primary">
                                    {{ __('Register as Agent') }}
                                </button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
