<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Transaction;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class TransactionController extends Controller
{
    /**
     * Menampilkan semua transaksi untuk admin.
     */
    public function index()
    {
        $transactions = Transaction::with(['user', 'product'])
            ->latest()
            ->get();

        return view('admin.transaksi', compact('transactions'));
    }

    /**
     * Mengubah status transaksi oleh admin.
     */
    public function updateStatus(Request $request, $id)
    {
        $request->validate([
            'status' => 'required|string'
        ]);

        $transaction = Transaction::findOrFail($id);
        $transaction->update(['status' => $request->status]);

        return redirect()->back()->with('success', 'Status transaksi berhasil diperbarui!');
    }

    /**
     * Menyimpan transaksi baru (saat user membeli produk).
     */
    public function store(Request $request)
    {
        $request->validate([
            'product_id'  => 'required|exists:products,id',
            'quantity'    => 'required|integer|min:1',
            'total_price' => 'required|numeric|min:1',
        ]);

        try {
            Transaction::create([
                'user_id'     => auth()->id(),
                'product_id'  => $request->product_id,
                'quantity'    => $request->quantity,
                'total_price' => $request->total_price,
                'status'      => 'Menunggu Konfirmasi',
            ]);

            return redirect()->back()->with('success', 'Pesanan berhasil dibuat!');
        } catch (\Throwable $e) {
            Log::error('Gagal menyimpan transaksi: '.$e->getMessage(), [
                'data' => $request->all(),
            ]);
            return redirect()->back()->with('error', 'Terjadi kesalahan saat menyimpan transaksi.');
        }
    }

    /**
     * Rekap transaksi per member (harian / bulanan).
     */
    public function rekap(Request $request)
    {
        $filter = $request->input('filter', 'harian'); // Default: harian

        if ($filter === 'bulanan') {
            $rekap = Transaction::with('user')
                ->selectRaw('user_id, DATE_FORMAT(created_at, "%Y-%m") as periode, SUM(total_price) as total_pembelian, COUNT(*) as total_transaksi')
                ->groupBy('user_id', 'periode')
                ->orderBy('periode', 'desc')
                ->get();
        } else { // harian
            $rekap = Transaction::with('user')
                ->selectRaw('user_id, DATE(created_at) as periode, SUM(total_price) as total_pembelian, COUNT(*) as total_transaksi')
                ->groupBy('user_id', 'periode')
                ->orderBy('periode', 'desc')
                ->get();
        }

        // Fallback jika user tidak ada
        $rekap->each(function($item){
            if(!$item->user){
                $item->user = (object)['name' => 'Tidak Diketahui'];
            }
        });

        return view('admin.rekap', compact('rekap', 'filter'));
    }
}
