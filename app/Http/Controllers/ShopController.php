<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\Buku;
use App\Models\Order;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Session;

class ShopController extends Controller
{
    public function index(Request $request)
    {
        $query = Buku::with('kategori_buku');
        $search = $request->query('search');

        if ($search) {
            $query->where(function ($query) use ($search) {
                $query->where('judul_buku', 'like', "%{$search}%")
                    ->orWhere('penulis_buku', 'like', "%{$search}%")
                    ->orWhere('publisher_buku', 'like', "%{$search}%")
                    ->orWhere('deskripsi_buku', 'like', "%{$search}%");
            });
        }

        $bukus = $query->get();

        return view('shop.index', compact('bukus', 'search'));
    }

    public function show(Buku $buku)
    {
        return view('shop.show', compact('buku'));
    }

    public function addToCart(Request $request)
    {
        $data = $request->validate([
            'buku_id' => 'required|exists:bukus,id',
            'quantity' => 'nullable|integer|min:1',
        ]);

        $buku = Buku::findOrFail($data['buku_id']);
        $quantity = $data['quantity'] ?? 1;

        $cart = Session::get('cart', []);

        if (isset($cart[$buku->id])) {
            $cart[$buku->id]['quantity'] += $quantity;
        } else {
            $cart[$buku->id] = [
                'id' => $buku->id,
                'judul_buku' => $buku->judul_buku,
                'cover_buku' => $buku->cover_buku,
                'harga_buku' => $buku->harga_buku ?? 0,
                'quantity' => $quantity,
            ];
        }

        Session::put('cart', $cart);

        return redirect()->route('cart.index')->with('success', 'Buku berhasil ditambahkan ke keranjang.');
    }

    public function cart()
    {
        $cart = Session::get('cart', []);

        foreach ($cart as $key => $item) {
            if (empty($item['harga_buku'])) {
                $buku = Buku::find($item['id']);
                if ($buku) {
                    $cart[$key]['harga_buku'] = $buku->harga_buku;
                }
            }
        }

        Session::put('cart', $cart);

        $total = collect($cart)->sum(function ($item) {
            return $item['harga_buku'] * $item['quantity'];
        });

        return view('shop.cart', compact('cart', 'total'));
    }

    public function updateCart(Request $request)
    {
        $data = $request->validate([
            'quantities' => 'required|array',
            'quantities.*' => 'required|integer|min:1',
        ]);

        $cart = Session::get('cart', []);

        foreach ($data['quantities'] as $id => $quantity) {
            if (isset($cart[$id])) {
                $cart[$id]['quantity'] = $quantity;
            }
        }

        Session::put('cart', $cart);

        return redirect()->route('cart.index')->with('success', 'Keranjang berhasil diperbarui.');
    }

    public function removeFromCart(Request $request)
    {
        $data = $request->validate([
            'remove_item' => 'required|exists:bukus,id',
        ]);

        $cart = Session::get('cart', []);
        unset($cart[$data['remove_item']]);

        Session::put('cart', $cart);

        return redirect()->route('cart.index')->with('success', 'Item berhasil dihapus dari keranjang.');
    }

    public function checkout()
    {
        $cart = Session::get('cart', []);

        foreach ($cart as $key => $item) {
            if (empty($item['harga_buku'])) {
                $buku = Buku::find($item['id']);
                if ($buku) {
                    $cart[$key]['harga_buku'] = $buku->harga_buku;
                }
            }
        }

        Session::put('cart', $cart);

        if (empty($cart)) {
            return redirect()->route('shop.index')->with('error', 'Keranjang kosong. Tambahkan buku terlebih dahulu.');
        }

        $total = collect($cart)->sum(function ($item) {
            return $item['harga_buku'] * $item['quantity'];
        });

        return view('shop.checkout', compact('cart', 'total'));
    }

    public function placeOrder(Request $request)
    {
        $data = $request->validate([
            'nama' => 'required|string|max:255',
            'telepon' => 'required|string|max:25',
            'alamat' => 'required|string|max:1000',
            'email' => 'nullable|email|max:255',
        ]);

        $cart = Session::get('cart', []);

        if (empty($cart)) {
            return redirect()->route('shop.index')->with('error', 'Keranjang kosong. Tambahkan buku terlebih dahulu.');
        }

        $total = collect($cart)->sum(function ($item) {
            return $item['harga_buku'] * $item['quantity'];
        });

        $order = Order::create([
            'user_id' => Auth::id(),
            'nama' => $data['nama'],
            'email' => $data['email'] ?? null,
            'telepon' => $data['telepon'],
            'alamat' => $data['alamat'],
            'total_amount' => $total,
            'payment_method' => 'COD',
            'status' => 'pending',
        ]);

        foreach ($cart as $item) {
            $order->items()->create([
                'buku_id' => $item['id'],
                'judul_buku' => $item['judul_buku'],
                'quantity' => $item['quantity'],
                'unit_price' => $item['harga_buku'],
                'total_price' => $item['harga_buku'] * $item['quantity'],
            ]);
        }

        Session::forget('cart');

        return redirect()->route('shop.index')->with('success', 'Pesanan Anda berhasil dibuat. Silakan siapkan pembayaran COD saat barang tiba.');
    }
}
