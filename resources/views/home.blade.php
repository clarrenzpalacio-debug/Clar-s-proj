@extends('layouts.app')

@section('content')
<div class="container-fluid">

    <!-- Welcome Card -->
    <div class="card shadow mb-4" style="background: linear-gradient(135deg,#2ecc71,#27ae60); border-radius:25px; color:white;">
        <div class="card-body">
            <h5>Hello,</h5>
            <h2 class="font-weight-bold">Welcome back!</h2>

            <p class="mt-3 mb-1">
                {{ auth()->user()->name }}
            </p>

            <p>
                {{ auth()->user()->email }}
            </p>
        </div>
    </div>

    <!-- Stats Row -->
    <div class="row">

        <div class="col-md-4">
            <div class="card shadow" style="background:#f4d03f; border-radius:20px;">
                <div class="card-body">
                    <h3>8</h3>
                    <p>Enrolled</p>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card shadow" style="background:#f39c12; border-radius:20px;">
                <div class="card-body">
                    <h3>0</h3>
                    <p>Pending</p>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card shadow" style="background:#2ecc71; border-radius:20px; color:white;">
                <div class="card-body">
                    <h3>Active</h3>
                    <p>Enrollment</p>
                </div>
            </div>
        </div>

    </div>

</div>
@endsection