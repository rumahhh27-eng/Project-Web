@extends('layouts.main')

@section('content')
<div class="container mt-4">
    <h2 class="mb-4">Dashboard Admin</h2>

    <div class="row">

        <!-- Kelola Kelas -->
        <div class="col-md-4">
            <div class="card shadow mb-4">
                <div class="card-body text-center">
                    <h5 class="card-title">Kelola Kelas Gym</h5>
                    <p class="card-text">
                        Atur kelas Angkat Beban, Cardio, Yoga, Zumba.
                    </p>
                    <a href="/admin/kelas" class="btn btn-primary w-100">
                        Masuk
                    </a>
                </div>
            </div>
        </div>

        <!-- Kelola Fasilitas -->
        <div class="col-md-4">
            <div class="card shadow mb-4">
                <div class="card-body text-center">
                    <h5 class="card-title">Kelola Fasilitas</h5>
                    <p class="card-text">
                        Kelola alat fitness, locker, shower, dan trainer.
                    </p>
                    <a href="/admin/fasilitas" class="btn btn-success w-100">
                        Masuk
                    </a>
                </div>
            </div>
        </div>

        <!-- Logout -->
        <div class="col-md-4">
            <div class="card shadow mb-4 border-danger">
                <div class="card-body text-center">
                    <h5 class="card-title text-danger">Logout</h5>
                    <p class="card-text">
                        Keluar dari dashboard admin.
                    </p>
                    <a href="/admin/logout" class="btn btn-danger w-100">
                        Logout
                    </a>
                </div>
            </div>
        </div>

    </div>
</div>
@endsection
