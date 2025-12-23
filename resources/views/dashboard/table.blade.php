@extends('layouts.app')

@section('title', ucfirst(str_replace('_', ' ', $url)))

@section('content')
<div class="content-header">
    <div class="container-fluid">
        <div class="row mb-2">
            <div class="col-sm-6">
                <h1 class="m-0">
                    <i class="fas fa-table mr-2" style="color: #667eea;"></i>
                    {{ ucfirst(str_replace('_', ' ', $url)) }}
                </h1>
            </div>
            <div class="col-sm-6">
                <ol class="breadcrumb float-sm-right" style="background: transparent; padding: 0;">
                    <li class="breadcrumb-item">
                        <a href="{{ route('dashboard') }}" style="color: #667eea; text-decoration: none;">
                            <i class="fas fa-home"></i> Dashboard
                        </a>
                    </li>
                    <li class="breadcrumb-item active" style="color: #764ba2; font-weight: 600;">
                        {{ ucfirst(str_replace('_', ' ', $url)) }}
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
                            Data {{ ucfirst(str_replace('_', ' ', $url)) }}
                        </h3>
                        <div class="card-tools">
                            @php
                                $role = session('role', 'user');
                                $canAdd = false;
                                if ($role === 'superadmin' || $role === 'owner') {
                                    $canAdd = true;
                                } elseif ($role === 'admin') {
                                    $canAdd = in_array($url, ['pelanggan', 'invoice', 'pasok', 'item', 'bahan_baku', 'detail_invoice', 'detail_pasok', 'detail_bahan_baku']);
                                } elseif ($role === 'user') {
                                    $canAdd = in_array($url, ['invoice']);
                                }
                            @endphp
                            @if($canAdd)
                                <button type="button" class="btn btn-primary btn-sm" data-toggle="modal" data-target="#modal-add" style="box-shadow: 0 4px 15px rgba(102, 126, 234, 0.3);">
                                    <i class="fas fa-plus mr-1"></i> Tambah Data
                                </button>
                            @endif
                        </div>
                    </div>
                    <div class="card-body">
                        <table id="dataTable" class="table table-bordered table-striped">
                            <thead>
                                <tr>
                                    @if($url == 'pelanggan')
                                        <th>ID</th>
                                        <th>Nama</th>
                                        <th>Jenis Kelamin</th>
                                        <th>Alamat</th>
                                        <th>No HP</th>
                                        <th>Action</th>
                                    @elseif($url == 'pegawai')
                                        <th>ID</th>
                                        <th>Nama</th>
                                        <th>Username</th>
                                        <th>Email</th>
                                        <th>Role</th>
                                        <th>Action</th>
                                    @elseif($url == 'pemasok')
                                        <th>ID</th>
                                        <th>Nama</th>
                                        <th>HP</th>
                                        <th>Alamat</th>
                                        <th>Action</th>
                                    @elseif($url == 'item')
                                        <th>ID</th>
                                        <th>Nama Item</th>
                                        <th>Harga</th>
                                        <th>Diskon</th>
                                        <th>Stok</th>
                                        <th>Action</th>
                                    @elseif($url == 'bahan_baku')
                                        <th>ID</th>
                                        <th>Nama Bahan</th>
                                        <th>Stok</th>
                                        <th>Safety Stock</th>
                                        <th>Action</th>
                                    @elseif($url == 'invoice')
                                        <th>ID</th>
                                        <th>Tanggal</th>
                                        <th>Pelanggan</th>
                                        <th>Pegawai</th>
                                        <th>Total</th>
                                        <th>Action</th>
                                    @elseif($url == 'pasok')
                                        <th>ID</th>
                                        <th>Tanggal</th>
                                        <th>Pemasok</th>
                                        <th>Pegawai</th>
                                        <th>Total Harga</th>
                                        <th>Action</th>
                                    @endif
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($table ?? [] as $row)
                                <tr>
                                    @if($url == 'pelanggan')
                                        <td>{{ $row->id_pelanggan }}</td>
                                        <td>{{ $row->nama_pelanggan }}</td>
                                        <td>{{ $row->jenis_kelamin }}</td>
                                        <td>{{ $row->alamat_pelanggan }}</td>
                                        <td>{{ $row->no_hp }}</td>
                                    @elseif($url == 'pegawai')
                                        <td>{{ $row->id_pegawai }}</td>
                                        <td>{{ $row->nama_pegawai }}</td>
                                        <td>{{ $row->username }}</td>
                                        <td>{{ $row->email }}</td>
                                        <td>{{ $row->role }}</td>
                                    @elseif($url == 'pemasok')
                                        <td>{{ $row->id_pemasok }}</td>
                                        <td>{{ $row->nama_pemasok }}</td>
                                        <td>{{ $row->hp_pemasok }}</td>
                                        <td>{{ $row->alamat }}</td>
                                    @elseif($url == 'item')
                                        <td>{{ $row->id_item }}</td>
                                        <td>{{ $row->nama_item }}</td>
                                        <td>Rp {{ number_format($row->harga, 0, ',', '.') }}</td>
                                        <td>{{ $row->diskon }}%</td>
                                        <td>{{ $row->stok }}</td>
                                    @elseif($url == 'bahan_baku')
                                        <td>{{ $row->id_bahan_baku }}</td>
                                        <td>{{ $row->nama_bahan }}</td>
                                        <td>{{ $row->stok }}</td>
                                        <td>{{ $row->safety_stock }}</td>
                                    @elseif($url == 'invoice')
                                        <td>{{ $row->id_invoice }}</td>
                                        <td>{{ $row->tanggal_invoice }}</td>
                                        <td>{{ $row->pelanggan->nama_pelanggan ?? '-' }}</td>
                                        <td>{{ $row->pegawai->nama_pegawai ?? '-' }}</td>
                                        <td>Rp {{ number_format($row->total, 0, ',', '.') }}</td>
                                    @elseif($url == 'pasok')
                                        <td>{{ $row->id_pasok }}</td>
                                        <td>{{ $row->tanggal_pasok }}</td>
                                        <td>{{ $row->pemasok->nama_pemasok ?? '-' }}</td>
                                        <td>{{ $row->pegawai->nama_pegawai ?? '-' }}</td>
                                        <td>Rp {{ number_format($row->total_harga, 0, ',', '.') }}</td>
                                    @endif
                                    <td>
                                        <div class="btn-group" role="group">
                                            @if($url == 'invoice')
                                                <a href="{{ route('dashboard.table', 'detail_invoice') }}?id_invoice={{ $row->id_invoice }}" class="btn btn-info btn-sm" title="View Details">
                                                    <i class="fas fa-eye"></i>
                                                </a>
                                            @elseif($url == 'pasok')
                                                <a href="{{ route('dashboard.table', 'detail_pasok') }}?id_pasok={{ $row->id_pasok }}" class="btn btn-info btn-sm" title="View Details">
                                                    <i class="fas fa-eye"></i>
                                                </a>
                                            @elseif($url == 'item')
                                                <a href="{{ route('dashboard.table', 'detail_bahan_baku') }}?id_item={{ $row->id_item }}" class="btn btn-info btn-sm" title="View Details">
                                                    <i class="fas fa-eye"></i>
                                                </a>
                                            @endif
                                            @php
                                                $role = session('role', 'user');
                                                $canEdit = false;
                                                if ($role === 'superadmin' || $role === 'owner') {
                                                    $canEdit = true;
                                                } elseif ($role === 'admin') {
                                                    $canEdit = in_array($url, ['pelanggan', 'invoice', 'pasok', 'item', 'bahan_baku']);
                                                } elseif ($role === 'user') {
                                                    $canEdit = false; // Users cannot edit
                                                }
                                            @endphp
                                            @if($canEdit)
                                                <button type="button" class="btn btn-warning btn-sm" onclick="editItem({{ json_encode($row) }})" title="Edit">
                                                    <i class="fas fa-edit"></i>
                                                </button>
                                            @endif
                                            @php
                                                $role = session('role', 'user');
                                                $canDelete = false;
                                                if ($role === 'superadmin' || $role === 'owner') {
                                                    $canDelete = true;
                                                } elseif ($role === 'admin') {
                                                    $canDelete = in_array($url, ['pelanggan', 'invoice', 'pasok', 'item', 'bahan_baku']);
                                                } elseif ($role === 'user') {
                                                    $canDelete = false; // Users cannot delete
                                                }
                                            @endphp
                                            @if($canDelete)
                                                @if($url == 'pelanggan')
                                                    <form action="{{ route('admin.delete', [$url, $row->id_pelanggan]) }}" method="POST" style="display:inline;" class="delete-form">
                                                @elseif($url == 'pegawai')
                                                    <form action="{{ route('admin.delete', [$url, $row->id_pegawai]) }}" method="POST" style="display:inline;" class="delete-form">
                                                @elseif($url == 'pemasok')
                                                    <form action="{{ route('admin.delete', [$url, $row->id_pemasok]) }}" method="POST" style="display:inline;" class="delete-form">
                                                @elseif($url == 'item')
                                                    <form action="{{ route('admin.delete', [$url, $row->id_item]) }}" method="POST" style="display:inline;" class="delete-form">
                                                @elseif($url == 'bahan_baku')
                                                    <form action="{{ route('admin.delete', [$url, $row->id_bahan_baku]) }}" method="POST" style="display:inline;" class="delete-form">
                                                @elseif($url == 'invoice')
                                                    <form action="{{ route('admin.delete', [$url, $row->id_invoice]) }}" method="POST" style="display:inline;" class="delete-form">
                                                @elseif($url == 'pasok')
                                                    <form action="{{ route('admin.delete', [$url, $row->id_pasok]) }}" method="POST" style="display:inline;" class="delete-form">
                                                @else
                                                    <form action="{{ route('admin.delete', [$url, $row->id]) }}" method="POST" style="display:inline;" class="delete-form">
                                                @endif
                                                        @csrf
                                                        @method('DELETE')
                                                        <button type="submit" class="btn btn-danger btn-sm" title="Delete">
                                                            <i class="fas fa-trash"></i>
                                                        </button>
                                                    </form>
                                            @endif
                                        </div>
                                    </td>
                                </tr>
                                @endforeach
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
            <form action="{{ route('admin.insert', $url) }}" method="POST">
                @csrf
                <div class="modal-header">
                    <h4 class="modal-title">Tambah {{ ucfirst(str_replace('_', ' ', $url)) }}</h4>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body">
                    @if($url == 'pelanggan')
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
                    @elseif($url == 'pegawai')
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
                    @elseif($url == 'pemasok')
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
                    @elseif($url == 'item')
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
                    @elseif($url == 'bahan_baku')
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
                    @elseif($url == 'invoice')
                        <div class="form-group">
                            <label>Tanggal Invoice</label>
                            <input type="date" name="tanggal_invoice" class="form-control" value="{{ now()->format('Y-m-d') }}" required>
                        </div>
                        <div class="form-group">
                            <label>Pelanggan</label>
                            <select name="id_pelanggan" class="form-control" required>
                                @foreach($pelanggan ?? [] as $p)
                                    <option value="{{ $p->id_pelanggan }}">{{ $p->nama_pelanggan }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="form-group">
                            <label>Pegawai</label>
                            <select name="id_pegawai" class="form-control" required>
                                @foreach($pegawai ?? [] as $p)
                                    <option value="{{ $p->id_pegawai }}">{{ $p->nama_pegawai }}</option>
                                @endforeach
                            </select>
                        </div>
                    @elseif($url == 'pasok')
                        <div class="form-group">
                            <label>Tanggal Pasok</label>
                            <input type="date" name="tanggal_pasok" class="form-control" value="{{ now()->format('Y-m-d') }}" required>
                        </div>
                        <div class="form-group">
                            <label>Pemasok</label>
                            <select name="id_pemasok" class="form-control" required>
                                @foreach($pemasok ?? [] as $p)
                                    <option value="{{ $p->id_pemasok }}">{{ $p->nama_pemasok }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="form-group">
                            <label>Pegawai</label>
                            <select name="id_pegawai" class="form-control" required>
                                @foreach($pegawai ?? [] as $p)
                                    <option value="{{ $p->id_pegawai }}">{{ $p->nama_pegawai }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="form-group">
                            <label>Nomor Nota Pembelian</label>
                            <input type="text" name="nomor_nota_pembelian" class="form-control" required>
                        </div>
                    @endif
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
                @csrf
                <input type="hidden" name="_method" value="PUT">
                <div class="modal-header">
                    <h4 class="modal-title">Edit {{ ucfirst(str_replace('_', ' ', $url)) }}</h4>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body">
                    @if($url == 'pelanggan')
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
                    @elseif($url == 'pegawai')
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
                        @php
                            $role = session('role', 'user');
                        @endphp
                        @if(in_array($role, ['superadmin', 'owner']))
                            <div class="form-group">
                                <label>Role</label>
                                <select name="role" id="edit_role" class="form-control" required>
                                    <option value="user">User</option>
                                    <option value="admin">Admin</option>
                                    <option value="superadmin">Super Admin</option>
                                    <option value="owner">Owner</option>
                                </select>
                            </div>
                        @endif
                    @elseif($url == 'pemasok')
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
                    @elseif($url == 'item')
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
                    @elseif($url == 'bahan_baku')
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
                    @elseif($url == 'invoice')
                        <div class="form-group">
                            <label>Tanggal Invoice</label>
                            <input type="date" name="tanggal_invoice" id="edit_tanggal_invoice" class="form-control" required>
                        </div>
                        <div class="form-group">
                            <label>Pelanggan</label>
                            <select name="id_pelanggan" id="edit_id_pelanggan" class="form-control" required>
                                @foreach($pelanggan ?? [] as $p)
                                    <option value="{{ $p->id_pelanggan }}">{{ $p->nama_pelanggan }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="form-group">
                            <label>Pegawai</label>
                            <select name="id_pegawai" id="edit_id_pegawai" class="form-control" required>
                                @foreach($pegawai ?? [] as $p)
                                    <option value="{{ $p->id_pegawai }}">{{ $p->nama_pegawai }}</option>
                                @endforeach
                            </select>
                        </div>
                    @elseif($url == 'pasok')
                        <div class="form-group">
                            <label>Tanggal Pasok</label>
                            <input type="date" name="tanggal_pasok" id="edit_tanggal_pasok" class="form-control" required>
                        </div>
                        <div class="form-group">
                            <label>Pemasok</label>
                            <select name="id_pemasok" id="edit_id_pemasok" class="form-control" required>
                                @foreach($pemasok ?? [] as $p)
                                    <option value="{{ $p->id_pemasok }}">{{ $p->nama_pemasok }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="form-group">
                            <label>Pegawai</label>
                            <select name="id_pegawai" id="edit_id_pegawai" class="form-control" required>
                                @foreach($pegawai ?? [] as $p)
                                    <option value="{{ $p->id_pegawai }}">{{ $p->nama_pegawai }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="form-group">
                            <label>Nomor Nota Pembelian</label>
                            <input type="text" name="nomor_nota_pembelian" id="edit_nomor_nota_pembelian" class="form-control" required>
                        </div>
                    @endif
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-default" data-dismiss="modal">Close</button>
                    <button type="submit" class="btn btn-primary">Update</button>
                </div>
            </form>
        </div>
    </div>
</div>

@push('styles')
<link rel="stylesheet" href="https://cdn.datatables.net/1.13.7/css/dataTables.bootstrap4.min.css">
@endpush

@push('scripts')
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
        const url = '{{ $url }}';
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
@endpush
@endsection

