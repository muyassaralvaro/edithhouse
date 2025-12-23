<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Pasok</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.2.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        .invoice-box {
            max-width: 800px;
            margin: auto;
            padding: 30px;
            border: 1px solid #eee;
            background: #fff;
        }
        .table th, .table td {
            vertical-align: middle;
        }
    </style>
</head>
<body style="height: 100vh;">
    <div class="invoice-box" style="height: 100vh;">  
        <div class="row">
            <div class="col-sm-6">
                <h4>Edith House</h4>
                <p>
                    Jl. Bintan 2 No.113, Jatiasih Indah Bekasi, Kec. Jatiasih, Kota Bks, Jawa Barat 17424
                </p>
            </div>
            <div class="col-sm-6 text-end">
                <h4>Pasok</h4>
                <p>
                    <strong>No. Pasok: </strong>{{ $pasok->id_pasok }}<br>
                    <strong>Tanggal: </strong>{{ \Carbon\Carbon::parse($pasok->tanggal_pasok)->format('d-m-Y') }}<br>
                </p>
            </div>
        </div>

        <hr>

        <div class="row mb-4">
            <div class="col-sm-6">
                <h6>Pemasok:</h6>
                <p>
                    {{ $pasok->pemasok->nama_pemasok ?? '-' }} <br>
                    {{ $pasok->pemasok->alamat ?? '-' }} <br>
                    {{ $pasok->pemasok->hp_pemasok ?? '-' }}
                </p>
            </div>
        </div>

        <table class="table table-bordered">
            <thead class="table-light">
                <tr>
                    <th class="text-center">No.</th>
                    <th>Nama Bahan</th>
                    <th class="text-center">Harga</th>
                    <th class="text-center">Qty</th>
                    <th class="text-end">Jumlah</th>
                </tr>
            </thead>
            <tbody>
                @foreach($table ?? [] as $index => $data)
                <tr>
                    <td class="text-center">{{ $index + 1 }}</td>
                    <td>{{ $data->bahanBaku->nama_bahan ?? $data->nama_bahan ?? '-' }}</td>
                    <td class="text-center">Rp. {{ number_format((int) $data->harga_satuan, 0, ',', '.') }}</td>
                    <td class="text-end">{{ $data->qty }}</td>
                    <td class="text-end">Rp. {{ number_format((int) $data->subtotal, 0, ',', '.') }}</td>
                </tr>
                @endforeach
                <tr>
                    <td colspan="4" class="text-end"><strong>Subtotal</strong></td>
                    <td class="text-end">Rp. {{ number_format((int) $pasok->total_harga, 0, ',', '.') }}</td>
                </tr>
                <tr>
                    <td colspan="4" class="text-end"><strong>Total</strong></td>
                    <td class="text-end"><strong>Rp. {{ number_format((int) $pasok->total_harga, 0, ',', '.') }}</strong></td>
                </tr>
            </tbody>
        </table>

        <div class="d-flex mt-auto" style="margin-top: auto !important;">
            <p class="opacity-0"></p>
            <div class="d-flex ms-auto flex-column mt-auto align-items-center">
                <p>Penerima</p>
                <br><br>
                <p class="fw-bold">{{ $pasok->pegawai->nama_pegawai ?? '-' }}</p>
            </div>
        </div>

        <p class="text-center mt-5 text-muted">© Edith House 2025, All Rights Reserved</p>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.2.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
<script>
    window.print();
    window.onafterprint = function() {
        window.location.href = "{{ url()->previous() }}";
    };
</script>

