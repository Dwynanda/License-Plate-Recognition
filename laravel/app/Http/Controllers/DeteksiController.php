<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Deteksi;
use App\Models\Pembayaran;
use App\Models\Riwayat;
use Carbon\Carbon;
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
        $query = Riwayat::whereNotNull('waktu_keluar')
            ->where('status_pembayaran', 'lunas');

        $total_keluar = Riwayat::whereNotNull('waktu_keluar')
            ->whereDate('waktu_keluar', today())
            ->where('status_pembayaran', 'lunas')
            ->count();

        $total_pendapatan = Riwayat::whereNotNull('waktu_keluar')
            ->whereDate('waktu_keluar', today())
            ->where('status_pembayaran', 'lunas')
            ->sum('total_biaya');

        $rata_durasi = Riwayat::whereNotNull('waktu_keluar')
            ->whereDate('waktu_keluar', today())
            ->where('status_pembayaran', 'lunas')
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
            'metode_pembayaran' => 'required|in:tunai,transfer,qris',
            'uang_diterima' => 'nullable|integer|min:0'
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
            $metode_pembayaran = $request->metode_pembayaran;

            $jam = (int) floor($transaksi->durasi_parkir / 60);
            $menit = (int) ($transaksi->durasi_parkir % 60);

            $durasi_fix = $jam . " jam " . $menit . " menit";

            // Pembayaran tunai
            if ($metode_pembayaran == 'tunai') {

                if ($request->uang_diterima === null) {
                    throw ValidationException::withMessages([
                        'uang_diterima' => 'Masukkan uang yang diterima.'
                    ]);
                }

                $uang_diterima = $request->uang_diterima;

                if ($uang_diterima < $total_biaya) {
                    throw ValidationException::withMessages([
                        'uang_diterima' => 'Uang yang diterima tidak mencukupi.'
                    ]);
                }

                $kembalian = $uang_diterima - $total_biaya;
            }

            // Pembayaran transfer dan QRIS (demonstrasi)
            else {
                $uang_diterima = $total_biaya;
                $kembalian = 0;
            }

            Pembayaran::create([
                'id_transaksi' => $transaksi->id,
                'metode_pembayaran' => $metode_pembayaran,
                'status_pembayaran' => 'lunas',
                'uang_diterima' => $uang_diterima,
                'kembalian' => $kembalian,
                'waktu_pembayaran' => now()
            ]);

            // Memindahkan transaksi ke riwayat parkir
            DB::statement('CALL riwayat_transaksi_parkir(?)', [
                $transaksi->id
            ]);

            return [
                'platnomor' => $transaksi->platnomor,
                'nomor_transaksi' => $transaksi->nomor_transaksi,
                'total_biaya' => $total_biaya,
                'metode_pembayaran' => $metode_pembayaran,
                'uang_diterima' => $uang_diterima,
                'kembalian' => $kembalian,
                'durasi' => $durasi_fix
            ];
        });

        return redirect('/kasir')->with('pembayaran_berhasil', $hasil);
    }

    public function konfirmasi_manual(Request $request)
    {
        $request->validate([
            'nomor_transaksi' => 'required|string'
        ]);

        $transaksi = Deteksi::where('nomor_transaksi', $request->nomor_transaksi)
            ->whereNull('waktu_keluar')
            ->first();

        if (!$transaksi) {
            return response()->json([
                'berhasil' => false,
                'pesan' => 'Transaksi tidak ditemukan atau sudah dibayar.'
            ], 404);
        }

        $waktu_masuk = Carbon::parse($transaksi->waktu_masuk);
        $waktu_keluar_manual = now();
        $durasi_parkir_manual = $waktu_masuk->diffInMinutes($waktu_keluar_manual);
        
        if($durasi_parkir_manual < 6){
            $biaya = 0;
            return response()->json(['berhasil'=>false, 'pesan'=>'Kendaraan tidak dikenai biaya parkir'], 400);
        }else{
            $jam_parkir = ceil($durasi_parkir_manual / 60);

            if($transaksi->jenis_kendaraan == "Motor"){
                $biaya = 2000;
            }
            elseif($transaksi->jenis_kendaraan == "Mobil"){
                $biaya = 5000;
            }
            elseif($transaksi->jenis_kendaraan == "Truk"){
                $biaya = 10000;
            }
            else{
                return response()->json(['berhasil'=>false, 'pesan'=>'Jenis kendaraan tidak terkenali'], 400);
            }

            $total_biaya_manual = $jam_parkir * $biaya;
        }

        $transaksi->waktu_keluar = $waktu_keluar_manual;
        $transaksi->durasi_parkir = $durasi_parkir_manual;
        $transaksi->total_biaya = $total_biaya_manual;
        $transaksi->save();

        $jam = (int) floor($durasi_parkir_manual / 60);
        $menit = (int) ($durasi_parkir_manual % 60);
        $durasi_fix = $jam . " jam " . $menit . " menit";

        return response()->json([
            'berhasil' => true,
            'pesan' => 'Transaksi berhasil ditemukan.',
            'data' => [
                'id' => $transaksi->id,
                'nomor' => $transaksi->nomor_transaksi,
                'plat' => $transaksi->platnomor,
                'jenis' => $transaksi->jenis_kendaraan,
                'masuk' => $transaksi->waktu_masuk,
                'keluar' => $transaksi->waktu_keluar,
                'durasi' => $durasi_fix,
                'biaya' => $transaksi->total_biaya,
                'kendaraan' => asset($transaksi->gambar_kendaraan),
                'gambarPlat' => asset($transaksi->gambar_plat)
            ]
        ]);
    }
}
