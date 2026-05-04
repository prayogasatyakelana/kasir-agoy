<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

use App\Models\Product;
use App\Models\Transaction;
use App\Models\TransactionDetail;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class PosController extends Controller
{
    public function index()
    {
        $products = Product::all();
        return view('kasir.index', compact('products'));
    }

    public function checkout(Request $request)
    {
        $cartData = json_decode($request->input('cart_data'), true);

        if (!$cartData || count($cartData) === 0) {
            return back()->with('error', 'Keranjang kosong!');
        }

        DB::beginTransaction();
        try {
            $totalItem = 0;
            $totalHarga = 0;

            foreach ($cartData as $item) {
                $totalItem += $item['qty'];
                $totalHarga += ($item['price'] * $item['qty']);
            }

            $transaction = Transaction::create([
                'user_id' => Auth::id(),
                'total_item' => $totalItem,
                'total_harga' => $totalHarga,
            ]);

            foreach ($cartData as $item) {
                TransactionDetail::create([
                    'transaction_id' => $transaction->id,
                    'product_id' => $item['id'],
                    'jumlah' => $item['qty'],
                    'harga_satuan' => $item['price'],
                ]);

                // Reduce stock
                Product::where('id', $item['id'])->decrement('stok', $item['qty']);
            }

            DB::commit();
            return redirect()->route('transaksi.index')->with('success', 'Transaksi berhasil disimpan!');
        } catch (\Exception $e) {
            DB::rollBack();
            return back()->with('error', 'Terjadi kesalahan: ' . $e->getMessage());
        }
    }
}
