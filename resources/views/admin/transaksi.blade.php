@extends('admin.header')

@section('content')

    <div class="main-content" id="main">

        <!-- NAVBAR -->
        <div class="navbar d-flex justify-content-between">

            <button class="btn btn-light" onclick="toggleSidebar()">

                <i class="bi bi-list"></i>

            </button>

            <h5 class="mb-0">
                Transaksi
            </h5>

        </div>

        <!-- TABLE -->
        <div class="card mt-4">

            <div class="card-body">

                <table class="table table-hover">

                    <thead>

                        <tr>

                            <th>ID</th>
                            <th>User</th>
                            <th>Total</th>
                            <th>Status</th>
                            <th>Aksi</th>
                            <th>Invoice</th>

                        </tr>

                    </thead>

                    <tbody>

                        @foreach($pesanans as $pesanan)

                            <tr>

                                <td>
                                    {{ $pesanan->id }}
                                </td>

                                <td>
                                    {{ $pesanan->user->name }}
                                </td>

                                <td>

                                    Rp {{ number_format($pesanan->total_harga, 0, ',', '.') }}

                                </td>

                                <td>

                                    @if($pesanan->status == 'diproses')

                                        <span class="badge bg-warning">

                                            Diproses

                                        </span>

                                    @elseif($pesanan->status == 'dikirim')

                                        <span class="badge bg-primary">

                                            Dikirim

                                        </span>

                                    @else

                                        <span class="badge bg-success">

                                            Selesai

                                        </span>

                                    @endif

                                </td>

                                <td>

                                    <form action="{{ route('admin.transaksi.status', $pesanan->id) }}" method="POST">

                                        @csrf

                                        <select name="status" class="form-select mb-2">

                                            <option value="diproses" {{ $pesanan->status == 'diproses' ? 'selected' : '' }}>

                                                Diproses

                                            </option>

                                            <option value="dikirim" {{ $pesanan->status == 'dikirim' ? 'selected' : '' }}>

                                                Dikirim

                                            </option>

                                            <option value="selesai" {{ $pesanan->status == 'selesai' ? 'selected' : '' }}>

                                                Selesai

                                            </option>

                                        </select>

                                        <button type="submit" class="btn btn-warning btn-sm">

                                            Update

                                        </button>

                                    </form>

                                </td>

                                <td>

                                    <a href="{{ route('user.invoice', $pesanan->id) }}" target="_blank"
                                        class="btn btn-danger btn-sm">

                                        <i class="bi bi-file-earmark-pdf"></i>
                                        Invoice

                                    </a>

                                </td>

                            </tr>

                        @endforeach

                    </tbody>

                </table>

            </div>

        </div>

    </div>

@endsection