 @extends ('admin.header')
  @section('content')

<!-- MAIN -->
<div class="main-content" id="main">

  <!-- NAVBAR -->
  <div class="navbar d-flex justify-content-between">
    <button class="btn btn-light" onclick="toggleSidebar()">
      <i class="bi bi-list"></i>
    </button>
    <h5 class="mb-0">Laporan</h5>
  </div>

  <div class="row mt-4">
    <div class="col-md-4">
      <div class="card card-primary p-3">
        <h6>Total Transaksi</h6>
        <h3>320</h3>
      </div>
    </div>

    <div class="col-md-4">
      <div class="card card-success p-3">
        <h6>Pendapatan</h6>
        <h3>Rp 25JT</h3>
      </div>
    </div>

    <div class="col-md-4">
      <div class="card card-warning p-3">
        <h6>User Aktif</h6>
        <h3>120</h3>
      </div>
    </div>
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