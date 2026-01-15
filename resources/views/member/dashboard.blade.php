@extends('layouts.main')

@section('content')
<div class="container py-5">
    <div class="row mb-4">
        <div class="col">
            <h2 class="fw-bold text-dark">Dashboard Member</h2>
            <p class="text-muted">Selamat datang kembali, <span class="badge bg-dark px-3 py-2">Member!</span></p>
        </div>
    </div>

    <div class="row g-4">
        <div class="col-md-4">
            <div class="card h-100 border-0 shadow-sm transition-hover">
                <div class="card-body p-4 text-center">
                    <div class="rounded-circle bg-dark text-white mx-auto mb-3 d-flex align-items-center justify-content-center" style="width: 70px; height: 70px;">
                        <i class="bi bi-calendar-check fs-2"></i>
                    </div>
                    <h5 class="fw-bold">Program Kelas</h5>
                    <p class="text-muted small">Cek jadwal dan daftar kelas favoritmu.</p>
                    <a href="/member/program" class="btn btn-dark w-100 py-2">Lihat Program</a>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card h-100 border-0 shadow-sm">
                <div class="card-body p-4 text-center">
                    <div class="rounded-circle bg-dark text-white mx-auto mb-3 d-flex align-items-center justify-content-center" style="width: 70px; height: 70px;">
                        <i class="bi bi-person-badge fs-2"></i>
                    </div>
                    <h5 class="fw-bold">Membership</h5>
                    <p class="text-muted small">Kelola paket langganan keanggotaan Anda.</p>
                    <a href="/member/daftar" class="btn btn-dark w-100 py-2">Daftar Membership</a>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card h-100 border-0 shadow-sm">
                <div class="card-body p-4 text-center">
                    <div class="rounded-circle bg-dark text-white mx-auto mb-3 d-flex align-items-center justify-content-center" style="width: 70px; height: 70px;">
                        <i class="bi bi-clock-history fs-2"></i>
                    </div>
                    <h5 class="fw-bold">Riwayat</h5>
                    <p class="text-muted small">Lihat catatan latihan dan transaksi terakhir.</p>
                    <a href="riwayat" class="btn btn-dark w-100 py-2">Riwayat Latihan</a>
                </div>
            </div>
        </div>
    </div>

    <div class="row mt-5 g-4">
        <div class="col-lg-8">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-header bg-white border-bottom-0 pt-4 px-4">
                    <h5 class="fw-bold m-0"><i class="bi bi-megaphone me-2"></i>Pengumuman Gym</h5>
                </div>
                <div class="card-body px-4">
                    <div class="p-3 mb-2 rounded-3 bg-light border-start border-dark border-4">
                        <p class="m-0 mb-1 fw-bold small">🚨 Update Kelas</p>
                        <p class="m-0 small">Kelas Zumba sore ini ditiadakan karena renovasi studio.</p>
                    </div>
                    <div class="p-3 rounded-3 bg-light border-start border-dark border-4">
                        <p class="m-0 mb-1 fw-bold small">🎉 Promo Spesial</p>
                        <p class="m-0 small">Diskon 20% untuk perpanjangan Membership bulan ini!</p>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-lg-4">
            <div class="card bg-dark text-white border-0 shadow-sm h-100 p-3">
                <div class="card-body text-center d-flex flex-column justify-content-center">
                    <h5 class="fw-bold">Butuh Bantuan?</h5>
                    <p class="small opacity-75 mb-4">Hubungi Admin jika Anda memiliki kendala pada akun atau fasilitas.</p>
                    <a href="https://wa.me/yourphonenumber" class="btn btn-light fw-bold py-2">
                        <i class="bi bi-whatsapp me-2"></i>WhatsApp Admin
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
    /* Memberikan efek halus saat card disorot */
    .card {
        transition: transform 0.3s ease, shadow 0.3s ease;
    }
    .card:hover {
        transform: translateY(-5px);
        box-shadow: 0 10px 20px rgba(0,0,0,0.1) !important;
    }
</style>
@endsection