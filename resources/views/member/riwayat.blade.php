@extends('layouts.main')

@section('content')
<div class="container mt-4">
    <h2 class="mb-3">Riwayat Aktivitas Member</h2>
    <p class="text-muted">
        Riwayat kelas dan aktivitas gym yang pernah diikuti
    </p>

    <table class="table table-bordered table-striped">
        <thead class="table-dark">
            <tr>
                <th>No</th>
                <th>Nama Program</th>
                <th>Tanggal</th>
                <th>Status</th>
                <th>Keterangan</th>
            </tr>
        </thead>
        <tbody>
            <tr>
                <td>1</td>
                <td>Cardio Training</td>
                <td>10 Januari 2026</td>
                <td><span class="badge bg-success">Selesai</span></td>
                <td>Latihan rutin pagi</td>
            </tr>
            <tr>
                <td>2</td>
                <td>Angkat Beban</td>
                <td>12 Januari 2026</td>
                <td><span class="badge bg-success">Selesai</span></td>
                <td>Fokus otot dada</td>
            </tr>
            <tr>
                <td>3</td>
                <td>Yoga</td>
                <td>15 Januari 2026</td>
                <td><span class="badge bg-warning text-dark">Terjadwal</span></td>
                <td>Relaksasi & fleksibilitas</td>
            </tr>
        </tbody>
    </table>

    <a href="/member/dashboard" class="btn btn-secondary mt-3">
        ← Kembali ke Dashboard
    </a>
</div>
@endsection
