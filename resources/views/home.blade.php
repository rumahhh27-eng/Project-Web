@extends('layouts.main')

@section('content')

{{-- HERO SECTION --}}
<div class="row align-items-center mb-5">
    <div class="col-md-6">
        <h1 class="fw-bold">DoctorFit Gym</h1>
        <p class="text-muted">
            Gym modern saat ini bukan lagi sekadar tempat berisi deretan alat beban,
             melainkan sebuah pusat kebugaran holistik yang menggabungkan teknologi, sains olahraga, dan kenyamanan. Fokus utamanya telah bergeser dari sekadar "membentuk otot" menjadi "membangun kesehatan jangka panjang".
        </p>
        
    </div>

    <div class="col-md-6">
        <img src="{{ asset('images/hero-gym.jpg') }}"
             class="img-fluid rounded shadow"
             alt="Gym Fitness">
    </div>
</div>

{{-- PROGRAM PREVIEW --}}
<div class="row text-center">
    <div class="col-md-4">
        <div class="card shadow">
            <img src="{{ asset('images/cardio.jpg') }}" class="card-img-top">
            <div class="card-body">
                <h5>Cardio Class</h5>
                <p>Latihan meningkatkan stamina</p>
            </div>
        </div>
    </div>

    <div class="col-md-4">
        <div class="card shadow">
            <img src="{{ asset('images/zumba.jpg') }}" class="card-img-top">
            <div class="card-body">
                <h5>Zumba Class</h5>
                <p>Latihan fun dengan musik</p>
            </div>
        </div>
    </div>

    <div class="col-md-4">
        <div class="card shadow">
            <img src="{{ asset('images/yoga.jpg') }}" class="card-img-top">
            <div class="card-body">
                <h5>Yoga Class</h5>
                <p>Relaksasi dan fleksibilitas</p>
            </div>
        </div>
    </div>
</div>

@endsection