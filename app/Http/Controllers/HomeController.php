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

class HomeController extends Controller
{
    public function index()
    {
        return view('home');
    }

    public function dashboard(Request $request)
    {
        // check login
        if (!session('login')) {
            return redirect()->route('login')->with('error', 'Silakan login terlebih dahulu');
        }
        
        // check role
        $role = session('role', 'user');
        if (!in_array($role, ['admin', 'superadmin', 'owner', 'user'])) {
            return redirect()->route('home')->with('error', 'Akses ditolak');
        }
        
        $url = $request->segment(2) ?? 'dashboard';
        
        if ($url === 'dashboard') {
            // get stats
            $stats = [
                'total_pelanggan' => Pelanggan::count(),
                'total_pegawai' => Pegawai::count(),
                'total_pemasok' => Pemasok::count(),
                'total_item' => Item::count(),
                'total_bahan_baku' => BahanBaku::count(),
                'total_invoice' => Invoice::count(),
                'total_pasok' => Pasok::count(),
            ];

            // get chart data
            $chartData = $this->getChartData();

            return view('dashboard.index', compact('stats', 'chartData'));
        }

        $data = ['url' => $url];
        $limit = 10;
        $page = $request->get('page', 1);
        $offset = ($page - 1) * $limit;

        switch ($url) {
            case 'pelanggan':
                $data['table'] = Pelanggan::skip($offset)->take($limit)->get();
                break;
            case 'pegawai':
                $data['table'] = Pegawai::skip($offset)->take($limit)->get();
                break;
            case 'pemasok':
                $data['table'] = Pemasok::skip($offset)->take($limit)->get();
                break;
            case 'item':
                $data['table'] = Item::skip($offset)->take($limit)->get();
                break;
            case 'bahan_baku':
                $data['table'] = BahanBaku::skip($offset)->take($limit)->get();
                break;
            case 'invoice':
                $data['table'] = Invoice::with(['pelanggan', 'pegawai'])
                    ->skip($offset)->take($limit)->get();
                $data['pegawai'] = Pegawai::all();
                $data['pelanggan'] = Pelanggan::all();
                break;
            case 'pasok':
                $data['table'] = Pasok::with(['pemasok', 'pegawai'])
                    ->skip($offset)->take($limit)->get();
                $data['pemasok'] = Pemasok::all();
                $data['pegawai'] = Pegawai::all();
                break;
            case 'detail_invoice':
                $idInvoice = $request->get('id_invoice') ?? session('id_invoice');
                if (!$idInvoice) {
                    return redirect()->back()->with('error', 'ID Invoice tidak ditemukan');
                }
                session(['id_invoice' => $idInvoice]);
                $data['url'] = 'detail_invoice';
                $data['table'] = DetailInvoice::with('item')
                    ->where('id_invoice', $idInvoice)
                    ->skip($offset)->take($limit)->get();
                $data['item'] = Item::all();
                $data['invoice'] = Invoice::with(['pelanggan', 'pegawai'])
                    ->find($idInvoice);
                return view('dashboard.detail_table', $data);
            case 'detail_pasok':
                $idPasok = $request->get('id_pasok') ?? session('id_pasok');
                if (!$idPasok) {
                    return redirect()->back()->with('error', 'ID Pasok tidak ditemukan');
                }
                session(['id_pasok' => $idPasok]);
                $data['url'] = 'detail_pasok';
                $data['table'] = DetailPasok::with('bahanBaku')
                    ->where('id_pasok', $idPasok)
                    ->skip($offset)->take($limit)->get();
                $data['bahan_baku'] = BahanBaku::all();
                $data['pasok'] = Pasok::with(['pemasok', 'pegawai'])->find($idPasok);
                return view('dashboard.detail_table', $data);
            case 'detail_bahan_baku':
                $idItem = $request->get('id_item') ?? session('id_item');
                if (!$idItem) {
                    return redirect()->back()->with('error', 'ID Item tidak ditemukan');
                }
                session(['id_item' => $idItem]);
                $data['url'] = 'detail_bahan_baku';
                $data['table'] = DetailBahanBaku::with('bahanBaku')
                    ->where('id_item', $idItem)
                    ->skip($offset)->take($limit)->get();
                $data['item_detail'] = Item::find($idItem);
                $data['bahan_baku'] = BahanBaku::all();
                return view('dashboard.detail_table', $data);
            default:
                return redirect()->back()->with('error', 'Tabel tidak dikenali');
        }

        $data['page'] = $page;
        return view('dashboard.table', $data);
    }

    private function getChartData()
    {
        // revenue data
        $revenueData = Invoice::select(
            DB::raw('MONTH(tanggal_invoice) as month'),
            DB::raw('YEAR(tanggal_invoice) as year'),
            DB::raw('COALESCE(SUM(total), 0) as total')
        )
        ->where('tanggal_invoice', '>=', now()->subMonths(12))
        ->groupBy('year', 'month')
        ->orderBy('year', 'asc')
        ->orderBy('month', 'asc')
        ->get();
        
        // empty check
        if ($revenueData->isEmpty()) {
            $revenueData = collect([
                (object)['month' => date('n'), 'year' => date('Y'), 'total' => 0]
            ]);
        }

        // sales data
        $salesByItem = DetailInvoice::select(
            'table_item.nama_item',
            DB::raw('COALESCE(SUM(detail_invoice.qty), 0) as total_qty'),
            DB::raw('COALESCE(SUM(detail_invoice.subtotal), 0) as total_revenue')
        )
        ->join('table_item', 'detail_invoice.id_item', '=', 'table_item.id_item')
        ->groupBy('table_item.id_item', 'table_item.nama_item')
        ->orderBy('total_revenue', 'desc')
        ->limit(10)
        ->get();
        
        // empty check
        if ($salesByItem->isEmpty()) {
            $salesByItem = collect([
                (object)['nama_item' => 'No Data', 'total_revenue' => 0]
            ]);
        }

        // inventory data
        $items = Item::select('nama_item', 'stok')->get();
        $bahanBaku = BahanBaku::select('nama_bahan', 'stok')->get();
        
        // empty check
        if ($items->isEmpty()) {
            $items = collect([(object)['nama_item' => 'No Data', 'stok' => 0]]);
        }
        if ($bahanBaku->isEmpty()) {
            $bahanBaku = collect([(object)['nama_bahan' => 'No Data', 'stok' => 0]]);
        }
        
        $inventoryData = [
            'items' => $items,
            'bahan_baku' => $bahanBaku,
        ];

        return [
            'revenue' => $revenueData,
            'sales_by_item' => $salesByItem,
            'inventory' => $inventoryData,
        ];
    }

    public function login()
    {
        return view('auth.login');
    }

    public function register()
    {
        return view('auth.register');
    }

    public function flogin(Request $request)
    {
        $credentials = $request->only('username', 'password');
        
        $pegawai = Pegawai::where('username', $credentials['username'])
            ->orWhere('email', $credentials['username'])
            ->first();

        if ($pegawai && ($pegawai->password === $credentials['password'] || 
            password_verify($credentials['password'], $pegawai->password))) {
            session([
                'login' => true,
                'role' => $pegawai->role ?? 'user',
                'id_pegawai' => $pegawai->id_pegawai,
                'nama_pegawai' => $pegawai->nama_pegawai,
            ]);

            // redirect by role
            $role = $pegawai->role ?? 'user';
            if (in_array($role, ['admin', 'superadmin', 'owner'])) {
                return redirect()->route('dashboard')->with('success', 'Selamat datang, ' . $pegawai->nama_pegawai . '!');
            } elseif ($role === 'user') {
                return redirect()->route('home')->with('success', 'Selamat datang, ' . $pegawai->nama_pegawai . '!');
            }
            return redirect()->route('home');
        }

        return redirect()->back()->with('error', 'Username atau password salah');
    }

    public function logout()
    {
        session()->flush();
        return redirect()->route('home');
    }
}

