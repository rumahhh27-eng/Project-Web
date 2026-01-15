@extends('layouts.main')

@section('content')
<h2>Kelola Fasilitas Gym</h2>
<p>Simulasi CRUD Fasilitas Gym (tanpa database)</p>

<!-- Tombol Tambah -->
<button class="btn btn-success mb-3" data-bs-toggle="modal" data-bs-target="#tambahFasilitasModal">
  Tambah Fasilitas
</button>

<!-- Modal Tambah Fasilitas -->
<div class="modal fade" id="tambahFasilitasModal" tabindex="-1" aria-labelledby="tambahFasilitasLabel">
  <div class="modal-dialog">
    <div class="modal-content">
      <form id="tambahFasilitasForm">
        <div class="modal-header">
          <h5 class="modal-title" id="tambahFasilitasLabel">Tambah Fasilitas</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
        </div>
        <div class="modal-body">
          <div class="mb-3">
            <label>Nama Fasilitas</label>
            <input type="text" id="tambahNama" class="form-control" placeholder="Masukkan nama fasilitas" required>
          </div>
          <div class="mb-3">
            <label>Jenis</label>
            <select id="tambahJenis" class="form-select">
              <option>Peralatan</option>
              <option>Fasilitas</option>
              <option>Layanan</option>
            </select>
          </div>
          <div class="mb-3">
            <label>Keterangan</label>
            <input type="text" id="tambahKeterangan" class="form-control" placeholder="Contoh: Loker untuk menyimpan barang" required>
          </div>
        </div>
        <div class="modal-footer">
          <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
          <button type="submit" class="btn btn-primary">Simpan</button>
        </div>
      </form>
    </div>
  </div>
</div>

<!-- Modal Edit Fasilitas -->
<div class="modal fade" id="editFasilitasModal" tabindex="-1" aria-labelledby="tambahFasilitasLabel">

  <div class="modal-dialog">
    <div class="modal-content">
      <form id="editFasilitasForm">
        <div class="modal-header">
          <h5 class="modal-title" id="editFasilitasLabel">Edit Fasilitas</h5>
          <a type="button" href="/admin/fasilitas" class="btn-close" ="modal" aria-label="Close"></a>
        </div>
        <div class="modal-body">
          <input type="hidden" id="editRowIndex">
          <div class="mb-3">
            <label>Nama Fasilitas</label>
            <input type="text" id="editNama" class="form-control" required>
          </div>
          <div class="mb-3">
            <label>Jenis</label>
            <select class="form-select" id="editJenis">
              <option>Peralatan</option>
              <option>Fasilitas</option>
              <option>Layanan</option>
            </select>
          </div>
          <div class="mb-3">
            <label>Keterangan</label>
            <input type="text" id="editKeterangan" class="form-control" required>
          </div>
        </div>
        <div class="modal-footer">
          <a type="button" href="/admin/fasilitas" class="btn btn-secondary" >Batal</a>
          <button type="submit" class="btn btn-primary">Simpan Perubahan</button>
        </div>
      </form>
    </div>
  </div>
</div>

<!-- Tabel Fasilitas -->
<table class="table table-bordered table-striped">
  <thead class="table-dark">
    <tr>
      <th>No</th>
      <th>Nama Fasilitas</th>
      <th>Jenis</th>
      <th>Keterangan</th>
      <th>Aksi</th>
    </tr>
  </thead>
  <tbody id="tabelFasilitas">
    <tr>
      <td>1</td>
      <td>Alat Fitness</td>
      <td>Peralatan</td>
      <td>Treadmill, Dumbbell, Sepeda Statis</td>
      <td>
        <button class="btn btn-warning btn-sm">Edit</button>
        <button class="btn btn-danger btn-sm">Hapus</button>
      </td>
    </tr>
    <tr>
      <td>2</td>
      <td>Locker</td>
      <td>Fasilitas</td>
      <td>Loker untuk menyimpan barang</td>
      <td>
        <button class="btn btn-warning btn-sm">Edit</button>
        <button class="btn btn-danger btn-sm">Hapus</button>
      </td>
    </tr>
    <tr>
      <td>3</td>
      <td>Shower</td>
      <td>Fasilitas</td>
      <td>Kamar mandi & shower untuk mandi setelah gym</td>
      <td>
        <button class="btn btn-warning btn-sm">Edit</button>
        <button class="btn btn-danger btn-sm">Hapus</button>
      </td>
    </tr>
    <tr>
      <td>4</td>
      <td>Personal Trainer</td>
      <td>Layanan</td>
      <td>Pelatih pribadi untuk bimbingan latihan</td>
      <td>
        <button class="btn btn-warning btn-sm">Edit</button>
        <button class="btn btn-danger btn-sm">Hapus</button>
      </td>
    </tr>
  </tbody>
</table>

@endsection

@section('scripts')
@endsection
