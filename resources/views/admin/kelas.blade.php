@extends('layouts.main')

@section('content')
<h2>Kelola Kelas Gym</h2>
<p>Simulasi CRUD Kelas Gym (tanpa database)</p>

<!-- Tombol Tambah -->
<button class="btn btn-success mb-3" data-bs-toggle="modal" data-bs-target="#tambahKelasModal">
  Tambah Kelas
</button>

<!-- Modal Tambah Kelas -->
<div class="modal fade" id="tambahKelasModal" tabindex="-1" aria-labelledby="tambahKelasLabel" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content">
      <form id="tambahKelasForm">
        <div class="modal-header">
          <h5 class="modal-title" id="tambahKelasLabel">Tambah Kelas</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
        </div>
        <div class="modal-body">
          <div class="mb-3">
            <label>Nama Kelas</label>
            <input type="text" id="tambahNamaKelas" class="form-control" placeholder="Masukkan nama kelas" required>
          </div>
          <div class="mb-3">
            <label>Jenis</label>
            <select id="tambahJenisKelas" class="form-select">
              <option>Cardio</option>
              <option>Zumba</option>
              <option>Yoga</option>
              <option>Angkat Beban</option>
            </select>
          </div>
          <div class="mb-3">
            <label>Jadwal</label>
            <input type="text" id="tambahJadwalKelas" class="form-control" placeholder="Contoh: Senin 18:00-19:00" required>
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

<!-- Modal Edit Kelas -->
<div class="modal fade" id="editKelasModal" tabindex="-1" aria-labelledby="editKelasLabel" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content">
      <form id="editKelasForm">
        <div class="modal-header">
          <h5 class="modal-title" id="editKelasLabel">Edit Kelas</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
        </div>
        <div class="modal-body">
          <input type="hidden" id="editRowIndexKelas">
          <div class="mb-3">
            <label>Nama Kelas</label>
            <input type="text" id="editNamaKelas" class="form-control" required>
          </div>
          <div class="mb-3">
            <label>Jenis</label>
            <select class="form-select" id="editJenisKelas">
              <option>Cardio</option>
              <option>Zumba</option>
              <option>Yoga</option>
              <option>Angkat Beban</option>
            </select>
          </div>
          <div class="mb-3">
            <label>Jadwal</label>
            <input type="text" id="editJadwalKelas" class="form-control" required>
          </div>
        </div>
        <div class="modal-footer">
          <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
          <button type="submit" class="btn btn-primary">Simpan Perubahan</button>
        </div>
      </form>
    </div>
  </div>
</div>

<!-- Tabel Kelas -->
<table class="table table-bordered table-striped">
  <thead class="table-dark">
    <tr>
      <th>No</th>
      <th>Nama Kelas</th>
      <th>Jenis</th>
      <th>Jadwal</th>
      <th>Aksi</th>
    </tr>
  </thead>
  <tbody id="tabelKelas">
    <tr>
      <td>1</td>
      <td>Cardio Pemula</td>
      <td>Cardio</td>
      <td>Senin 18:00-19:00</td>
      <td>
        <button class="btn btn-warning btn-sm">Edit</button>
        <button class="btn btn-danger btn-sm">Hapus</button>
      </td>
    </tr>
    <tr>
      <td>2</td>
      <td>Zumba Fun</td>
      <td>Zumba</td>
      <td>Rabu 17:00-18:00</td>
      <td>
        <button class="btn btn-warning btn-sm">Edit</button>
        <button class="btn btn-danger btn-sm">Hapus</button>
      </td>
    </tr>
  </tbody>
</table>

@endsection

@section('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
  const tabel = document.getElementById('tabelKelas');

  // Fungsi attach event ke row (Edit + Hapus)
  function attachRowEvents(row) {
    const editBtn = row.querySelector('.btn-warning');
    const delBtn = row.querySelector('.btn-danger');

    // Tombol Edit
    editBtn.addEventListener('click', function() {
      const rowIndex = Array.from(tabel.rows).indexOf(row);
      document.getElementById('editRowIndexKelas').value = rowIndex;
      document.getElementById('editNamaKelas').value = row.cells[1].innerText;
      document.getElementById('editJenisKelas').value = row.cells[2].innerText;
      document.getElementById('editJadwalKelas').value = row.cells[3].innerText;
      new bootstrap.Modal(document.getElementById('editKelasModal')).show();
    });

    // Tombol Hapus
    delBtn.addEventListener('click', function() {
      row.remove();
      updateRowNumbers();
    });
  }

  // Update nomor urut
  function updateRowNumbers() {
    Array.from(tabel.rows).forEach((row, index) => {
      row.cells[0].innerText = index + 1;
    });
  }

  // Attach event ke semua row awal
  Array.from(tabel.rows).forEach(attachRowEvents);

  // Tambah Kelas
  document.getElementById('tambahKelasForm').addEventListener('submit', function(e) {
    e.preventDefault();
    const nama = document.getElementById('tambahNamaKelas').value;
    const jenis = document.getElementById('tambahJenisKelas').value;
    const jadwal = document.getElementById('tambahJadwalKelas').value;

    const rowCount = tabel.rows.length + 1;
    const newRow = tabel.insertRow();
    newRow.innerHTML = `
      <td>${rowCount}</td>
      <td>${nama}</td>
      <td>${jenis}</td>
      <td>${jadwal}</td>
      <td>
        <button class="btn btn-warning btn-sm">Edit</button>
        <button class="btn btn-danger btn-sm">Hapus</button>
      </td>
    `;

    this.reset();
    bootstrap.Modal.getInstance(document.getElementById('tambahKelasModal')).hide();

    // Attach event ke row baru
    attachRowEvents(newRow);
  });

  // Edit Kelas
  document.getElementById('editKelasForm').addEventListener('submit', function(e) {
    e.preventDefault();
    const rowIndex = document.getElementById('editRowIndexKelas').value;
    const row = tabel.rows[rowIndex];
    row.cells[1].innerText = document.getElementById('editNamaKelas').value;
    row.cells[2].innerText = document.getElementById('editJenisKelas').value;
    row.cells[3].innerText = document.getElementById('editJadwalKelas').value;
    bootstrap.Modal.getInstance(document.getElementById('editKelasModal')).hide();
  });
});
</script>
@endsection
