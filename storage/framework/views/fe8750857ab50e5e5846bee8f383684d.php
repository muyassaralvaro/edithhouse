

<?php $__env->startSection('title', ucfirst(str_replace('_', ' ', $url))); ?>

<?php $__env->startSection('content'); ?>
<div class="content-header">
    <div class="container-fluid">
        <div class="row mb-2">
            <div class="col-sm-6">
                <h1 class="m-0">
                    <i class="fas fa-table mr-2" style="color: #667eea;"></i>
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
                                $canAdd = false;
                                if ($role === 'superadmin' || $role === 'owner') {
                                    $canAdd = true;
                                } elseif ($role === 'admin') {
                                    $canAdd = in_array($url, ['pelanggan', 'invoice', 'pasok', 'item', 'bahan_baku', 'detail_invoice', 'detail_pasok', 'detail_bahan_baku']);
                                } elseif ($role === 'user') {
                                    $canAdd = in_array($url, ['invoice']);
                                }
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
                                    <?php if($url == 'pelanggan'): ?>
                                        <th>ID</th>
                                        <th>Nama</th>
                                        <th>Jenis Kelamin</th>
                                        <th>Alamat</th>
                                        <th>No HP</th>
                                        <th>Action</th>
                                    <?php elseif($url == 'pegawai'): ?>
                                        <th>ID</th>
                                        <th>Nama</th>
                                        <th>Username</th>
                                        <th>Email</th>
                                        <th>Role</th>
                                        <th>Action</th>
                                    <?php elseif($url == 'pemasok'): ?>
                                        <th>ID</th>
                                        <th>Nama</th>
                                        <th>HP</th>
                                        <th>Alamat</th>
                                        <th>Action</th>
                                    <?php elseif($url == 'item'): ?>
                                        <th>ID</th>
                                        <th>Nama Item</th>
                                        <th>Harga</th>
                                        <th>Diskon</th>
                                        <th>Stok</th>
                                        <th>Action</th>
                                    <?php elseif($url == 'bahan_baku'): ?>
                                        <th>ID</th>
                                        <th>Nama Bahan</th>
                                        <th>Stok</th>
                                        <th>Safety Stock</th>
                                        <th>Action</th>
                                    <?php elseif($url == 'invoice'): ?>
                                        <th>ID</th>
                                        <th>Tanggal</th>
                                        <th>Pelanggan</th>
                                        <th>Pegawai</th>
                                        <th>Total</th>
                                        <th>Action</th>
                                    <?php elseif($url == 'pasok'): ?>
                                        <th>ID</th>
                                        <th>Tanggal</th>
                                        <th>Pemasok</th>
                                        <th>Pegawai</th>
                                        <th>Total Harga</th>
                                        <th>Action</th>
                                    <?php endif; ?>
                                </tr>
                            </thead>
                            <tbody>
                                <?php $__currentLoopData = $table ?? []; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $row): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <tr>
                                    <?php if($url == 'pelanggan'): ?>
                                        <td><?php echo e($row->id_pelanggan); ?></td>
                                        <td><?php echo e($row->nama_pelanggan); ?></td>
                                        <td><?php echo e($row->jenis_kelamin); ?></td>
                                        <td><?php echo e($row->alamat_pelanggan); ?></td>
                                        <td><?php echo e($row->no_hp); ?></td>
                                    <?php elseif($url == 'pegawai'): ?>
                                        <td><?php echo e($row->id_pegawai); ?></td>
                                        <td><?php echo e($row->nama_pegawai); ?></td>
                                        <td><?php echo e($row->username); ?></td>
                                        <td><?php echo e($row->email); ?></td>
                                        <td><?php echo e($row->role); ?></td>
                                    <?php elseif($url == 'pemasok'): ?>
                                        <td><?php echo e($row->id_pemasok); ?></td>
                                        <td><?php echo e($row->nama_pemasok); ?></td>
                                        <td><?php echo e($row->hp_pemasok); ?></td>
                                        <td><?php echo e($row->alamat); ?></td>
                                    <?php elseif($url == 'item'): ?>
                                        <td><?php echo e($row->id_item); ?></td>
                                        <td><?php echo e($row->nama_item); ?></td>
                                        <td>Rp <?php echo e(number_format($row->harga, 0, ',', '.')); ?></td>
                                        <td><?php echo e($row->diskon); ?>%</td>
                                        <td><?php echo e($row->stok); ?></td>
                                    <?php elseif($url == 'bahan_baku'): ?>
                                        <td><?php echo e($row->id_bahan_baku); ?></td>
                                        <td><?php echo e($row->nama_bahan); ?></td>
                                        <td><?php echo e($row->stok); ?></td>
                                        <td><?php echo e($row->safety_stock); ?></td>
                                    <?php elseif($url == 'invoice'): ?>
                                        <td><?php echo e($row->id_invoice); ?></td>
                                        <td><?php echo e($row->tanggal_invoice); ?></td>
                                        <td><?php echo e($row->pelanggan->nama_pelanggan ?? '-'); ?></td>
                                        <td><?php echo e($row->pegawai->nama_pegawai ?? '-'); ?></td>
                                        <td>Rp <?php echo e(number_format($row->total, 0, ',', '.')); ?></td>
                                    <?php elseif($url == 'pasok'): ?>
                                        <td><?php echo e($row->id_pasok); ?></td>
                                        <td><?php echo e($row->tanggal_pasok); ?></td>
                                        <td><?php echo e($row->pemasok->nama_pemasok ?? '-'); ?></td>
                                        <td><?php echo e($row->pegawai->nama_pegawai ?? '-'); ?></td>
                                        <td>Rp <?php echo e(number_format($row->total_harga, 0, ',', '.')); ?></td>
                                    <?php endif; ?>
                                    <td>
                                        <div class="btn-group" role="group">
                                            <?php if($url == 'invoice'): ?>
                                                <a href="<?php echo e(route('dashboard.table', 'detail_invoice')); ?>?id_invoice=<?php echo e($row->id_invoice); ?>" class="btn btn-info btn-sm" title="View Details">
                                                    <i class="fas fa-eye"></i>
                                                </a>
                                            <?php elseif($url == 'pasok'): ?>
                                                <a href="<?php echo e(route('dashboard.table', 'detail_pasok')); ?>?id_pasok=<?php echo e($row->id_pasok); ?>" class="btn btn-info btn-sm" title="View Details">
                                                    <i class="fas fa-eye"></i>
                                                </a>
                                            <?php elseif($url == 'item'): ?>
                                                <a href="<?php echo e(route('dashboard.table', 'detail_bahan_baku')); ?>?id_item=<?php echo e($row->id_item); ?>" class="btn btn-info btn-sm" title="View Details">
                                                    <i class="fas fa-eye"></i>
                                                </a>
                                            <?php endif; ?>
                                            <?php
                                                $role = session('role', 'user');
                                                $canEdit = false;
                                                if ($role === 'superadmin' || $role === 'owner') {
                                                    $canEdit = true;
                                                } elseif ($role === 'admin') {
                                                    $canEdit = in_array($url, ['pelanggan', 'invoice', 'pasok', 'item', 'bahan_baku']);
                                                } elseif ($role === 'user') {
                                                    $canEdit = false; // Users cannot edit
                                                }
                                            ?>
                                            <?php if($canEdit): ?>
                                                <button type="button" class="btn btn-warning btn-sm" onclick="editItem(<?php echo e(json_encode($row)); ?>)" title="Edit">
                                                    <i class="fas fa-edit"></i>
                                                </button>
                                            <?php endif; ?>
                                            <?php
                                                $role = session('role', 'user');
                                                $canDelete = false;
                                                if ($role === 'superadmin' || $role === 'owner') {
                                                    $canDelete = true;
                                                } elseif ($role === 'admin') {
                                                    $canDelete = in_array($url, ['pelanggan', 'invoice', 'pasok', 'item', 'bahan_baku']);
                                                } elseif ($role === 'user') {
                                                    $canDelete = false; // Users cannot delete
                                                }
                                            ?>
                                            <?php if($canDelete): ?>
                                                <?php if($url == 'pelanggan'): ?>
                                                    <form action="<?php echo e(route('admin.delete', [$url, $row->id_pelanggan])); ?>" method="POST" style="display:inline;" class="delete-form">
                                                <?php elseif($url == 'pegawai'): ?>
                                                    <form action="<?php echo e(route('admin.delete', [$url, $row->id_pegawai])); ?>" method="POST" style="display:inline;" class="delete-form">
                                                <?php elseif($url == 'pemasok'): ?>
                                                    <form action="<?php echo e(route('admin.delete', [$url, $row->id_pemasok])); ?>" method="POST" style="display:inline;" class="delete-form">
                                                <?php elseif($url == 'item'): ?>
                                                    <form action="<?php echo e(route('admin.delete', [$url, $row->id_item])); ?>" method="POST" style="display:inline;" class="delete-form">
                                                <?php elseif($url == 'bahan_baku'): ?>
                                                    <form action="<?php echo e(route('admin.delete', [$url, $row->id_bahan_baku])); ?>" method="POST" style="display:inline;" class="delete-form">
                                                <?php elseif($url == 'invoice'): ?>
                                                    <form action="<?php echo e(route('admin.delete', [$url, $row->id_invoice])); ?>" method="POST" style="display:inline;" class="delete-form">
                                                <?php elseif($url == 'pasok'): ?>
                                                    <form action="<?php echo e(route('admin.delete', [$url, $row->id_pasok])); ?>" method="POST" style="display:inline;" class="delete-form">
                                                <?php else: ?>
                                                    <form action="<?php echo e(route('admin.delete', [$url, $row->id])); ?>" method="POST" style="display:inline;" class="delete-form">
                                                <?php endif; ?>
                                                        <?php echo csrf_field(); ?>
                                                        <?php echo method_field('DELETE'); ?>
                                                        <button type="submit" class="btn btn-danger btn-sm" title="Delete">
                                                            <i class="fas fa-trash"></i>
                                                        </button>
                                                    </form>
                                            <?php endif; ?>
                                        </div>
                                    </td>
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
                    <?php if($url == 'pelanggan'): ?>
                        <div class="form-group">
                            <label>Nama Pelanggan</label>
                            <input type="text" name="nama_pelanggan" class="form-control" required>
                        </div>
                        <div class="form-group">
                            <label>Jenis Kelamin</label>
                            <select name="jenis_kelamin" class="form-control" required>
                                <option value="L">Laki-laki</option>
                                <option value="P">Perempuan</option>
                            </select>
                        </div>
                        <div class="form-group">
                            <label>Alamat</label>
                            <textarea name="alamat_pelanggan" class="form-control" required></textarea>
                        </div>
                        <div class="form-group">
                            <label>No HP</label>
                            <input type="text" name="no_hp" class="form-control" required>
                        </div>
                    <?php elseif($url == 'pegawai'): ?>
                        <div class="form-group">
                            <label>Nama Pegawai</label>
                            <input type="text" name="nama_pegawai" class="form-control" required>
                        </div>
                        <div class="form-group">
                            <label>Username</label>
                            <input type="text" name="username" class="form-control" required>
                        </div>
                        <div class="form-group">
                            <label>Email</label>
                            <input type="email" name="email" class="form-control" required>
                        </div>
                        <div class="form-group">
                            <label>Password</label>
                            <input type="password" name="password" class="form-control" required>
                        </div>
                        <div class="form-group">
                            <label>Role</label>
                            <select name="role" class="form-control" required>
                                <option value="user">User</option>
                                <option value="admin">Admin</option>
                                <option value="superadmin">Super Admin</option>
                                <option value="owner">Owner</option>
                            </select>
                        </div>
                    <?php elseif($url == 'pemasok'): ?>
                        <div class="form-group">
                            <label>ID Pemasok</label>
                            <input type="text" name="id_pemasok" class="form-control" required>
                        </div>
                        <div class="form-group">
                            <label>Nama Pemasok</label>
                            <input type="text" name="nama_pemasok" class="form-control" required>
                        </div>
                        <div class="form-group">
                            <label>HP Pemasok</label>
                            <input type="text" name="hp_pemasok" class="form-control" required>
                        </div>
                        <div class="form-group">
                            <label>Alamat</label>
                            <textarea name="alamat" class="form-control" required></textarea>
                        </div>
                    <?php elseif($url == 'item'): ?>
                        <div class="form-group">
                            <label>Nama Item</label>
                            <input type="text" name="nama_item" class="form-control" required>
                        </div>
                        <div class="form-group">
                            <label>Harga</label>
                            <input type="number" name="harga" class="form-control" required>
                        </div>
                        <div class="form-group">
                            <label>Diskon (%)</label>
                            <input type="number" name="diskon" class="form-control" value="0">
                        </div>
                        <div class="form-group">
                            <label>Stok</label>
                            <input type="number" name="stok" class="form-control" required>
                        </div>
                    <?php elseif($url == 'bahan_baku'): ?>
                        <div class="form-group">
                            <label>ID Bahan Baku</label>
                            <input type="text" name="id_bahan_baku" class="form-control" required>
                        </div>
                        <div class="form-group">
                            <label>Nama Bahan</label>
                            <input type="text" name="nama_bahan" class="form-control" required>
                        </div>
                        <div class="form-group">
                            <label>Stok</label>
                            <input type="number" name="stok" class="form-control" required>
                        </div>
                        <div class="form-group">
                            <label>Safety Stock</label>
                            <input type="number" name="safety_stock" class="form-control" required>
                        </div>
                    <?php elseif($url == 'invoice'): ?>
                        <div class="form-group">
                            <label>Tanggal Invoice</label>
                            <input type="date" name="tanggal_invoice" class="form-control" value="<?php echo e(now()->format('Y-m-d')); ?>" required>
                        </div>
                        <div class="form-group">
                            <label>Pelanggan</label>
                            <select name="id_pelanggan" class="form-control" required>
                                <?php $__currentLoopData = $pelanggan ?? []; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $p): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                    <option value="<?php echo e($p->id_pelanggan); ?>"><?php echo e($p->nama_pelanggan); ?></option>
                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                            </select>
                        </div>
                        <div class="form-group">
                            <label>Pegawai</label>
                            <select name="id_pegawai" class="form-control" required>
                                <?php $__currentLoopData = $pegawai ?? []; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $p): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                    <option value="<?php echo e($p->id_pegawai); ?>"><?php echo e($p->nama_pegawai); ?></option>
                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                            </select>
                        </div>
                    <?php elseif($url == 'pasok'): ?>
                        <div class="form-group">
                            <label>Tanggal Pasok</label>
                            <input type="date" name="tanggal_pasok" class="form-control" value="<?php echo e(now()->format('Y-m-d')); ?>" required>
                        </div>
                        <div class="form-group">
                            <label>Pemasok</label>
                            <select name="id_pemasok" class="form-control" required>
                                <?php $__currentLoopData = $pemasok ?? []; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $p): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                    <option value="<?php echo e($p->id_pemasok); ?>"><?php echo e($p->nama_pemasok); ?></option>
                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                            </select>
                        </div>
                        <div class="form-group">
                            <label>Pegawai</label>
                            <select name="id_pegawai" class="form-control" required>
                                <?php $__currentLoopData = $pegawai ?? []; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $p): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                    <option value="<?php echo e($p->id_pegawai); ?>"><?php echo e($p->nama_pegawai); ?></option>
                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                            </select>
                        </div>
                        <div class="form-group">
                            <label>Nomor Nota Pembelian</label>
                            <input type="text" name="nomor_nota_pembelian" class="form-control" required>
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
            <form method="POST" action="">
                <?php echo csrf_field(); ?>
                <input type="hidden" name="_method" value="PUT">
                <div class="modal-header">
                    <h4 class="modal-title">Edit <?php echo e(ucfirst(str_replace('_', ' ', $url))); ?></h4>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body">
                    <?php if($url == 'pelanggan'): ?>
                        <div class="form-group">
                            <label>Nama Pelanggan</label>
                            <input type="text" name="nama_pelanggan" id="edit_nama_pelanggan" class="form-control" required>
                        </div>
                        <div class="form-group">
                            <label>Jenis Kelamin</label>
                            <select name="jenis_kelamin" id="edit_jenis_kelamin" class="form-control" required>
                                <option value="L">Laki-laki</option>
                                <option value="P">Perempuan</option>
                            </select>
                        </div>
                        <div class="form-group">
                            <label>Alamat</label>
                            <textarea name="alamat_pelanggan" id="edit_alamat_pelanggan" class="form-control" required></textarea>
                        </div>
                        <div class="form-group">
                            <label>No HP</label>
                            <input type="text" name="no_hp" id="edit_no_hp" class="form-control" required>
                        </div>
                    <?php elseif($url == 'pegawai'): ?>
                        <div class="form-group">
                            <label>Nama Pegawai</label>
                            <input type="text" name="nama_pegawai" id="edit_nama_pegawai" class="form-control" required>
                        </div>
                        <div class="form-group">
                            <label>Username</label>
                            <input type="text" name="username" id="edit_username" class="form-control" required>
                        </div>
                        <div class="form-group">
                            <label>Email</label>
                            <input type="email" name="email" id="edit_email" class="form-control" required>
                        </div>
                        <div class="form-group">
                            <label>Password (kosongkan jika tidak ingin mengubah)</label>
                            <input type="password" name="password" id="edit_password" class="form-control">
                        </div>
                        <?php
                            $role = session('role', 'user');
                        ?>
                        <?php if(in_array($role, ['superadmin', 'owner'])): ?>
                            <div class="form-group">
                                <label>Role</label>
                                <select name="role" id="edit_role" class="form-control" required>
                                    <option value="user">User</option>
                                    <option value="admin">Admin</option>
                                    <option value="superadmin">Super Admin</option>
                                    <option value="owner">Owner</option>
                                </select>
                            </div>
                        <?php endif; ?>
                    <?php elseif($url == 'pemasok'): ?>
                        <div class="form-group">
                            <label>ID Pemasok</label>
                            <input type="text" name="id_pemasok" id="edit_id_pemasok" class="form-control" required>
                        </div>
                        <div class="form-group">
                            <label>Nama Pemasok</label>
                            <input type="text" name="nama_pemasok" id="edit_nama_pemasok" class="form-control" required>
                        </div>
                        <div class="form-group">
                            <label>HP Pemasok</label>
                            <input type="text" name="hp_pemasok" id="edit_hp_pemasok" class="form-control" required>
                        </div>
                        <div class="form-group">
                            <label>Alamat</label>
                            <textarea name="alamat" id="edit_alamat" class="form-control" required></textarea>
                        </div>
                    <?php elseif($url == 'item'): ?>
                        <div class="form-group">
                            <label>Nama Item</label>
                            <input type="text" name="nama_item" id="edit_nama_item" class="form-control" required>
                        </div>
                        <div class="form-group">
                            <label>Harga</label>
                            <input type="number" name="harga" id="edit_harga" class="form-control" required>
                        </div>
                        <div class="form-group">
                            <label>Diskon (%)</label>
                            <input type="number" name="diskon" id="edit_diskon" class="form-control" value="0">
                        </div>
                        <div class="form-group">
                            <label>Stok</label>
                            <input type="number" name="stok" id="edit_stok" class="form-control" required>
                        </div>
                    <?php elseif($url == 'bahan_baku'): ?>
                        <div class="form-group">
                            <label>ID Bahan Baku</label>
                            <input type="text" name="id_bahan_baku" id="edit_id_bahan_baku" class="form-control" required>
                        </div>
                        <div class="form-group">
                            <label>Nama Bahan</label>
                            <input type="text" name="nama_bahan" id="edit_nama_bahan" class="form-control" required>
                        </div>
                        <div class="form-group">
                            <label>Stok</label>
                            <input type="number" name="stok" id="edit_stok" class="form-control" required>
                        </div>
                        <div class="form-group">
                            <label>Safety Stock</label>
                            <input type="number" name="safety_stock" id="edit_safety_stock" class="form-control" required>
                        </div>
                    <?php elseif($url == 'invoice'): ?>
                        <div class="form-group">
                            <label>Tanggal Invoice</label>
                            <input type="date" name="tanggal_invoice" id="edit_tanggal_invoice" class="form-control" required>
                        </div>
                        <div class="form-group">
                            <label>Pelanggan</label>
                            <select name="id_pelanggan" id="edit_id_pelanggan" class="form-control" required>
                                <?php $__currentLoopData = $pelanggan ?? []; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $p): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                    <option value="<?php echo e($p->id_pelanggan); ?>"><?php echo e($p->nama_pelanggan); ?></option>
                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                            </select>
                        </div>
                        <div class="form-group">
                            <label>Pegawai</label>
                            <select name="id_pegawai" id="edit_id_pegawai" class="form-control" required>
                                <?php $__currentLoopData = $pegawai ?? []; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $p): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                    <option value="<?php echo e($p->id_pegawai); ?>"><?php echo e($p->nama_pegawai); ?></option>
                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                            </select>
                        </div>
                    <?php elseif($url == 'pasok'): ?>
                        <div class="form-group">
                            <label>Tanggal Pasok</label>
                            <input type="date" name="tanggal_pasok" id="edit_tanggal_pasok" class="form-control" required>
                        </div>
                        <div class="form-group">
                            <label>Pemasok</label>
                            <select name="id_pemasok" id="edit_id_pemasok" class="form-control" required>
                                <?php $__currentLoopData = $pemasok ?? []; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $p): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                    <option value="<?php echo e($p->id_pemasok); ?>"><?php echo e($p->nama_pemasok); ?></option>
                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                            </select>
                        </div>
                        <div class="form-group">
                            <label>Pegawai</label>
                            <select name="id_pegawai" id="edit_id_pegawai" class="form-control" required>
                                <?php $__currentLoopData = $pegawai ?? []; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $p): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                    <option value="<?php echo e($p->id_pegawai); ?>"><?php echo e($p->nama_pegawai); ?></option>
                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                            </select>
                        </div>
                        <div class="form-group">
                            <label>Nomor Nota Pembelian</label>
                            <input type="text" name="nomor_nota_pembelian" id="edit_nomor_nota_pembelian" class="form-control" required>
                        </div>
                    <?php endif; ?>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-default" data-dismiss="modal">Close</button>
                    <button type="submit" class="btn btn-primary">Update</button>
                </div>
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
    
    function editItem(item) {
        // Populate edit modal based on table type
        const url = '<?php echo e($url); ?>';
        const itemData = item;
        
        // Set primary key based on table
        let primaryKey = '';
        if (url === 'pelanggan') primaryKey = itemData.id_pelanggan;
        else if (url === 'pegawai') primaryKey = itemData.id_pegawai;
        else if (url === 'pemasok') primaryKey = itemData.id_pemasok;
        else if (url === 'item') primaryKey = itemData.id_item;
        else if (url === 'bahan_baku') primaryKey = itemData.id_bahan_baku;
        else if (url === 'invoice') primaryKey = itemData.id_invoice;
        else if (url === 'pasok') primaryKey = itemData.id_pasok;
        else primaryKey = itemData.id;
        
        // Populate form fields
        if (url === 'pelanggan') {
            $('#edit_nama_pelanggan').val(itemData.nama_pelanggan);
            $('#edit_jenis_kelamin').val(itemData.jenis_kelamin);
            $('#edit_alamat_pelanggan').val(itemData.alamat_pelanggan);
            $('#edit_no_hp').val(itemData.no_hp);
        } else if (url === 'pegawai') {
            $('#edit_nama_pegawai').val(itemData.nama_pegawai);
            $('#edit_username').val(itemData.username);
            $('#edit_email').val(itemData.email);
            $('#edit_role').val(itemData.role || 'user');
        } else if (url === 'pemasok') {
            $('#edit_id_pemasok').val(itemData.id_pemasok);
            $('#edit_nama_pemasok').val(itemData.nama_pemasok);
            $('#edit_hp_pemasok').val(itemData.hp_pemasok);
            $('#edit_alamat').val(itemData.alamat);
        } else if (url === 'item') {
            $('#edit_nama_item').val(itemData.nama_item);
            $('#edit_harga').val(itemData.harga);
            $('#edit_diskon').val(itemData.diskon);
            $('#edit_stok').val(itemData.stok);
        } else if (url === 'bahan_baku') {
            $('#edit_id_bahan_baku').val(itemData.id_bahan_baku);
            $('#edit_nama_bahan').val(itemData.nama_bahan);
            $('#edit_stok').val(itemData.stok);
            $('#edit_safety_stock').val(itemData.safety_stock);
        } else if (url === 'invoice') {
            $('#edit_tanggal_invoice').val(itemData.tanggal_invoice);
            $('#edit_id_pelanggan').val(itemData.id_pelanggan);
            $('#edit_id_pegawai').val(itemData.id_pegawai);
        } else if (url === 'pasok') {
            $('#edit_tanggal_pasok').val(itemData.tanggal_pasok);
            $('#edit_id_pemasok').val(itemData.id_pemasok);
            $('#edit_id_pegawai').val(itemData.id_pegawai);
            $('#edit_nomor_nota_pembelian').val(itemData.nomor_nota_pembelian);
        }
        
        // Set form action
        $('#modal-edit form').attr('action', '/update/' + url + '/' + primaryKey);
        
        // Show modal
        $('#modal-edit').modal('show');
    }
</script>
<?php $__env->stopPush(); ?>
<?php $__env->stopSection(); ?>


<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\laragon\www\edithhouse\resources\views/dashboard/table.blade.php ENDPATH**/ ?>