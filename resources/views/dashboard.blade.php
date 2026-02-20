@extends('layouts.app')
@section('content')
<h2>Dashboard</h2>
<div class="row mt-3">
    <div class="col-md-4">
        <div class="card text-white bg-primary mb-3">
            <div class="card-body">
                <h5>Customers</h5>
                <a href="{{ route('customers.index') }}" class="btn btn-light btn-sm">View All</a>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card text-white bg-success mb-3">
            <div class="card-body">
                <h5>Products</h5>
                <a href="{{ route('products.index') }}" class="btn btn-light btn-sm">View All</a>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card text-white bg-warning mb-3">
            <div class="card-body">
                <h5>Orders</h5>
                <a href="{{ route('orders.index') }}" class="btn btn-light btn-sm">View All</a>
            </div>
        </div>
    </div>
</div>
@endsection