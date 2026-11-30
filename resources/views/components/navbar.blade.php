<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>@yield('title', 'Money Transfer')</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
</head>

<body>
<nav class="navbar navbar-expand-lg navbar-dark bg-dark">
  <div class="container">
    <a class="navbar-brand" href="/user/dashboard"><p>Welcome, {{ auth()->user()->name }} (User)</p></a>

    <button class="navbar-toggler" type="button" data-bs-toggle="collapse"
            data-bs-target="#navbarNav" aria-controls="navbarNav"
            aria-expanded="false" aria-label="Toggle navigation">
        <span class="navbar-toggler-icon"></span>
    </button>

    <div class="collapse navbar-collapse" id="navbarNav">

      <ul class="navbar-nav ms-auto">

        <li class="nav-item">
          <a class="nav-link" href="{{ route('transfers.index') }}">Transfers</a>
        </li>

        <li class="nav-item">
          <a class="nav-link" href="{{ route('beneficiaries.index') }}">Beneficiaries</a>
        </li>

        <li class="nav-item">
          <a class="nav-link" href="{{ route('bank_accounts.index') }}">Bank Accounts</a>
        </li>

        <li class="nav-item">
          <a class="nav-link" href="{{ route('payment_methods.index') }}">Payment Methods</a>
        </li>
       @auth
    @if(!auth()->user()->isAgent())
        <li class="nav-item">
            <a class="nav-link" href="{{ route('agents.index') }}">
                Find Agents
            </a>
        </li>
    @endif
@endauth

        
    

        @auth
    @if(auth()->user()->role === 'admin' || auth()->user()->role === 'agent')
        <li class="nav-item">
            <a class="nav-link" href="{{ route('agent.transfers.track.form') }}">
                Track Transfer
            </a>
        </li>
    @endif
@endauth


        <li class="nav-item">
          <a class="nav-link" href="">Notifications</a>
        </li>

        @if(auth()->user()->isAgent())
            <li class="nav-item">
                <a class="nav-link text-warning" href="{{ route('agent.dashboard') }}">Agent Portal</a>
            </li>
        @else
            <li class="nav-item">
                <a class="nav-link text-info" href="{{ route('agent.register') }}">Become an Agent</a>
            </li>
        @endif

        <li class="nav-item ms-3">
          <form method="POST" action="{{ route('logout') }}">
              @csrf
              <button class="btn btn-outline-danger">Logout</button>
          </form>
        </li>

      </ul>

    </div>
  </div>
</nav>


<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>
