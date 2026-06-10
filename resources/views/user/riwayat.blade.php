@extends('user.header')

@section('content')

    <div class="history-container container mt-5">

        <h2 class="history-title d-flex justify-content-center mb-4">
            Riwayat Pesanan
        </h2>

        @forelse($pesanans as $pesanan)

            <div class="order-card">

                <!-- LEFT -->
                <div class="order-left">

                    <div class="order-id">
                        ORD-{{ $pesanan->id }}
                    </div>

                    <div class="order-meta">
                        {{ $pesanan->created_at->format('d F Y') }}
                    </div>

                    <div class="order-total">
                        Rp {{ number_format($pesanan->total_harga, 0, ',', '.') }}
                    </div>

                </div>

                <!-- RIGHT -->
                <div class="order-right text-end">

                    @if($pesanan->status == 'diproses')

                        <span class="status process">

                            Diproses

                        </span>

                    @elseif($pesanan->status == 'dikirim')

                        <span class="status shipped">

                            Sedang Dikirim

                        </span>

                    @else

                        <span class="status success">

                            Selesai

                        </span>

                    @endif

                    <a href="{{ route('user.invoice', $pesanan->id) }}" class="btn-detail mt-2" target="_blank">

                        Lihat Invoice

                    </a>

                </div>

            </div>

        @empty

            <div class="text-center mt-5">

                <h5>
                    Belum ada pesanan 🌸
                </h5>

            </div>

        @endforelse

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
            box-shadow: 0 10px 25px rgba(0, 0, 0, 0.06);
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