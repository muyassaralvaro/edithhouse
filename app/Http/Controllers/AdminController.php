<?php

namespace App\Http\Controllers;

use App\Models\Pelanggan;
use App\Models\Pegawai;
use App\Models\Pemasok;
use App\Models\Item;
use App\Models\BahanBaku;
use App\Models\Invoice;
use App\Models\Pasok;
use App\Models\DetailInvoice;
use App\Models\DetailPasok;
use App\Models\DetailBahanBaku;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class AdminController extends Controller
{
    public function insert(Request $request, $table)
    {
        // check role
        $role = session('role', 'user');
        
        // permissions
        $userPermissions = ['invoice'];
        $adminPermissions = ['pelanggan', 'invoice', 'pasok', 'item', 'bahan_baku', 'detail_invoice', 'detail_pasok', 'detail_bahan_baku'];
        $superadminPermissions = ['pelanggan', 'pegawai', 'pemasok', 'invoice', 'pasok', 'item', 'bahan_baku', 'detail_invoice', 'detail_pasok', 'detail_bahan_baku'];
        
        if ($role === 'user' && !in_array($table, $userPermissions)) {
            return redirect()->back()->with('error', 'Anda tidak memiliki izin untuk melakukan operasi ini');
        } elseif ($role === 'admin' && !in_array($table, $adminPermissions)) {
            return redirect()->back()->with('error', 'Anda tidak memiliki izin untuk melakukan operasi ini');
        } elseif (!in_array($role, ['admin', 'superadmin', 'owner'])) {
            return redirect()->back()->with('error', 'Anda tidak memiliki izin untuk melakukan operasi ini');
        }

        $data = $request->all();

        // handle detail tables first
        if ($table === 'detail_pasok') {
            return $this->handleDetailPasok($data);
        }

        if ($table === 'detail_invoice') {
            return $this->handleDetailInvoice($data);
        }

        if ($table === 'detail_bahan_baku') {
            $exists = DetailBahanBaku::where('id_bahan_baku', $data['id_bahan_baku'])
                ->where('id_item', $data['id_item'])
                ->exists();
            if ($exists) {
                return redirect()->back()->with('error', 'Detail sudah ada untuk item ini.');
            }
            DetailBahanBaku::create($data);
            return redirect()->back()->with('success', 'Berhasil ditambahkan');
        }

        // get model for regular tables
        $model = $this->getModel($table);
        if (!$model) {
            return redirect()->back()->with('error', 'Tabel tidak dikenali');
        }

        if ($table === 'pegawai') {
            // check permission
            if (!in_array($role, ['superadmin', 'owner'])) {
                return redirect()->back()->with('error', 'Anda tidak memiliki izin untuk menambah pegawai');
            }
            
            // generate id
            if (!isset($data['id_pegawai']) || empty($data['id_pegawai'])) {
                try {
                    $maxId = Pegawai::select(DB::raw('MAX(CAST(id_pegawai AS UNSIGNED)) as max_id'))->first();
                    if ($maxId && $maxId->max_id !== null) {
                        $data['id_pegawai'] = (int)$maxId->max_id + 1;
                        } else {
                            $lastPegawai = Pegawai::orderBy('id_pegawai', 'desc')->first();
                            if ($lastPegawai && is_numeric($lastPegawai->id_pegawai)) {
                                $data['id_pegawai'] = (int)$lastPegawai->id_pegawai + 1;
                            } else {
                                $data['id_pegawai'] = 1;
                            }
                        }
                    } catch (\Exception $e) {
                        $lastPegawai = Pegawai::orderBy('id_pegawai', 'desc')->first();
                        $data['id_pegawai'] = $lastPegawai ? ((int)$lastPegawai->id_pegawai + 1) : 1;
                    }
                }
            
            // hash password
            if (isset($data['password'])) {
                $data['password'] = password_hash($data['password'], PASSWORD_DEFAULT);
            }
            if (Pegawai::where('username', $data['username'])->exists()) {
                return redirect()->back()->with('error', 'Username sudah digunakan');
            }
            if (Pegawai::where('email', $data['email'])->exists()) {
                return redirect()->back()->with('error', 'Email sudah digunakan');
            }
            
            // set role
            if (!in_array($role, ['superadmin', 'owner']) || !isset($data['role'])) {
                $data['role'] = $data['role'] ?? 'user';
            }
        }

        $model::create($data);

        if ($table === 'invoice') {
            $invoiceId = DB::getPdo()->lastInsertId();
            return redirect()->route('dashboard.table', ['detail_invoice', 'id_invoice' => $invoiceId])
                ->with('success', 'Berhasil ditambahkan');
        }

        return redirect()->back()->with('success', 'Berhasil ditambahkan');
    }

    public function update(Request $request, $table, $id)
    {
        // check role
        $role = session('role', 'user');
        if (!in_array($role, ['admin', 'superadmin', 'owner'])) {
            return redirect()->back()->with('error', 'Anda tidak memiliki izin untuk melakukan operasi ini');
        }
        
        $model = $this->getModel($table);
        if (!$model) {
            return redirect()->back()->with('error', 'Tabel tidak dikenali');
        }

        $record = $model::find($id);
        if (!$record) {
            return redirect()->back()->with('error', 'Data tidak ditemukan');
        }

        $data = $request->all();
        
        // update password
        if ($table === 'pegawai' && isset($data['password']) && !empty($data['password'])) {
            $data['password'] = password_hash($data['password'], PASSWORD_DEFAULT);
        } else if ($table === 'pegawai') {
            unset($data['password']);
        }
        
        // role restriction
        if ($table === 'pegawai' && isset($data['role'])) {
            if ($role !== 'superadmin' && $role !== 'owner') {
                unset($data['role']);
            }
        }

        $record->update($data);
        return redirect()->back()->with('success', 'Berhasil diupdate');
    }

    public function delete($table, $id)
    {
        // check role
        $role = session('role', 'user');
        
        // permissions
        $userPermissions = [];
        $adminPermissions = ['pelanggan', 'invoice', 'pasok', 'item', 'bahan_baku', 'detail_invoice', 'detail_pasok', 'detail_bahan_baku'];
        $superadminPermissions = ['pelanggan', 'pegawai', 'pemasok', 'invoice', 'pasok', 'item', 'bahan_baku', 'detail_invoice', 'detail_pasok', 'detail_bahan_baku'];
        
        if ($role === 'user' && !in_array($table, $userPermissions)) {
            return redirect()->back()->with('error', 'Anda tidak memiliki izin untuk melakukan operasi ini');
        } elseif ($role === 'admin' && !in_array($table, $adminPermissions)) {
            return redirect()->back()->with('error', 'Anda tidak memiliki izin untuk melakukan operasi ini');
        } elseif (!in_array($role, ['admin', 'superadmin', 'owner'])) {
            return redirect()->back()->with('error', 'Anda tidak memiliki izin untuk melakukan operasi ini');
        }
        
        // prevent self delete
        if ($table === 'pegawai' && $id == session('id_pegawai')) {
            return redirect()->back()->with('error', 'Anda tidak dapat menghapus akun sendiri');
        }
        
        $model = $this->getModel($table);
        if (!$model) {
            return redirect()->back()->with('error', 'Tabel tidak dikenali');
        }

        $record = $model::find($id);
        if (!$record) {
            return redirect()->back()->with('error', 'Data tidak ditemukan');
        }

        $record->delete();
        return redirect()->back()->with('success', 'Berhasil dihapus');
    }

    public function updateDetail(Request $request, $table)
    {
        // check role
        $role = session('role', 'user');
        if (!in_array($role, ['admin', 'superadmin', 'owner'])) {
            return redirect()->back()->with('error', 'Anda tidak memiliki izin untuk melakukan operasi ini');
        }
        
        $data = $request->all();

        if ($table === 'detail_invoice') {
            $detail = DetailInvoice::where('id_invoice', $data['id_invoice'])
                ->where('id_item', $data['id_item'])
                ->first();

            if ($detail) {
                $oldSubtotal = $detail->subtotal;
                $detail->qty = $data['qty'];
                $detail->subtotal = $detail->harga_satuan * $data['qty'];
                $detail->save();

                $invoice = Invoice::find($data['id_invoice']);
                if ($invoice) {
                    $invoice->total = $invoice->total - $oldSubtotal + $detail->subtotal;
                    $terbilang = terbilang($invoice->total) . ' Rupiah';
                    $invoice->terbilang = $terbilang;
                    $invoice->save();
                }
            }
        } elseif ($table === 'detail_pasok') {
            $detail = DetailPasok::where('id_pasok', $data['id_pasok'])
                ->where('id_bahan_baku', $data['id_bahan_baku'])
                ->first();

            if ($detail) {
                $oldSubtotal = $detail->subtotal;
                $detail->qty = $data['qty'];
                $detail->harga_satuan = $data['harga_satuan'];
                $detail->subtotal = $data['harga_satuan'] * $data['qty'];
                $detail->save();

                $pasok = Pasok::find($data['id_pasok']);
                if ($pasok) {
                    $pasok->total_harga = $pasok->total_harga - $oldSubtotal + $detail->subtotal;
                    $pasok->save();
                }
            }
        } elseif ($table === 'detail_bahan_baku') {
            DetailBahanBaku::where('id_bahan_baku', $data['id_bahan_baku'])
                ->where('id_item', $data['id_item'])
                ->update([
                    'jumlah_satuan' => $data['jumlah_satuan'],
                    'satuan' => $data['satuan'],
                ]);
        }

        return redirect()->back()->with('success', 'Berhasil diupdate');
    }

    public function deleteDetail($table, $key1, $key2)
    {
        if ($table === 'detail_invoice') {
            $detail = DetailInvoice::where('id_invoice', $key1)
                ->where('id_item', $key2)
                ->first();

            if ($detail) {
                $subtotal = $detail->subtotal;
                $detail->delete();

                $invoice = Invoice::find($key1);
                if ($invoice) {
                    $invoice->total = max(0, $invoice->total - $subtotal);
                    $invoice->save();
                }

                $item = Item::find($key2);
                if ($item) {
                    $item->stok += $detail->qty;
                    $item->save();
                }
            }
        } elseif ($table === 'detail_pasok') {
            $detail = DetailPasok::where('id_pasok', $key1)
                ->where('id_bahan_baku', $key2)
                ->first();

            if ($detail) {
                $subtotal = $detail->subtotal;
                $detail->delete();

                $pasok = Pasok::find($key1);
                if ($pasok) {
                    $pasok->total_harga = max(0, $pasok->total_harga - $subtotal);
                    $pasok->save();
                }

                $bahanBaku = BahanBaku::find($key2);
                if ($bahanBaku) {
                    $bahanBaku->stok = max(0, $bahanBaku->stok - $detail->qty);
                    $bahanBaku->save();
                }
            }
        } elseif ($table === 'detail_bahan_baku') {
            $detail = DetailBahanBaku::where('id_bahan_baku', $key1)
                ->where('id_item', $key2)
                ->first();

            if ($detail) {
                $detail->delete();
            }
        }

        return redirect()->back()->with('success', 'Berhasil dihapus');
    }

    private function getModel($table)
    {
        $models = [
            'pelanggan' => Pelanggan::class,
            'pegawai' => Pegawai::class,
            'pemasok' => Pemasok::class,
            'item' => Item::class,
            'bahan_baku' => BahanBaku::class,
            'invoice' => Invoice::class,
            'pasok' => Pasok::class,
        ];

        return $models[$table] ?? null;
    }

    private function handleDetailPasok($data)
    {
        $existing = DetailPasok::where('id_pasok', $data['id_pasok'])
            ->where('id_bahan_baku', $data['id_bahan_baku'])
            ->first();

        $bahanBaku = BahanBaku::find($data['id_bahan_baku']);
        if ($bahanBaku) {
            $bahanBaku->stok += $data['qty'];
            $bahanBaku->save();
        }

        if ($existing) {
            $existing->qty += $data['qty'];
            $existing->subtotal = $existing->harga_satuan * $existing->qty;
            $existing->save();
        } else {
            $data['subtotal'] = $data['harga_satuan'] * $data['qty'];
            DetailPasok::create($data);
        }

        $total = DetailPasok::where('id_pasok', $data['id_pasok'])->sum('subtotal');
        Pasok::find($data['id_pasok'])->update(['total_harga' => $total]);

        return redirect()->route('dashboard.table', ['detail_pasok', 'id_pasok' => $data['id_pasok']])
            ->with('success', 'Berhasil ditambahkan');
    }

    private function handleDetailInvoice($data)
    {
        $item = Item::find($data['id_item']);
        if (!$item) {
            return redirect()->back()->with('error', 'Item tidak ditemukan');
        }

        $data['harga_satuan'] = $item->harga;
        $item->stok -= $data['qty'];
        $item->save();

        $existing = DetailInvoice::where('id_invoice', $data['id_invoice'])
            ->where('id_item', $data['id_item'])
            ->first();

        if ($existing) {
            $existing->qty += $data['qty'];
            $existing->subtotal = $existing->harga_satuan * $existing->qty;
            $existing->save();
        } else {
            $data['subtotal'] = $data['harga_satuan'] * $data['qty'];
            DetailInvoice::create($data);
        }

        $total = DetailInvoice::where('id_invoice', $data['id_invoice'])->sum('subtotal');
        $terbilang = terbilang($total) . ' Rupiah';
        Invoice::find($data['id_invoice'])->update(['total' => $total, 'terbilang' => $terbilang]);

        return redirect()->back()->with('success', 'Berhasil ditambahkan');
    }
}

