@extends('layouts.main')

@section('content')
<div class="container mt-4">
    <h2 class="mb-4">Fasilitas Gym</h2>
    <p class="text-muted">
        Berikut fasilitas yang tersedia untuk member GymFit
    </p>

    <div class="row">

        <!-- Alat Fitness -->
        <div class="col-md-3 mb-4">
            <div class="card shadow h-100">
                <img src="/images/alat-fitness.jpg" class="card-img-top" alt="Alat Fitness">
                <div class="card-body">
                    <h5 class="card-title">Alat Fitness</h5>
                    <p class="card-text">
                        Treadmill, dumbbell, sepeda statis, dan alat latihan lainnya.
                    </p>
                </div>
            </div>
        </div>

        <!-- Locker -->
        <div class="col-md-3 mb-4">
            <div class="card shadow h-100">
                <img src="/images/locker.jpg" class="card-img-top" alt="Locker">
                <div class="card-body">
                    <h5 class="card-title">Locker</h5>
                    <p class="card-text">
                        Loker aman untuk menyimpan barang pribadi.
                    </p>
                </div>
            </div>
        </div>

        <!-- Shower -->
        <div class="col-md-3 mb-4">
            <div class="card shadow h-100">
                <img src="/images/shower.jpg" class="card-img-top" alt="Shower">
                <div class="card-body">
                    <h5 class="card-title">Shower</h5>
                    <p class="card-text">
                        Kamar mandi dan shower bersih setelah latihan.
                    </p>
                </div>
            </div>
        </div>

        <!-- Personal Trainer -->
        <div class="col-md-3 mb-4">
            <div class="card shadow h-100">
                <img src="/images/trainer.jpg" class="card-img-top" alt="Personal Trainer">
                <div class="card-body">
                    <h5 class="card-title">Personal Trainer</h5>
                    <p class="card-text">
                        Pelatih profesional untuk program latihan pribadi.
                    </p>
                </div>
            </div>
        </div>

    </div>

</div>
@endsection
