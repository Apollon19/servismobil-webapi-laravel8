@extends('layouts.app')
@section('title','Customer Dashboard')
@section('content')
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-md-8">
                <div class="card">
                    <div class="card-header">Customer Dashboard</div>
                    <div class="card-body">
                        <p>Selamat datang, {{ auth()->user()->name }}.</p>
                        <form method="POST" action="{{ route('customer.logout') }}">
                            @csrf
                            <button class="btn btn-danger">Logout</button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
