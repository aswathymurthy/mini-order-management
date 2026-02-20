<!DOCTYPE html>
<html>
<head>
    <title>Order Management</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
<nav class="navbar navbar-expand-lg navbar-dark bg-primary">
    <div class="container">
        <a class="navbar-brand" href="{{ route('dashboard') }}">Order Management</a>
        <div class="navbar-nav ms-auto">
            <a class="nav-link text-white" href="{{ route('customers.index') }}">Customers</a>
            <a class="nav-link text-white" href="{{ route('products.index') }}">Products</a>
            <a class="nav-link text-white" href="{{ route('orders.index') }}">Orders</a>
            <form method="POST" action="{{ route('logout') }}" class="d-inline">
                @csrf
                <button type="submit" class="btn btn-outline-light btn-sm ms-2">Logout</button>
            </form>
        </div>
    </div>
</nav>
<div class="container mt-4">
    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif
    @if($errors->has('error'))
        <div class="alert alert-danger">{{ $errors->first('error') }}</div>
    @endif
    @yield('content')
</div>
</body>
</html>