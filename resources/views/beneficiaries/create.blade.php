@extends('layouts.app')

@section('content')
<h2>Add Beneficiary</h2>

<form action="{{ route('beneficiaries.store') }}" method="POST">
    @csrf

    {{-- FULL NAME --}}
    <div class="form-group">
        <label>Full Name</label>
        <input type="text" name="full_name" class="form-control" required>
    </div>

    {{-- COUNTRY --}}
    <div class="form-group mt-2">
        <label>Country</label>
        <input type="text" name="country" class="form-control" required>
    </div>

    {{-- PAYMENT METHOD --}}
    <div class="form-group mt-2">
        <label>Payout Method</label>
        <select name="payout_method" id="payout_method" class="form-control" required>
            <option value="">-- Choose Payment Method --</option>

            @foreach($paymentMethods as $method)
                <option value="{{ $method->method_name }}">
                    {{ $method->method_name }} 
                    @if($method->provider)
                        ({{ $method->provider }})
                    @endif
                </option>
            @endforeach
        </select>
    </div>

    {{-- BANK ACCOUNT DROPDOWN --}}
    <div class="form-group mt-2" id="bankAccountDiv" style="display:none;">
        <label>Select Bank Account</label>
        <select name="bank_account" class="form-control">
            <option value="">-- Choose Account --</option>

            @foreach($bankAccounts as $acc)
                <option value="{{ $acc->account_number }}">
                    {{ $acc->bank_name }} - {{ $acc->account_number }}
                </option>
            @endforeach
        </select>
    </div>

    {{-- MOBILE WALLET --}}
    <div class="form-group mt-2" id="walletDiv" style="display:none;">
        <label>Mobile Wallet Number</label>
        <input type="text" name="mobile_wallet_number" class="form-control">
    </div>

    {{-- SUBMIT --}}
    <button class="btn btn-primary mt-3">Save</button>
</form>

{{-- JAVASCRIPT LOGIC --}}
<script>
    const payoutSelect = document.getElementById('payout_method');
    const bankDiv = document.getElementById('bankAccountDiv');
    const walletDiv = document.getElementById('walletDiv');

    payoutSelect.addEventListener('change', function () {
        const method = this.value.toLowerCase();

        // Bank Payment Method
        if (method.includes('bank')) {
            bankDiv.style.display = 'block';
            walletDiv.style.display = 'none';
        }
        // Mobile Wallet Payment Method
        else if (method.includes('wallet')) {
            walletDiv.style.display = 'block';
            bankDiv.style.display = 'none';
        }
        // Cash or others
        else {
            bankDiv.style.display = 'none';
            walletDiv.style.display = 'none';
        }
    });
</script>

@endsection
