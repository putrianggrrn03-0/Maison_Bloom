 @extends ('admin.header')
  @section('content')

<!-- MAIN -->
<div class="main-content" id="main">

  <!-- NAVBAR -->
  <div class="navbar d-flex justify-content-between">
    <button class="btn btn-light" onclick="toggleSidebar()">
      <i class="bi bi-list"></i>
    </button>
    <h5 class="mb-0">Transaksi</h5>
  </div>

  <div class="card mt-4 p-3">
    <table class="table table-hover">
      <thead>
        <tr>
          <th>ID</th>
          <th>User</th>
          <th>Produk</th>
          <th>Total</th>
          <th>Status</th>
          <th>Tanggal</th>
        </tr>
      </thead>
      <tbody>
        <tr>
          <td>1</td>
          <td>Putri</td>
          <td>Motor</td>
          <td>Rp 10.000</td>
          <td><span class="badge bg-success">Selesai</span></td>
          <td>20 Apr 2026</td>
        </tr>
      </tbody>
    </table>
  </div>

</div>
<style>
    /* NAVBAR */
.navbar {
  background: var(--white);
  border-radius: var(--radius);
  padding: 15px;
  box-shadow: 0 4px 10px rgba(0,0,0,0.05);
}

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