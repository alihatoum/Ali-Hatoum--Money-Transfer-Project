@extends('layouts.app')

@section('content')

<h2>Payment Methods</h2>

<a href="{{ route('payment_methods.create') }}" class="btn btn-primary">Add Payment Method</a>

<table class="table mt-3">
    <thead>
        <tr>
            <th>Method</th>
            <th>Provider</th>
            <th>Status</th>
            <th>Actions</th>
        </tr>
    </thead>

    <tbody>
        @foreach($paymentMethods as $method)
        <tr>
            <td>{{ $method->method_name }}</td>
            <td>{{ $method->provider ?? '-' }}</td>
            <td>
                @if($method->active)
                    <span class="text-success">✔ Active</span>
                @else
                    <span class="text-danger">✘ Inactive</span>
                @endif
            </td>

            <td>
                <a href="{{ route('payment_methods.edit', $method) }}" class="btn btn-warning btn-sm">Edit</a>

                <form action="{{ route('payment_methods.destroy', $method) }}" method="POST" style="display:inline-block">
                    @csrf
                    @method('DELETE')
                    <button class="btn btn-danger btn-sm">Remove</button>
                </form>
            </td>
        </tr>
        @endforeach
    </tbody>
</table>

@endsection
