@extends('layouts.main')

@section('content')
<h2>Program Kelas Gym</h2>
<p>Daftar kelas yang tersedia untuk member:</p>

<div class="row text-center">
    <div class="col-md-4">
        <div class="card shadow mb-3">
            <img src="{{ asset('images/cardio.jpg') }}" class="card-img-top">
            <div class="card-body">
                <h5>Cardio Class</h5>
                <p>Latihan meningkatkan stamina</p>
            </div>
        </div>
    </div>

    <div class="col-md-4">
        <div class="card shadow mb-3">
            <img src="{{ asset('images/zumba.jpg') }}" class="card-img-top">
            <div class="card-body">
                <h5>Zumba Class</h5>
                <p>Latihan fun dengan musik</p>
            </div>
        </div>
    </div>

    <div class="col-md-4">
        <div class="card shadow mb-3">
            <img src="{{ asset('images/yoga.jpg') }}" class="card-img-top">
            <div class="card-body">
                <h5>Yoga Class</h5>
                <p>Relaksasi dan fleksibilitas</p>
            </div>
        </div>
    </div>
</div>
@endsection
