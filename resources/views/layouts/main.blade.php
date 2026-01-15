<!DOCTYPE html>
<html lang="id">
<head>
    
    <meta charset="UTF-8">
    <title>DoctorFit Gym Kuningan</title>

    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>

    {{-- Navbar --}}
    <nav class="navbar navbar-expand-lg navbar-dark bg-dark">
  <div class="container">
    <a class="navbar-brand fw-bold" href="/">GymFit Pro</a>
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav"
      aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
      <span class="navbar-toggler-icon"></span>
    </button>

    <div class="collapse navbar-collapse" id="navbarNav">
      <ul class="navbar-nav ms-auto">

        <!-- Public links -->
        <li class="nav-item">
          <a class="nav-link" href="/">Beranda</a>
        </li>
        <li class="nav-item">
          <a class="nav-link" href="/program">Program</a>
        </li>
        <li class="nav-item">
          <a class="nav-link" href="/fasilitas">Fasilitas</a>
        </li>

        <!-- Admin / Member login -->
        @if(session('admin'))
          <li class="nav-item">
            <a class="nav-link" href="/admin/dashboard">Dashboard Admin</a>
          </li>
          <li class="nav-item">
            <a class="nav-link" href="/admin/logout">Logout</a>
          </li>
        @elseif(session('member'))
          <li class="nav-item">
            <a class="nav-link" href="/member/dashboard">Dashboard Member</a>
          </li>
          <li class="nav-item">
            <a class="nav-link" href="/member/logout">Logout</a>
          </li>
        @else
          <li class="nav-item">
            <a class="nav-link" href="/admin/login">Login Admin</a>
          </li>
          <li class="nav-item">
            <a class="nav-link" href="/member/login">Login Member</a>
          </li>
        @endif

      </ul>
    </div>
  </div>
</nav>


    {{-- Konten --}}
    <div class="container my-5">
        @yield('content')
    </div>

    {{-- Footer --}}
    <footer class="bg-dark text-white text-center py-3">
        © 2026 GymFit Pro
    </footer>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    
<script>
document.addEventListener('DOMContentLoaded', function() {
  const tabel = document.getElementById('tabelFasilitas');

  // Fungsi tambah
  const tambahForm = document.getElementById('tambahFasilitasForm');
  tambahForm.addEventListener('submit', function(e) {
    e.preventDefault();
    const nama = document.getElementById('tambahNama').value;
    const jenis = document.getElementById('tambahJenis').value;
    const keterangan = document.getElementById('tambahKeterangan').value;

    const rowCount = tabel.rows.length + 1;
    const newRow = tabel.insertRow();
    newRow.innerHTML = `
      <td>${rowCount}</td>
      <td>${nama}</td>
      <td>${jenis}</td>
      <td>${keterangan}</td>
      <td>
        <button class="btn btn-warning btn-sm">Edit</button>
        <button class="btn btn-danger btn-sm">Hapus</button>
      </td>
    `;

    // Reset form & close modal
    this.reset();
    bootstrap.Modal.getInstance(document.getElementById('tambahFasilitasModal')).hide();

    attachRowEvents(newRow);
  });

  // Fungsi edit
  const editForm = document.getElementById('editFasilitasForm');
  const editNama = document.getElementById('editNama');
  const editJenis = document.getElementById('editJenis');
  const editKeterangan = document.getElementById('editKeterangan');
  const editRowIndex = document.getElementById('editRowIndex');

  editForm.addEventListener('submit', function(e) {
    e.preventDefault();
    const row = tabel.rows[editRowIndex.value];
    row.cells[1].innerText = editNama.value;
    row.cells[2].innerText = editJenis.value;
    row.cells[3].innerText = editKeterangan.value;
    bootstrap.Modal.getInstance(document.getElementById('editFasilitasModal')).hide();
  });

  // Fungsi untuk attach Edit/Hapus ke row baru
  function attachRowEvents(row) {
    const editBtn = row.querySelector('.btn-warning');
    const delBtn = row.querySelector('.btn-danger');

    editBtn.addEventListener('click', function() {
      editRowIndex.value = row.rowIndex - 1; // header tidak dihitung
      editNama.value = row.cells[1].innerText;
      editJenis.value = row.cells[2].innerText;
      editKeterangan.value = row.cells[3].innerText;
      const modal = new bootstrap.Modal(document.getElementById('editFasilitasModal'));
      modal.show();
    });

    delBtn.addEventListener('click', function() {
      row.remove();
      updateRowNumbers();
    });
  }

  // Attach ke semua row awal
  Array.from(tabel.rows).forEach(attachRowEvents);

  // Update nomor urut setelah hapus
  function updateRowNumbers() {
    Array.from(tabel.rows).forEach((row, index) => {
      row.cells[0].innerText = index + 1;
    });
  }
});
</script>
<script>
document.addEventListener('DOMContentLoaded', function() {
  const tabel = document.getElementById('tabelFasilitas');
  const tambahForm = document.getElementById('tambahFasilitasForm');

  tambahForm.addEventListener('submit', function(e) {
    e.preventDefault();
    const nama = this.querySelector('input').value;
    const jenis = this.querySelector('select').value;
    const keterangan = this.querySelectorAll('input')[1].value;

    const rowCount = tabel.rows.length + 1;
    const newRow = tabel.insertRow();
    newRow.innerHTML = `
      <td>${rowCount}</td>
      <td>${nama}</td>
      <td>${jenis}</td>
      <td>${keterangan}</td>
      <td>
        <button class="btn btn-warning btn-sm">Edit</button>
        <button class="btn btn-danger btn-sm">Hapus</button>
      </td>
    `;

    // Reset form & close modal
    this.reset();
    bootstrap.Modal.getInstance(document.getElementById('tambahFasilitasModal')).hide();

    // Re-attach event listener Edit ke row baru
    const editBtn = newRow.querySelector('.btn-warning');
    editBtn.addEventListener('click', function() {
      const rowIndex = newRow.rowIndex - 1; // adjust for header
      document.getElementById('editRowIndex').value = rowIndex;
      document.getElementById('editNama').value = newRow.cells[1].innerText;
      document.getElementById('editJenis').value = newRow.cells[2].innerText;
      document.getElementById('editKeterangan').value = newRow.cells[3].innerText;
      const modal = new bootstrap.Modal(document.getElementById('editFasilitasModal'));
      modal.show();
    });

    // Tambahkan event listener Hapus
    const delBtn = newRow.querySelector('.btn-danger');
    delBtn.addEventListener('click', function() {
      newRow.remove();
    });
  });
});
</script>
    <script>
document.addEventListener('DOMContentLoaded', function() {
  const editButtons = document.querySelectorAll('.btn-warning'); // tombol edit
  const editNama = document.getElementById('editNama');
  const editJenis = document.getElementById('editJenis');
  const editKeterangan = document.getElementById('editKeterangan');
  const editRowIndex = document.getElementById('editRowIndex');
  const form = document.getElementById('editFasilitasForm');
  const table = document.querySelector('table tbody');

  editButtons.forEach((btn, index) => {
    btn.addEventListener('click', function() {
      const row = btn.closest('tr');
      editRowIndex.value = index;
      editNama.value = row.cells[1].innerText;
      editJenis.value = row.cells[2].innerText;
      editKeterangan.value = row.cells[3].innerText;
      const modal = new bootstrap.Modal(document.getElementById('editFasilitasModal'));
      modal.show();
    });
  });

  form.addEventListener('submit', function(e) {
    e.preventDefault();
    const index = editRowIndex.value;
    const row = table.rows[index];
    row.cells[1].innerText = editNama.value;
    row.cells[2].innerText = editJenis.value;
    row.cells[3].innerText = editKeterangan.value;
    bootstrap.Modal.getInstance(document.getElementById('editFasilitasModal')).hide();
    
  });
  
});
</script>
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
</body>
</html>