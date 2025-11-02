<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Product;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    // ✅ Menampilkan produk di halaman admin
    public function index()
    {
        $products = Product::all();
        return view('admin.produk', compact('products'));
    }

    // ✅ Menyimpan produk baru dari admin
    public function store(Request $request)
    {
        $request->validate([
            'nama_produk' => 'required|string|max:255',
            'deskripsi' => 'nullable|string',
            'harga' => 'required|numeric',
            'stok' => 'required|integer|min:0',
        ]);

        Product::create($request->only(['nama_produk', 'deskripsi', 'harga', 'stok']));

        return redirect()->route('admin.produk.index')->with('success', 'Produk berhasil ditambahkan!');
    }

    // ✅ Menghapus produk
    public function destroy($id)
    {
        $product = Product::findOrFail($id);
        $product->delete();

        return redirect()->route('admin.produk.index')->with('success', 'Produk berhasil dihapus!');
    }

    // ✅ Menampilkan produk di frontpage (user)
    public function showFrontend()
    {
        // Ambil semua produk dari database
        $products = Product::all();

        // Kirim data ke view frontpage.produk
        return view('frontpage.produk', compact('products'));
    }
}
