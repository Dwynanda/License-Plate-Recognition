<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Deteksi;
use App\Models\Pembayaran;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class DeteksiController extends Controller
{
    public function index()
    {
        $deteksi = Deteksi::orderBy('waktu_masuk', 'desc')->get();
        $plat_today = Deteksi::whereDate('waktu_masuk', today())->count();
        $total_plat = Deteksi::count();
        $parkir_in = Deteksi::whereNull('waktu_keluar')
            ->orderBy('waktu_masuk', 'desc')
            ->get();

        $parkir_out = Deteksi::whereNull('waktu_keluar')
            ->orderBy('waktu_keluar', 'desc')
            ->get();

        return view(('deteksi.index'), compact('deteksi', 'plat_today', 'total_plat', 'parkir_in', 'parkir_out'));
    }

   public function parkirin(Request $request)
    {
        $query = Deteksi::where(function ($q) {
            $q->whereNull('waktu_keluar')
                ->orWhereDoesntHave('pembayaran', function ($p) {
                    $p->where('status_pembayaran', 'lunas');
                });
        });

        $total_masuk = Deteksi::whereDate('waktu_masuk', today())->count();

        $kendaraan_parkir = Deteksi::where(function ($q) {
            $q->whereNull('waktu_keluar')
                ->orWhereDoesntHave('pembayaran', function ($p) {
                    $p->where('status_pembayaran', 'lunas');
                });
        })->count();

        $rata_durasi = Deteksi::whereNotNull('waktu_keluar')
            ->whereDate('waktu_keluar', today())
            ->avg('durasi_parkir');

        $rata_durasi = round($rata_durasi ?? 0);

        if ($request->filled('cari')) {
            $query->where('platnomor', 'like', '%' . $request->cari . '%');
        }

        if ($request->filled('jenis')) {
            $query->where('jenis_kendaraan', $request->jenis);
        }

        $parkir_in = $query->orderBy('waktu_masuk', 'desc')
            ->paginate(5)
            ->withQueryString();

        return view('deteksi.parkirin', compact(
            'parkir_in',
            'total_masuk',
            'kendaraan_parkir',
            'rata_durasi'
        ));
    }

    public function parkirout(Request $request)
    {
        $query = Deteksi::whereNotNull('waktu_keluar')
            ->whereHas('pembayaran', function ($q) {
                $q->where('status_pembayaran', 'lunas');
            });

        $total_keluar = Deteksi::whereNotNull('waktu_keluar')
            ->whereDate('waktu_keluar', today())
            ->whereHas('pembayaran', function ($q) {
                $q->where('status_pembayaran', 'lunas');
            })
            ->count();

        $total_pendapatan = Deteksi::whereNotNull('waktu_keluar')
            ->whereDate('waktu_keluar', today())
            ->whereHas('pembayaran', function ($q) {
                $q->where('status_pembayaran', 'lunas');
            })
            ->sum('total_biaya');

        $rata_durasi = Deteksi::whereNotNull('waktu_keluar')
            ->whereDate('waktu_keluar', today())
            ->whereHas('pembayaran', function ($q) {
                $q->where('status_pembayaran', 'lunas');
            })
            ->avg('durasi_parkir');

        $durasi_parkir = round($rata_durasi ?? 0);

        if ($request->filled('cari')) {
            $query->where('platnomor', 'like', '%' . $request->cari . '%');
        }

        if ($request->filled('jenis')) {
            $query->where('jenis_kendaraan', $request->jenis);
        }

        $parkir_out = $query->orderBy('waktu_keluar', 'desc')
            ->paginate(5)
            ->withQueryString();

        return view('deteksi.parkirout', compact(
            'total_keluar',
            'total_pendapatan',
            'rata_durasi',
            'durasi_parkir',
            'parkir_out'
        ));
    }

    public function cekPerubahan()
    {
        $cek_masuk = Deteksi::whereDate('waktu_masuk', today())
            ->max('waktu_masuk');

        $cek_keluar = Deteksi::whereDate('waktu_keluar', today())
            ->max('waktu_keluar');

        return response()->json(['cek_masuk' => $cek_masuk, 'cek_keluar' => $cek_keluar]);
    }

    public function kasir()
    {
        $bayar = Deteksi::whereNotNull('waktu_keluar')
            ->whereDoesntHave('pembayaran')
            ->orderBy('waktu_keluar', 'desc')
            ->get();

        return view('deteksi.kasir', compact('bayar'));
    }

    public function konfirmasi(Request $request)
    {
        $request->validate([
            'id_transaksi' => 'required|integer',
            'uang_diterima' => 'required|integer|min:0'
        ]);

        $hasil = DB::transaction(function () use ($request) {

            $transaksi = Deteksi::where('id', $request->id_transaksi)
                ->lockForUpdate()
                ->firstOrFail();

            if (!$transaksi->waktu_keluar) {
                throw ValidationException::withMessages([
                    'id_transaksi' => 'Kendaraan belum terdeteksi keluar.'
                ]);
            }

            if ($transaksi->pembayaran()->exists()) {
                throw ValidationException::withMessages([
                    'id_transaksi' => 'Transaksi ini sudah dibayar.'
                ]);
            }

            $total_biaya = $transaksi->total_biaya;
            $uang_diterima = $request->uang_diterima;

            if ($uang_diterima < $total_biaya) {
                throw ValidationException::withMessages([
                    'uang_diterima' => 'Uang yang diterima tidak mencukupi.'
                ]);
            }

            $kembalian = $uang_diterima - $total_biaya;

            Pembayaran::create([
                'id_transaksi' => $transaksi->id,
                'metode_pembayaran' => 'tunai',
                'status_pembayaran' => 'lunas',
                'uang_diterima' => $uang_diterima,
                'kembalian' => $kembalian,
                'waktu_pembayaran' => now()
            ]);

            return [
                'platnomor' => $transaksi->platnomor,
                'nomor_transaksi' => $transaksi->nomor_transaksi,
                'total_biaya' => $total_biaya,
                'uang_diterima' => $uang_diterima,
                'kembalian' => $kembalian
            ];
        });

        return redirect('/kasir')->with('pembayaran_berhasil', $hasil);
    }
}
