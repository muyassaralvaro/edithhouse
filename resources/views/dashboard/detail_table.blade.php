@extends('layouts.app')

@section('title', ucfirst(str_replace('_', ' ', $url)))

@section('content')
<div class="content-header">
    <div class="container-fluid">
        <div class="row mb-2">
            <div class="col-sm-6">
                <h1 class="m-0">
                    <i class="fas fa-list-alt mr-2" style="color: #667eea;"></i>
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
                    @if($url == 'detail_invoice')
                        <li class="breadcrumb-item">
                            <a href="{{ route('dashboard.table', 'invoice') }}" style="color: #667eea; text-decoration: none;">Invoice</a>
                        </li>
                    @elseif($url == 'detail_pasok')
                        <li class="breadcrumb-item">
                            <a href="{{ route('dashboard.table', 'pasok') }}" style="color: #667eea; text-decoration: none;">Pasok</a>
                        </li>
                    @elseif($url == 'detail_bahan_baku')
                        <li class="breadcrumb-item">
                            <a href="{{ route('dashboard.table', 'item') }}" style="color: #667eea; text-decoration: none;">Item</a>
                        </li>
                    @endif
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
        @if($url == 'detail_invoice' && isset($invoice))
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
                            <p><strong>Invoice ID:</strong> {{ $invoice->id_invoice }}</p>
                            <p><strong>Tanggal:</strong> {{ \Carbon\Carbon::parse($invoice->tanggal_invoice)->format('d-m-Y') }}</p>
                            <p><strong>Pelanggan:</strong> {{ $invoice->pelanggan->nama_pelanggan ?? '-' }}</p>
                        </div>
                        <div class="col-md-6">
                            <p><strong>Pegawai:</strong> {{ $invoice->pegawai->nama_pegawai ?? '-' }}</p>
                            <p><strong>Total:</strong> Rp {{ number_format($invoice->total, 0, ',', '.') }}</p>
                            <p><strong>Terbilang:</strong> {{ $invoice->terbilang ?? '-' }}</p>
                        </div>
                    </div>
                    <div class="mt-3">
                        <a href="{{ route('dashboard.table', 'invoice') }}" class="btn btn-secondary">Back to Invoice</a>
                        <a href="{{ route('print.invoice', $invoice->id_invoice) }}" class="btn btn-primary" target="_blank">Print Invoice</a>
                    </div>
                </div>
            </div>
        @elseif($url == 'detail_pasok' && isset($pasok))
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
                            <p><strong>Pasok ID:</strong> {{ $pasok->id_pasok }}</p>
                            <p><strong>Tanggal:</strong> {{ \Carbon\Carbon::parse($pasok->tanggal_pasok)->format('d-m-Y') }}</p>
                            <p><strong>Pemasok:</strong> {{ $pasok->pemasok->nama_pemasok ?? '-' }}</p>
                        </div>
                        <div class="col-md-6">
                            <p><strong>Pegawai:</strong> {{ $pasok->pegawai->nama_pegawai ?? '-' }}</p>
                            <p><strong>Total Harga:</strong> Rp {{ number_format($pasok->total_harga, 0, ',', '.') }}</p>
                        </div>
                    </div>
                    <div class="mt-3">
                        <a href="{{ route('dashboard.table', 'pasok') }}" class="btn btn-secondary">Back to Pasok</a>
                        <a href="{{ route('print.pasok', $pasok->id_pasok) }}" class="btn btn-primary" target="_blank">Print Pasok</a>
                    </div>
                </div>
            </div>
        @elseif($url == 'detail_bahan_baku' && isset($item_detail))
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
                            <p><strong>Item ID:</strong> {{ $item_detail->id_item }}</p>
                            <p><strong>Nama Item:</strong> {{ $item_detail->nama_item }}</p>
                            <p><strong>Harga:</strong> Rp {{ number_format($item_detail->harga, 0, ',', '.') }}</p>
                        </div>
                        <div class="col-md-6">
                            <p><strong>Stok:</strong> {{ $item_detail->stok }}</p>
                            <p><strong>Diskon:</strong> {{ $item_detail->diskon }}%</p>
                        </div>
                    </div>
                    <div class="mt-3">
                        <a href="{{ route('dashboard.table', 'item') }}" class="btn btn-secondary">Back to Item</a>
                        <a href="{{ route('print.bahan-baku', $item_detail->id_item) }}" class="btn btn-primary" target="_blank">Print BOM</a>
                    </div>
                </div>
            </div>
        @endif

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
                                $canAdd = in_array($role, ['admin', 'superadmin', 'owner']);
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
                                    @if($url == 'detail_invoice')
                                        <th>No</th>
                                        <th>Nama Item</th>
                                        <th>Qty</th>
                                        <th>Harga Satuan</th>
                                        <th>Subtotal</th>
                                        <th>Action</th>
                                    @elseif($url == 'detail_pasok')
                                        <th>No</th>
                                        <th>Nama Bahan</th>
                                        <th>Qty</th>
                                        <th>Harga Satuan</th>
                                        <th>Subtotal</th>
                                        <th>Action</th>
                                    @elseif($url == 'detail_bahan_baku')
                                        <th>No</th>
                                        <th>Nama Bahan</th>
                                        <th>Jumlah Satuan</th>
                                        <th>Satuan</th>
                                        <th>Action</th>
                                    @endif
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($table ?? [] as $index => $row)
                                <tr>
                                    @if($url == 'detail_invoice')
                                        <td>{{ $index + 1 }}</td>
                                        <td>{{ $row->item->nama_item ?? $row->nama_item ?? '-' }}</td>
                                        <td>{{ $row->qty }}</td>
                                        <td>Rp {{ number_format($row->harga_satuan ?? 0, 0, ',', '.') }}</td>
                                        <td>Rp {{ number_format($row->subtotal, 0, ',', '.') }}</td>
                                        <td>
                                            @php
                                                $role = session('role', 'user');
                                                $canEdit = in_array($role, ['admin', 'superadmin', 'owner']);
                                            @endphp
                                            @if($canEdit)
                                                <button type="button" class="btn btn-warning btn-sm" onclick="editDetail({{ json_encode($row) }})">
                                                    <i class="fas fa-edit"></i>
                                                </button>
                                                <form action="{{ route('admin.deleteDetail', ['detail_invoice', $row->id_invoice, $row->id_item]) }}" method="POST" style="display:inline;" class="delete-form">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit" class="btn btn-danger btn-sm">
                                                        <i class="fas fa-trash"></i>
                                                    </button>
                                                </form>
                                            @endif
                                        </td>
                                    @elseif($url == 'detail_pasok')
                                        <td>{{ $index + 1 }}</td>
                                        <td>{{ $row->bahanBaku->nama_bahan ?? $row->nama_bahan ?? '-' }}</td>
                                        <td>{{ $row->qty }}</td>
                                        <td>Rp {{ number_format($row->harga_satuan, 0, ',', '.') }}</td>
                                        <td>Rp {{ number_format($row->subtotal, 0, ',', '.') }}</td>
                                        <td>
                                            @php
                                                $role = session('role', 'user');
                                                $canEdit = in_array($role, ['admin', 'superadmin', 'owner']);
                                            @endphp
                                            @if($canEdit)
                                                <button type="button" class="btn btn-warning btn-sm" onclick="editDetail({{ json_encode($row) }})">
                                                    <i class="fas fa-edit"></i>
                                                </button>
                                                <form action="{{ route('admin.deleteDetail', ['detail_pasok', $row->id_pasok, $row->id_bahan_baku]) }}" method="POST" style="display:inline;" class="delete-form">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit" class="btn btn-danger btn-sm">
                                                        <i class="fas fa-trash"></i>
                                                    </button>
                                                </form>
                                            @endif
                                        </td>
                                    @elseif($url == 'detail_bahan_baku')
                                        <td>{{ $index + 1 }}</td>
                                        <td>{{ $row->bahanBaku->nama_bahan ?? $row->nama_bahan ?? '-' }}</td>
                                        <td>{{ $row->jumlah_satuan }}</td>
                                        <td>{{ $row->satuan ?? '-' }}</td>
                                        <td>
                                            @php
                                                $role = session('role', 'user');
                                                $canEdit = in_array($role, ['admin', 'superadmin', 'owner']);
                                            @endphp
                                            @if($canEdit)
                                                <button type="button" class="btn btn-warning btn-sm" onclick="editDetail({{ json_encode($row) }})">
                                                    <i class="fas fa-edit"></i>
                                                </button>
                                                <form action="{{ route('admin.deleteDetail', ['detail_bahan_baku', $row->id_bahan_baku ?? $row->bahanBaku->id_bahan_baku, $row->id_item]) }}" method="POST" style="display:inline;" class="delete-form">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit" class="btn btn-danger btn-sm">
                                                        <i class="fas fa-trash"></i>
                                                    </button>
                                                </form>
                                            @endif
                                        </td>
                                    @endif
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
                    @if($url == 'detail_invoice')
                        <input type="hidden" name="id_invoice" value="{{ $invoice->id_invoice ?? session('id_invoice') }}">
                        <div class="form-group">
                            <label>Item</label>
                            <select name="id_item" class="form-control" required>
                                @foreach($item ?? [] as $i)
                                    <option value="{{ $i->id_item }}">{{ $i->nama_item }} (Stok: {{ $i->stok }})</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="form-group">
                            <label>Qty</label>
                            <input type="number" name="qty" class="form-control" required min="1">
                        </div>
                    @elseif($url == 'detail_pasok')
                        <input type="hidden" name="id_pasok" value="{{ $pasok->id_pasok ?? session('id_pasok') }}">
                        <div class="form-group">
                            <label>Bahan Baku</label>
                            <select name="id_bahan_baku" class="form-control" required>
                                @foreach($bahan_baku ?? [] as $b)
                                    <option value="{{ $b->id_bahan_baku }}">{{ $b->nama_bahan }} (Stok: {{ $b->stok }})</option>
                                @endforeach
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
                    @elseif($url == 'detail_bahan_baku')
                        <input type="hidden" name="id_item" value="{{ $item_detail->id_item ?? session('id_item') }}">
                        <div class="form-group">
                            <label>Bahan Baku</label>
                            <select name="id_bahan_baku" class="form-control" required>
                                @foreach($bahan_baku ?? [] as $b)
                                    <option value="{{ $b->id_bahan_baku }}">{{ $b->nama_bahan }}</option>
                                @endforeach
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
            <form id="editForm" method="POST">
                <!-- Content will be populated by JavaScript -->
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
    
    function editDetail(item) {
        const url = '{{ $url }}';
        const form = document.getElementById('editForm');
        const csrfToken = '{{ csrf_token() }}';
        
        let formContent = '';
        
        if (url === 'detail_invoice') {
            form.method = 'POST';
            form.action = '{{ route("admin.updateDetail.post", "detail_invoice") }}';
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
            form.action = '{{ route("admin.updateDetail.post", "detail_pasok") }}';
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
            form.action = '{{ route("admin.updateDetail.post", "detail_bahan_baku") }}';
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
@endpush
@endsection

