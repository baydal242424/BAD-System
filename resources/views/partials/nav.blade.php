<nav class="navbar navbar-expand-lg navbar-dark bg-dark">
  <div class="container-fluid">
    <a class="navbar-brand" href="{{ url('/') }}">Subscription System</a>
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navMenu">
      <span class="navbar-toggler-icon"></span>
    </button>
    <div class="collapse navbar-collapse" id="navMenu">
        <ul class="navbar-nav me-auto mb-2 mb-lg-0">
          <li class="nav-item"><a class="nav-link" href="{{ route('plans.index') }}">Plans</a></li>
          <li class="nav-item"><a class="nav-link" href="{{ route('customers.index') }}">Customers</a></li>
          <li class="nav-item"><a class="nav-link" href="{{ route('subscriptions.index') }}">Subscriptions</a></li>
          <li class="nav-item"><a class="nav-link" href="{{ route('payments.index') }}">Payments</a></li>
        </ul>
      </div>
  </div>
</nav>
