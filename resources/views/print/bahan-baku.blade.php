<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Bill of Material</title>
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
                <h4>Bill of Material</h4>
                <p>
                    <strong>BOM ID: </strong>{{ $item_detail->id_item ?? '-' }}<br>
                    <strong>Date: </strong>{{ now()->format('d-m-Y') }}<br>
                </p>
            </div>
        </div>

        <hr>

        <div class="row mb-4">
            <div class="col-sm-6">
                <h6>Item:</h6>
                <p>
                    <strong>Nama Item:</strong> {{ $item_detail->nama_item ?? '-' }}<br>
                    <strong>Harga:</strong> {{ isset($item_detail->harga) ? number_format($item_detail->harga, 0, ',', '.') : '-' }}<br>
                    <strong>Stok:</strong> {{ $item_detail->stok ?? '-' }}<br>
                </p>
            </div>
        </div>

        <table class="table table-bordered">
            <thead class="table-light">
                <tr>
                    <th class="text-center">No.</th>
                    <th>Nama Bahan Baku</th>
                    <th class="text-center">Qty</th>
                    <th class="text-center">Satuan</th>
                </tr>
            </thead>
            <tbody>
                @foreach($table ?? [] as $index => $data)
                <tr>
                    <td class="text-center">{{ $index + 1 }}</td>
                    <td>{{ $data->bahanBaku->nama_bahan ?? $data->nama_bahan ?? '-' }}</td>
                    <td class="text-center">{{ $data->jumlah_satuan }}</td>
                    <td class="text-center">{{ $data->satuan ?? '-' }}</td>
                </tr>
                @endforeach
            </tbody>
        </table>

        <div class="d-flex mt-auto" style="margin-top: auto !important;">
            <p class="opacity-0"></p>
            <div class="d-flex ms-auto flex-column mt-auto align-items-center">
                <p>Penyusun</p>
                <br><br>
                <p class="fw-bold">{{ $item_detail->penyusun ?? session('nama_pegawai') ?? '-' }}</p>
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

