<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Invoice</title>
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
                <h4>Invoice</h4>
                <p>
                    <strong>Invoice #: </strong><?php echo e($invoice->id_invoice); ?><br>
                    <strong>Date: </strong><?php echo e(\Carbon\Carbon::parse($invoice->tanggal_invoice)->format('d-m-Y')); ?><br>
                </p>
            </div>
        </div>

        <hr>

        <div class="row mb-4">
            <div class="col-sm-6">
                <h6>Billed To:</h6>
                <p>
                    <?php echo e($invoice->pelanggan->nama_pelanggan ?? '-'); ?> <br>
                    <?php echo e($invoice->pelanggan->alamat_pelanggan ?? '-'); ?> <br>
                    <?php echo e($invoice->pelanggan->no_hp ?? '-'); ?>

                </p>
            </div>
        </div>

        <table class="table table-bordered">
            <thead class="table-light">
                <tr>
                    <th class="text-center">No.</th>
                    <th>Nama Item</th>
                    <th class="text-center">Harga</th>
                    <th class="text-center">Qty</th>
                    <th class="text-center">Diskon</th>
                    <th class="text-end">Amount</th>
                </tr>
            </thead>
            <tbody>
                <?php $__currentLoopData = $table ?? []; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $index => $data): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <tr>
                    <td class="text-center"><?php echo e($index + 1); ?></td>
                    <td><?php echo e($data->item->nama_item ?? $data->nama_item ?? '-'); ?></td>
                    <td class="text-center">Rp. <?php echo e(number_format((int) ($data->harga_satuan ?? $data->harga ?? 0), 0, ',', '.')); ?></td>
                    <td class="text-center"><?php echo e($data->qty); ?></td>
                    <td class="text-center"><?php echo e((int)($data->item->diskon ?? 0)); ?>%</td>
                    <td class="text-end">Rp. <?php echo e(number_format((int) $data->subtotal, 0, ',', '.')); ?></td>
                </tr>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                <tr>
                    <td colspan="4" class="text-end"><strong>Subtotal</strong></td>
                    <td class="text-end">Rp. <?php echo e(number_format((int) $invoice->total, 0, ',', '.')); ?></td>
                </tr>
                <tr>
                    <td colspan="4" class="text-end"><strong>Total</strong></td>
                    <td class="text-end"><strong>Rp. <?php echo e(number_format((int) $invoice->total, 0, ',', '.')); ?></strong></td>
                </tr>
            </tbody>
        </table>
            
        <p class="mt-4">
            <strong>Terbilang:</strong><br>
            <?php echo e($invoice->terbilang ?? '-'); ?>

        </p>

        <div class="d-flex">
            <p class="opacity-0"></p>
            <div class="d-flex ms-auto flex-column align-items-center">
                <p>Pegawai</p>
                <br><br>
                <p class="fw-bold"><?php echo e($invoice->pegawai->nama_pegawai ?? '-'); ?></p>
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
        window.location.href = "<?php echo e(url()->previous()); ?>";
    };
</script>

<?php /**PATH C:\laragon\www\edithhouse\resources\views/print/invoice.blade.php ENDPATH**/ ?>