@extends('layouts.app')

@section('content')
<div class="container">
    <div class="card shadow">
        <div class="card-body text-center">

            <h3>My Profile</h3>
            <hr>

            <p><strong>Name:</strong> {{ auth()->user()->name }}</p>
            <p><strong>Email:</strong> {{ auth()->user()->email }}</p>
            <p><strong>Account Created:</strong> {{ auth()->user()->created_at }}</p>

        </div>
    </div>
</div>
@endsection