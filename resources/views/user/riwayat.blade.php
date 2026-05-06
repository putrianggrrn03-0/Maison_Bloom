@extends('user.header')

@section('content')

<div class="history-container container mt-5">

    <h2 class="history-title d-flex justify-content-center mb-4">Riwayat Pesanan</h2>

    <!-- ORDER -->
    <div class="order-card">
        <div class="order-left">
            <div class="order-id">ORD-2026-001</div>
            <div class="order-meta">04 Maret 2026</div>
            <div class="order-total">Rp 350.000</div>
        </div>

        <div class="order-right text-end">
            <span class="status shipped">Sedang Dikirim</span>
            <a href="{{ url('/status-pembayaran') }}" class="btn-detail mt-2">Lihat Detail</a>
        </div>
    </div>

    <!-- ORDER -->
    <div class="order-card">
        <div class="order-left">
            <div class="order-id">ORD-2026-002</div>
            <div class="order-meta">20 Februari 2026</div>
            <div class="order-total">Rp 420.000</div>
        </div>

        <div class="order-right text-end">
            <span class="status success">Selesai</span>
            <a href="{{ url('/status-pembayaran') }}" class="btn-detail mt-2">Lihat Detail</a>
        </div>
    </div>

    <!-- ORDER -->
    <div class="order-card">
        <div class="order-left">
            <div class="order-id">ORD-2026-003</div>
            <div class="order-meta">10 Februari 2026</div>
            <div class="order-total">Rp 275.000</div>
        </div>

        <div class="order-right text-end">
            <span class="status process">Diproses</span>
            <a href="{{ url('/status-pembayaran') }}" class="btn-detail mt-2">Lihat Detail</a>
        </div>
    </div>

</div>

<style>


/* TITLE */
.history-title {
    font-weight: 600;
    color: #2c2c2c;
}

/* CARD */
.order-card {
    background: #fff;
    border-radius: 20px;
    padding: 20px 25px;
    margin-bottom: 20px;
    display: flex;
    justify-content: space-between;
    align-items: center;
    box-shadow: 0 10px 25px rgba(0,0,0,0.06);
    transition: 0.3s;
}

.order-card:hover {
    transform: translateY(-5px);
}

/* LEFT */
.order-id {
    font-weight: 600;
    font-size: 16px;
}

.order-meta {
    font-size: 13px;
    color: #888;
    margin-top: 4px;
}

.order-total {
    margin-top: 8px;
    font-weight: bold;
    color: #c9a227;
}

/* RIGHT */
.order-right {
    display: flex;
    flex-direction: column;
    align-items: flex-end;
}

/* STATUS */
.status {
    padding: 6px 16px;
    border-radius: 20px;
    font-size: 13px;
    font-weight: 600;
}

.success {
    background: #e9f7ef;
    color: #2e7d32;
}

.process {
    background: #fff3cd;
    color: #856404;
}

.shipped {
    background: #e3f2fd;
    color: #1565c0;
}

/* BUTTON */
.btn-detail {
    text-decoration: none;
    background: linear-gradient(135deg, #d4af37, #c9a227);
    color: white;
    padding: 6px 18px;
    border-radius: 20px;
    font-size: 13px;
    transition: 0.3s;
}

.btn-detail:hover {
    opacity: 0.9;
}

</style>

@endsection