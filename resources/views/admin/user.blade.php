 @extends ('admin.header')
  @section('content')
<!-- MAIN -->
<div class="main-content"  id="main">

  <!-- NAVBAR -->
   <div class="navbar d-flex justify-content-between">
    <button class="btn btn-light" onclick="toggleSidebar()">
      <i class="bi bi-list"></i>
    </button>
    <h5 class="mb-0">Manajemen User</h5>
    <button class="btn btn-primary"><i class="bi bi-plus"></i> Tambah User</button>
  </div>

  <!-- STAT CARD -->
  <div class="row mt-4 mb-4">
    <div class="col-md-4">
      <div class="card card-primary p-3">
        <h6>Total User</h6>
        <h4>150</h4>
      </div>
    </div>

    <div class="col-md-4">
      <div class="card card-success p-3">
        <h6>User Aktif</h6>
        <h4>120</h4>
      </div>
    </div>

    <div class="col-md-4">
      <div class="card card-danger p-3">
        <h6>User Nonaktif</h6>
        <h4>30</h4>
      </div>
    </div>
  </div>

  <!-- TABLE -->
  <div class="card">
    <div class="card-header">
      Data User Terdaftar
    </div>

    <div class="card-body">
      <table class="table table-hover align-middle">
        <thead>
          <tr>
            <th>ID</th>
            <th>Nama</th>
            <th>Email</th>
            <th>No HP</th>
            <th>Status</th>
            <th>Terdaftar</th>
            <th>Aksi</th>
          </tr>
        </thead>

        <tbody>
          <tr>
            <td>1</td>
            <td>Putri</td>
            <td>putri@mail.com</td>
            <td>08123456789</td>
            <td><span class="badge bg-success">Aktif</span></td>
            <td>20 Apr 2026</td>
            <td>
              <button class="btn btn-warning btn-sm"><i class="bi bi-pencil"></i></button>
              <button class="btn btn-danger btn-sm"><i class="bi bi-trash"></i></button>
            </td>
          </tr>

          <tr>
            <td>2</td>
            <td>Budi</td>
            <td>budi@mail.com</td>
            <td>08234567890</td>
            <td><span class="badge bg-danger">Nonaktif</span></td>
            <td>18 Apr 2026</td>
            <td>
              <button class="btn btn-warning btn-sm"><i class="bi bi-pencil"></i></button>
              <button class="btn btn-danger btn-sm"><i class="bi bi-trash"></i></button>
            </td>
          </tr>

        </tbody>
      </table>
    </div>
  </div>

<style>
    /* CARD */
.card {
  border: none;
  border-radius: var(--radius);
  box-shadow: 0 6px 18px rgba(0,0,0,0.06);
  transition: var(--transition);
}

.card:hover {
  transform: translateY(-5px);
}

.card-primary { background: var(--primary); color: white; }
.card-success { background: var(--success); color: white; }
.card-warning { background: var(--warning); color: white; }
.card-danger { background: var(--danger); color: white; }

/* TABLE */
.table thead {
  background: var(--primary);
  color: white;
}

.table tbody tr:hover {
  background: rgba(0,0,0,0.03);
}

</style>

 @endsection ('admin.footer')