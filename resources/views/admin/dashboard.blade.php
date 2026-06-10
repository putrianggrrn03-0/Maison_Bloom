@extends ('admin.header')

@section('content')

<!-- MAIN -->
<div class="main-content" id="main">

    <!-- NAVBAR -->
    <div class="navbar d-flex justify-content-between">

        <button class="btn btn-light"
                onclick="toggleSidebar()">

            <i class="bi bi-list"></i>

        </button>

        <h5 class="mb-0">
            Dashboard
        </h5>

    </div>

    <!-- CARDS -->
    <div class="row mt-4">

        <!-- TOTAL USER -->
        <div class="col-md-3">

            <div class="card card-primary p-3">

                <h6>Total User</h6>

                <h3>
                    {{ $totalUser }}
                </h3>

            </div>

        </div>

        <!-- TOTAL PRODUK -->
        <div class="col-md-3">

            <div class="card card-success p-3">

                <h6>Total Produk</h6>

                <h3>
                    {{ $totalProduct }}
                </h3>

            </div>

        </div>

        <!-- TOTAL TRANSAKSI -->
        <div class="col-md-3">

            <div class="card card-warning p-3">

                <h6>Transaksi</h6>

                <h3>
                    {{ $totalTransaksi }}
                </h3>

            </div>

        </div>

        <!-- PENDAPATAN -->
        <div class="col-md-3">

            <div class="card card-danger p-3">

                <h6>Pendapatan</h6>

                <h3>

                    Rp {{ number_format($totalPendapatan, 0, ',', '.') }}

                </h3>

            </div>

        </div>

    </div>

    <!-- TABLE -->
    <div class="card mt-4">

        <div class="card-header">

            Data User Terbaru

        </div>

        <div class="card-body">

            <table class="table table-hover">

                <thead>

                    <tr>

                        <th>ID</th>
                        <th>Nama</th>
                        <th>Email</th>
                        <th>Status</th>

                    </tr>

                </thead>

                <tbody>

                    @foreach($users as $user)

                        <tr>

                            <td>
                                {{ $user->id }}
                            </td>

                            <td>
                                {{ $user->name }}
                            </td>

                            <td>
                                {{ $user->email }}
                            </td>

                            <td>

                                <span class="badge bg-success">

                                    Aktif

                                </span>

                            </td>

                        </tr>

                    @endforeach

                </tbody>

            </table>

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

.card-primary {
    background: var(--primary);
    color: white;
}

.card-success {
    background: var(--success);
    color: white;
}

.card-warning {
    background: var(--warning);
    color: white;
}

.card-danger {
    background: var(--danger);
    color: white;
}

/* TABLE */
.table thead {
    background: var(--primary);
    color: white;
}

.table tbody tr:hover {
    background: rgba(0,0,0,0.03);
}

</style>

@endsection