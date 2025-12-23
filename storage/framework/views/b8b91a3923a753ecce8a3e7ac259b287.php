<?php $__env->startSection('title', ucfirst(str_replace('_', ' ', $url))); ?>

<?php $__env->startSection('content'); ?>
<div class="content-header">
    <div class="container-fluid">
        <div class="row mb-2">
            <div class="col-sm-6">
                <h1 class="m-0">
                    <i class="fas fa-list-alt mr-2" style="color: #667eea;"></i>
                    <?php echo e(ucfirst(str_replace('_', ' ', $url))); ?>

                </h1>
            </div>
            <div class="col-sm-6">
                <ol class="breadcrumb float-sm-right" style="background: transparent; padding: 0;">
                    <li class="breadcrumb-item">
                        <a href="<?php echo e(route('dashboard')); ?>" style="color: #667eea; text-decoration: none;">
                            <i class="fas fa-home"></i> Dashboard
                        </a>
                    </li>
                    <?php if($url == 'detail_invoice'): ?>
                        <li class="breadcrumb-item">
                            <a href="<?php echo e(route('dashboard.table', 'invoice')); ?>" style="color: #667eea; text-decoration: none;">Invoice</a>
                        </li>
                    <?php elseif($url == 'detail_pasok'): ?>
                        <li class="breadcrumb-item">
                            <a href="<?php echo e(route('dashboard.table', 'pasok')); ?>" style="color: #667eea; text-decoration: none;">Pasok</a>
                        </li>
                    <?php elseif($url == 'detail_bahan_baku'): ?>
                        <li class="breadcrumb-item">
                            <a href="<?php echo e(route('dashboard.table', 'item')); ?>" style="color: #667eea; text-decoration: none;">Item</a>
                        </li>
                    <?php endif; ?>
                    <li class="breadcrumb-item active" style="color: #764ba2; font-weight: 600;">
                        <?php echo e(ucfirst(str_replace('_', ' ', $url))); ?>

                    </li>
                </ol>
            </div>
        </div>
    </div>
</div>

<section class="content">
    <div class="container-fluid">
        <?php if($url == 'detail_invoice' && isset($invoice)): ?>
            <div class="card mb-3">
                <div class="card-header">
                    <h3 class="card-title">
                        <i class="fas fa-file-invoice mr-2"></i>
                        Invoice Information
                    </h3>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-6">
                            <p><strong>Invoice ID:</strong> <?php echo e($invoice->id_invoice); ?></p>
                            <p><strong>Tanggal:</strong> <?php echo e(\Carbon\Carbon::parse($invoice->tanggal_invoice)->format('d-m-Y')); ?></p>
                            <p><strong>Pelanggan:</strong> <?php echo e($invoice->pelanggan->nama_pelanggan ?? '-'); ?></p>
                        </div>
                        <div class="col-md-6">
                            <p><strong>Pegawai:</strong> <?php echo e($invoice->pegawai->nama_pegawai ?? '-'); ?></p>
                            <p><strong>Total:</strong> Rp <?php echo e(number_format($invoice->total, 0, ',', '.')); ?></p>
                            <p><strong>Terbilang:</strong> <?php echo e($invoice->terbilang ?? '-'); ?></p>
                        </div>
                    </div>
                    <div class="mt-3">
                        <a href="<?php echo e(route('dashboard.table', 'invoice')); ?>" class="btn btn-secondary">Back to Invoice</a>
                        <a href="<?php echo e(route('print.invoice', $invoice->id_invoice)); ?>" class="btn btn-primary" target="_blank">Print Invoice</a>
                    </div>
                </div>
            </div>
        <?php elseif($url == 'detail_pasok' && isset($pasok)): ?>
            <div class="card mb-3">
                <div class="card-header">
                    <h3 class="card-title">
                        <i class="fas fa-warehouse mr-2"></i>
                        Pasok Information
                    </h3>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-6">
                            <p><strong>Pasok ID:</strong> <?php echo e($pasok->id_pasok); ?></p>
                            <p><strong>Tanggal:</strong> <?php echo e(\Carbon\Carbon::parse($pasok->tanggal_pasok)->format('d-m-Y')); ?></p>
                            <p><strong>Pemasok:</strong> <?php echo e($pasok->pemasok->nama_pemasok ?? '-'); ?></p>
                        </div>
                        <div class="col-md-6">
                            <p><strong>Pegawai:</strong> <?php echo e($pasok->pegawai->nama_pegawai ?? '-'); ?></p>
                            <p><strong>Total Harga:</strong> Rp <?php echo e(number_format($pasok->total_harga, 0, ',', '.')); ?></p>
                        </div>
                    </div>
                    <div class="mt-3">
                        <a href="<?php echo e(route('dashboard.table', 'pasok')); ?>" class="btn btn-secondary">Back to Pasok</a>
                        <a href="<?php echo e(route('print.pasok', $pasok->id_pasok)); ?>" class="btn btn-primary" target="_blank">Print Pasok</a>
                    </div>
                </div>
            </div>
        <?php elseif($url == 'detail_bahan_baku' && isset($item_detail)): ?>
            <div class="card mb-3">
                <div class="card-header">
                    <h3 class="card-title">
                        <i class="fas fa-box mr-2"></i>
                        Item Information
                    </h3>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-6">
                            <p><strong>Item ID:</strong> <?php echo e($item_detail->id_item); ?></p>
                            <p><strong>Nama Item:</strong> <?php echo e($item_detail->nama_item); ?></p>
                            <p><strong>Harga:</strong> Rp <?php echo e(number_format($item_detail->harga, 0, ',', '.')); ?></p>
                        </div>
                        <div class="col-md-6">
                            <p><strong>Stok:</strong> <?php echo e($item_detail->stok); ?></p>
                            <p><strong>Diskon:</strong> <?php echo e($item_detail->diskon); ?>%</p>
                        </div>
                    </div>
                    <div class="mt-3">
                        <a href="<?php echo e(route('dashboard.table', 'item')); ?>" class="btn btn-secondary">Back to Item</a>
                        <a href="<?php echo e(route('print.bahan-baku', $item_detail->id_item)); ?>" class="btn btn-primary" target="_blank">Print BOM</a>
                    </div>
                </div>
            </div>
        <?php endif; ?>

        <div class="row">
            <div class="col-12">
                <div class="card">
                    <div class="card-header">
                        <h3 class="card-title">
                            <i class="fas fa-database mr-2"></i>
                            Data <?php echo e(ucfirst(str_replace('_', ' ', $url))); ?>

                        </h3>
                        <div class="card-tools">
                            <?php
                                $role = session('role', 'user');
                                $canAdd = in_array($role, ['admin', 'superadmin', 'owner']);
                            ?>
                            <?php if($canAdd): ?>
                                <button type="button" class="btn btn-primary btn-sm" data-toggle="modal" data-target="#modal-add" style="box-shadow: 0 4px 15px rgba(102, 126, 234, 0.3);">
                                    <i class="fas fa-plus mr-1"></i> Tambah Data
                                </button>
                            <?php endif; ?>
                        </div>
                    </div>
                    <div class="card-body">
                        <table id="dataTable" class="table table-bordered table-striped">
                            <thead>
                                <tr>
                                    <?php if($url == 'detail_invoice'): ?>
                                        <th>No</th>
                                        <th>Nama Item</th>
                                        <th>Qty</th>
                                        <th>Harga Satuan</th>
                                        <th>Subtotal</th>
                                        <th>Action</th>
                                    <?php elseif($url == 'detail_pasok'): ?>
                                        <th>No</th>
                                        <th>Nama Bahan</th>
                                        <th>Qty</th>
                                        <th>Harga Satuan</th>
                                        <th>Subtotal</th>
                                        <th>Action</th>
                                    <?php elseif($url == 'detail_bahan_baku'): ?>
                                        <th>No</th>
                                        <th>Nama Bahan</th>
                                        <th>Jumlah Satuan</th>
                                        <th>Satuan</th>
                                        <th>Action</th>
                                    <?php endif; ?>
                                </tr>
                            </thead>
                            <tbody>
                                <?php $__currentLoopData = $table ?? []; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $index => $row): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <tr>
                                    <?php if($url == 'detail_invoice'): ?>
                                        <td><?php echo e($index + 1); ?></td>
                                        <td><?php echo e($row->item->nama_item ?? $row->nama_item ?? '-'); ?></td>
                                        <td><?php echo e($row->qty); ?></td>
                                        <td>Rp <?php echo e(number_format($row->harga_satuan ?? 0, 0, ',', '.')); ?></td>
                                        <td>Rp <?php echo e(number_format($row->subtotal, 0, ',', '.')); ?></td>
                                        <td>
                                            <?php
                                                $role = session('role', 'user');
                                                $canEdit = in_array($role, ['admin', 'superadmin', 'owner']);
                                            ?>
                                            <?php if($canEdit): ?>
                                                <button type="button" class="btn btn-warning btn-sm" onclick="editDetail(<?php echo e(json_encode($row)); ?>)">
                                                    <i class="fas fa-edit"></i>
                                                </button>
                                                <form action="<?php echo e(route('admin.deleteDetail', ['detail_invoice', $row->id_invoice, $row->id_item])); ?>" method="POST" style="display:inline;" class="delete-form">
                                                    <?php echo csrf_field(); ?>
                                                    <?php echo method_field('DELETE'); ?>
                                                    <button type="submit" class="btn btn-danger btn-sm">
                                                        <i class="fas fa-trash"></i>
                                                    </button>
                                                </form>
                                            <?php endif; ?>
                                        </td>
                                    <?php elseif($url == 'detail_pasok'): ?>
                                        <td><?php echo e($index + 1); ?></td>
                                        <td><?php echo e($row->bahanBaku->nama_bahan ?? $row->nama_bahan ?? '-'); ?></td>
                                        <td><?php echo e($row->qty); ?></td>
                                        <td>Rp <?php echo e(number_format($row->harga_satuan, 0, ',', '.')); ?></td>
                                        <td>Rp <?php echo e(number_format($row->subtotal, 0, ',', '.')); ?></td>
                                        <td>
                                            <?php
                                                $role = session('role', 'user');
                                                $canEdit = in_array($role, ['admin', 'superadmin', 'owner']);
                                            ?>
                                            <?php if($canEdit): ?>
                                                <button type="button" class="btn btn-warning btn-sm" onclick="editDetail(<?php echo e(json_encode($row)); ?>)">
                                                    <i class="fas fa-edit"></i>
                                                </button>
                                                <form action="<?php echo e(route('admin.deleteDetail', ['detail_pasok', $row->id_pasok, $row->id_bahan_baku])); ?>" method="POST" style="display:inline;" class="delete-form">
                                                    <?php echo csrf_field(); ?>
                                                    <?php echo method_field('DELETE'); ?>
                                                    <button type="submit" class="btn btn-danger btn-sm">
                                                        <i class="fas fa-trash"></i>
                                                    </button>
                                                </form>
                                            <?php endif; ?>
                                        </td>
                                    <?php elseif($url == 'detail_bahan_baku'): ?>
                                        <td><?php echo e($index + 1); ?></td>
                                        <td><?php echo e($row->bahanBaku->nama_bahan ?? $row->nama_bahan ?? '-'); ?></td>
                                        <td><?php echo e($row->jumlah_satuan); ?></td>
                                        <td><?php echo e($row->satuan ?? '-'); ?></td>
                                        <td>
                                            <?php
                                                $role = session('role', 'user');
                                                $canEdit = in_array($role, ['admin', 'superadmin', 'owner']);
                                            ?>
                                            <?php if($canEdit): ?>
                                                <button type="button" class="btn btn-warning btn-sm" onclick="editDetail(<?php echo e(json_encode($row)); ?>)">
                                                    <i class="fas fa-edit"></i>
                                                </button>
                                                <form action="<?php echo e(route('admin.deleteDetail', ['detail_bahan_baku', $row->id_bahan_baku ?? $row->bahanBaku->id_bahan_baku, $row->id_item])); ?>" method="POST" style="display:inline;" class="delete-form">
                                                    <?php echo csrf_field(); ?>
                                                    <?php echo method_field('DELETE'); ?>
                                                    <button type="submit" class="btn btn-danger btn-sm">
                                                        <i class="fas fa-trash"></i>
                                                    </button>
                                                </form>
                                            <?php endif; ?>
                                        </td>
                                    <?php endif; ?>
                                </tr>
                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Add Modal -->
<div class="modal fade" id="modal-add">
    <div class="modal-dialog">
        <div class="modal-content">
            <form action="<?php echo e(route('admin.insert', $url)); ?>" method="POST">
                <?php echo csrf_field(); ?>
                <div class="modal-header">
                    <h4 class="modal-title">Tambah <?php echo e(ucfirst(str_replace('_', ' ', $url))); ?></h4>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body">
                    <?php if($url == 'detail_invoice'): ?>
                        <input type="hidden" name="id_invoice" value="<?php echo e($invoice->id_invoice ?? session('id_invoice')); ?>">
                        <div class="form-group">
                            <label>Item</label>
                            <select name="id_item" class="form-control" required>
                                <?php $__currentLoopData = $item ?? []; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $i): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                    <option value="<?php echo e($i->id_item); ?>"><?php echo e($i->nama_item); ?> (Stok: <?php echo e($i->stok); ?>)</option>
                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                            </select>
                        </div>
                        <div class="form-group">
                            <label>Qty</label>
                            <input type="number" name="qty" class="form-control" required min="1">
                        </div>
                    <?php elseif($url == 'detail_pasok'): ?>
                        <input type="hidden" name="id_pasok" value="<?php echo e($pasok->id_pasok ?? session('id_pasok')); ?>">
                        <div class="form-group">
                            <label>Bahan Baku</label>
                            <select name="id_bahan_baku" class="form-control" required>
                                <?php $__currentLoopData = $bahan_baku ?? []; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $b): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                    <option value="<?php echo e($b->id_bahan_baku); ?>"><?php echo e($b->nama_bahan); ?> (Stok: <?php echo e($b->stok); ?>)</option>
                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                            </select>
                        </div>
                        <div class="form-group">
                            <label>Qty</label>
                            <input type="number" name="qty" class="form-control" required min="1">
                        </div>
                        <div class="form-group">
                            <label>Harga Satuan</label>
                            <input type="number" name="harga_satuan" class="form-control" required>
                        </div>
                    <?php elseif($url == 'detail_bahan_baku'): ?>
                        <input type="hidden" name="id_item" value="<?php echo e($item_detail->id_item ?? session('id_item')); ?>">
                        <div class="form-group">
                            <label>Bahan Baku</label>
                            <select name="id_bahan_baku" class="form-control" required>
                                <?php $__currentLoopData = $bahan_baku ?? []; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $b): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                    <option value="<?php echo e($b->id_bahan_baku); ?>"><?php echo e($b->nama_bahan); ?></option>
                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                            </select>
                        </div>
                        <div class="form-group">
                            <label>Jumlah Satuan</label>
                            <input type="number" name="jumlah_satuan" class="form-control" required step="0.01">
                        </div>
                        <div class="form-group">
                            <label>Satuan</label>
                            <input type="text" name="satuan" class="form-control" required placeholder="kg, gram, pcs, etc">
                        </div>
                    <?php endif; ?>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-default" data-dismiss="modal">Close</button>
                    <button type="submit" class="btn btn-primary">Simpan</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Edit Modal -->
<div class="modal fade" id="modal-edit">
    <div class="modal-dialog">
        <div class="modal-content">
            <form id="editForm" method="POST">
                <!-- Content will be populated by JavaScript -->
            </form>
        </div>
    </div>
</div>

<?php $__env->startPush('styles'); ?>
<link rel="stylesheet" href="https://cdn.datatables.net/1.13.7/css/dataTables.bootstrap4.min.css">
<?php $__env->stopPush(); ?>

<?php $__env->startPush('scripts'); ?>
<script src="https://cdn.datatables.net/1.13.7/js/jquery.dataTables.min.js"></script>
<script src="https://cdn.datatables.net/1.13.7/js/dataTables.bootstrap4.min.js"></script>
<script>
    $(function () {
        $('#dataTable').DataTable({
            "paging": true,
            "lengthChange": true,
            "searching": true,
            "ordering": true,
            "info": true,
            "autoWidth": false,
            "responsive": true,
        });
    });
    
    function editDetail(item) {
        const url = '<?php echo e($url); ?>';
        const form = document.getElementById('editForm');
        const csrfToken = '<?php echo e(csrf_token()); ?>';
        
        let formContent = '';
        
        if (url === 'detail_invoice') {
            form.method = 'POST';
            form.action = '<?php echo e(route("admin.updateDetail.post", "detail_invoice")); ?>';
            formContent = `
                <input type="hidden" name="_token" value="${csrfToken}">
                <input type="hidden" name="_method" value="PUT">
                <div class="modal-header">
                    <h4 class="modal-title">Edit Detail Invoice</h4>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body">
                    <input type="hidden" name="id_invoice" value="${item.id_invoice}">
                    <input type="hidden" name="id_item" value="${item.id_item}">
                    <div class="form-group">
                        <label>Qty</label>
                        <input type="number" name="qty" class="form-control" value="${item.qty}" required min="1">
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-default" data-dismiss="modal">Close</button>
                    <button type="submit" class="btn btn-primary">Simpan Perubahan</button>
                </div>
            `;
        } else if (url === 'detail_pasok') {
            form.method = 'POST';
            form.action = '<?php echo e(route("admin.updateDetail.post", "detail_pasok")); ?>';
            formContent = `
                <input type="hidden" name="_token" value="${csrfToken}">
                <input type="hidden" name="_method" value="PUT">
                <div class="modal-header">
                    <h4 class="modal-title">Edit Detail Pasok</h4>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body">
                    <input type="hidden" name="id_pasok" value="${item.id_pasok}">
                    <input type="hidden" name="id_bahan_baku" value="${item.id_bahan_baku}">
                    <div class="form-group">
                        <label>Qty</label>
                        <input type="number" name="qty" class="form-control" value="${item.qty}" required min="1">
                    </div>
                    <div class="form-group">
                        <label>Harga Satuan</label>
                        <input type="number" name="harga_satuan" class="form-control" value="${item.harga_satuan}" required>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-default" data-dismiss="modal">Close</button>
                    <button type="submit" class="btn btn-primary">Simpan Perubahan</button>
                </div>
            `;
        } else if (url === 'detail_bahan_baku') {
            form.method = 'POST';
            form.action = '<?php echo e(route("admin.updateDetail.post", "detail_bahan_baku")); ?>';
            const bahanBakuId = item.id_bahan_baku || (item.bahanBaku ? item.bahanBaku.id_bahan_baku : '');
            formContent = `
                <input type="hidden" name="_token" value="${csrfToken}">
                <input type="hidden" name="_method" value="PUT">
                <div class="modal-header">
                    <h4 class="modal-title">Edit Detail Bahan Baku</h4>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body">
                    <input type="hidden" name="id_bahan_baku" value="${bahanBakuId}">
                    <input type="hidden" name="id_item" value="${item.id_item}">
                    <div class="form-group">
                        <label>Jumlah Satuan</label>
                        <input type="number" name="jumlah_satuan" class="form-control" value="${item.jumlah_satuan}" required step="0.01">
                    </div>
                    <div class="form-group">
                        <label>Satuan</label>
                        <input type="text" name="satuan" class="form-control" value="${item.satuan || ''}" required placeholder="kg, gram, pcs, etc">
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-default" data-dismiss="modal">Close</button>
                    <button type="submit" class="btn btn-primary">Simpan Perubahan</button>
                </div>
            `;
        }
        
        form.innerHTML = formContent;
        $('#modal-edit').modal('show');
    }
</script>
<?php $__env->stopPush(); ?>
<?php $__env->stopSection(); ?>


<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\laragon\www\edithhouse\resources\views/dashboard/detail_table.blade.php ENDPATH**/ ?>