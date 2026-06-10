<!DOCTYPE html>
<html>

<head>

    <title>
        Invoice
    </title>

    <style>

        body{
            font-family: sans-serif;
            padding: 30px;
        }

        h2{
            text-align: center;
        }

        table{
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
        }

        table, th, td{
            border: 1px solid #ccc;
        }

        th, td{
            padding: 10px;
            text-align: left;
        }

    </style>

</head>

<body>

    <h2>
        Invoice Maison Bloom
    </h2>

    <p>
        Nama:
        {{ $pesanan->user->name }}
    </p>

    <p>
        Status:
        {{ $pesanan->status }}
    </p>

    <table>

        <thead>

            <tr>

                <th>Produk</th>
                <th>Jumlah</th>
                <th>Harga</th>
                <th>Total</th>

            </tr>

        </thead>

        <tbody>

            @foreach($pesanan->detail as $item)

                <tr>

                    <td>
                        {{ $item->product->nama_produk }}
                    </td>

                    <td>
                        {{ $item->jumlah }}
                    </td>

                    <td>

                        Rp {{ number_format($item->harga,0,',','.') }}

                    </td>

                    <td>

                        Rp {{ number_format($item->harga * $item->jumlah,0,',','.') }}

                    </td>

                </tr>

            @endforeach

        </tbody>

    </table>

    <h3 style="margin-top:20px;">

        Total:
        Rp {{ number_format($pesanan->total_harga,0,',','.') }}

    </h3>

</body>

</html>