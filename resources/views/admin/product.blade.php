@extends ('admin.header')
@section('content')

  <!-- MAIN -->
  <div class="main-content" id="main">

    <!-- NAVBAR -->
    <div class="navbar d-flex justify-content-between">

      <button class="btn btn-light" onclick="toggleSidebar()">
        <i class="bi bi-list"></i>
      </button>

      <h5 class="mb-0">Manajemen Produk</h5>

      <!-- BUTTON TAMBAH -->
      <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#modalTambah">

        <i class="bi bi-plus"></i>
        Tambah Produk

      </button>

    </div>

    <!-- TABLE -->
    <div class="card mt-4">

      <div class="card-body">

        <table class="table table-hover align-middle">

          <thead>

            <tr>
              <th>ID</th>
              <th>Nama Produk</th>
              <th>Gambar</th>
              <th>Kategori</th>
              <th>Harga</th>
              <th>Stok</th>
              <th>Status</th>
              <th>Aksi</th>
            </tr>

          </thead>

          <tbody>

            @foreach($products as $product)

              <tr>

                <!-- ID -->
                <td>
                  {{ $product->id }}
                </td>

                <!-- NAMA PRODUK -->
                <td>
                  {{ $product->nama_produk }}
                </td>

                <!-- GAMBAR -->
                <td>

                  @if($product->gambar)

                    <img src="{{ asset('storage/' . $product->gambar) }}" width="70" height="70" style="object-fit:cover;
                                      border-radius:12px;">

                  @endif

                </td>

                <!-- KATEGORI -->
                <td>
                  {{ $product->kategori }}
                </td>

                <!-- HARGA -->
                <td>
                  Rp {{ number_format($product->harga, 0, ',', '.') }}
                </td>

                <!-- STOK -->
                <td>
                  {{ $product->stok }}
                </td>

                <!-- STATUS -->
                <td>

                  @if($product->stok > 0)

                    <span class="badge bg-success">
                      Tersedia
                    </span>

                  @else

                    <span class="badge bg-danger">
                      Habis
                    </span>

                  @endif

                </td>

                <!-- AKSI -->
                <td>

                  <!-- EDIT -->
                  <button type="button" class="btn btn-warning btn-sm" data-bs-toggle="modal"
                    data-bs-target="#edit{{ $product->id }}">

                    <i class="bi bi-plus"></i>

                  </button>

                  <!-- HAPUS -->
                  <form action="/admin/product/delete/{{ $product->id }}" method="POST" style="display:inline-block;">

                    @csrf

                    <button class="btn btn-danger btn-sm">

                      <i class="bi bi-trash"></i>

                    </button>

                  </form>

                </td>

              </tr>




            @endforeach

          </tbody>

        </table>

      </div>

    </div>
  </div>
  {{-- MODAL EDIT --}}
@foreach($products as $product)

<div class="modal fade"
     id="edit{{ $product->id }}"
     tabindex="-1">

    <div class="modal-dialog modal-dialog-centered">

        <div class="modal-content">

            <form action="/admin/product/update/{{ $product->id }}"
                  method="POST"
                  enctype="multipart/form-data">

                @csrf

                <div class="modal-header">

                    <h5 class="modal-title">
                        Edit Produk
                    </h5>

                    <button type="button"
                            class="btn-close"
                            data-bs-dismiss="modal"></button>

                </div>

                <div class="modal-body">

                    <div class="mb-3">

                        <label>Nama Produk</label>

                        <input type="text"
                               name="nama_produk"
                               value="{{ $product->nama_produk }}"
                               class="form-control">

                    </div>

                    <div class="mb-3">

                        <label>Kategori</label>

                        <input type="text"
                               name="kategori"
                               value="{{ $product->kategori }}"
                               class="form-control">

                    </div>

                    <div class="mb-3">

                        <label>Deskripsi</label>

                        <textarea name="deskripsi"
                                  class="form-control">{{ $product->deskripsi }}</textarea>

                    </div>

                    <div class="mb-3">

                        <label>Harga</label>

                        <input type="number"
                               name="harga"
                               value="{{ $product->harga }}"
                               class="form-control">

                    </div>

                    <div class="mb-3">

                        <label>Stok</label>

                        <input type="number"
                               name="stok"
                               value="{{ $product->stok }}"
                               class="form-control">

                    </div>

                    <div class="mb-3">

                        <label>Gambar Baru</label>

                        <input type="file"
                               name="gambar"
                               class="form-control">

                    </div>

                </div>

                <div class="modal-footer">

                    <button type="button"
                            class="btn btn-secondary"
                            data-bs-dismiss="modal">

                        Close

                    </button>

                    <button type="submit"
                            class="btn btn-warning">

                        Update Produk

                    </button>

                </div>

            </form>

        </div>

    </div>

</div>

@endforeach

  <!-- MODAL TAMBAH -->
  <div class="modal fade" id="modalTambah" tabindex="-1">

    <div class="modal-dialog">

      <div class="modal-content">

        <form action="/admin/product/store" method="POST" enctype="multipart/form-data">

          @csrf

          <div class="modal-header">

            <h5 class="modal-title">
              Tambah Produk
            </h5>

          </div>

          <div class="modal-body">

            <div class="mb-3">

              <label>Nama Produk</label>

              <input type="text" name="nama_produk" class="form-control">

            </div>

            <div class="mb-3">

              <label>Kategori</label>

              <input type="text" name="kategori" class="form-control">

            </div>

            <div class="mb-3">

              <label>Deskripsi</label>

              <textarea name="deskripsi" class="form-control"></textarea>

            </div>

            <div class="mb-3">

              <label>Harga</label>

              <input type="number" name="harga" class="form-control">

            </div>

            <div class="mb-3">

              <label>Stok</label>

              <input type="number" name="stok" class="form-control">

            </div>

            <div class="mb-3">

              <label>Gambar</label>

              <input type="file" name="gambar" class="form-control">

            </div>

          </div>

          <div class="modal-footer">

            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">

              Close

            </button>

            <button type="submit" class="btn btn-primary">

              Simpan Produk

            </button>

          </div>

        </form>

      </div>

    </div>

  </div>

  <style>
    /* CARD */
    .card {
      border: none;
      border-radius: var(--radius);
      box-shadow: 0 6px 18px rgba(0, 0, 0, 0.06);
      transition: var(--transition);
    }

    .card:hover {
      transform: translateY(-5px);
    }

    /* TABLE */
    .table thead {
      background: var(--primary);
      color: white;
    }

    .table tbody tr:hover {
      background: rgba(0, 0, 0, 0.03);
    }
  </style>

@endsection ('admin.footer')