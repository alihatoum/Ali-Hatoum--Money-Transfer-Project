@extends('layouts.app')

@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card">
                <div class="card-header">{{ __('Verify Payout') }}</div>

                <div class="card-body">
                    @if (session('success'))
                        <div class="alert alert-success" role="alert">
                            {{ session('success') }}
                        </div>
                    @endif

                    <form method="POST" action="{{ route('agent.payout.verify') }}">
                        @csrf

                        <div class="row mb-3">
                            <label for="reference_code" class="col-md-4 col-form-label text-md-end">{{ __('Reference Code') }}</label>

                            <div class="col-md-6">
                                <input id="reference_code" type="text" class="form-control @error('reference_code') is-invalid @enderror" name="reference_code" value="{{ old('reference_code') }}" required autofocus>

                                @error('reference_code')
                                    <span class="invalid-feedback" role="alert">
                                        <strong>{{ $message }}</strong>
                                    </span>
                                @enderror
                            </div>
                        </div>

                        <div class="row mb-3">
                            <label for="otp_code" class="col-md-4 col-form-label text-md-end">{{ __('OTP Code') }}</label>

                            <div class="col-md-6">
                                <input id="otp_code" type="text" class="form-control @error('otp_code') is-invalid @enderror" name="otp_code" required>

                                @error('otp_code')
                                    <span class="invalid-feedback" role="alert">
                                        <strong>{{ $message }}</strong>
                                    </span>
                                @enderror
                            </div>
                        </div>

                        <div class="row mb-0">
                            <div class="col-md-8 offset-md-4">
                                <button type="submit" class="btn btn-primary">
                                    {{ __('Verify & Complete Payout') }}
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
