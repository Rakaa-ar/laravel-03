<?php

namespace App\Http\Controllers;

use App\Models\ProductVariant;
use Illuminate\Http\Request;

class CartController extends Controller
{
  public function index()
  {
    $cart = session()->get('cart', []);
    $total = collect($cart)->sum(fn($item) => $item['price'] * $item['qty']);

    return view('storeFront.cart', compact('cart', 'total'));
  }

  public function add(Request $request)
  {
    $request->validate([
      'variant_id' => 'required|exists:product_variants,id',
      'qty' => 'nullable|integer|min:1',
    ]);

    $variant = ProductVariant::with('product')->findOrFail($request->variant_id);
    $qty = $request->input('qty', 1);

    if ($variant->stock < $qty) {
      return back()->with('error', 'Stok Tidak Mencukupi');
    }

    $cart = session()->get('cart', []);

    if (isset($cart[$variant->id])) {
      $newQty = $cart[$variant->id]['qty'] + $qty;
      if ($newQty > $variant->stock) {
        return back()->with('error', 'Jumlah di tas melebihi stock yang tersedia (' . $variant->stock . ').');
      }
      $cart[$variant->id]['qty'] = $newQty;
    } else {
      $cart[$variant->id] = [
        'variant_id' => $variant->id,
        'product_name' => $variant->product->name,
        'slug' => $variant->product->slug,
        'size' => $variant->size,
        'color' => $variant->color,
        'price' => $variant->price,
        'qty' => $qty,
      ];
    }

    session()->put('cart', $cart);

    return redirect()->route('cart.index')->with('success', 'Artikel berhasil ditambahkan ke Tas Belanja.');
  }

  public function update(Request $request, $variantId)
  {
    $request->validate(['qty' => 'required|integer|min:1']);
    $cart = session()->get('cart', []);

    if (isset($cart[$variantId])) {
      $variant = ProductVariant::find($variantId);
      if ($variant && $request->qty > $variant->stock) {
        return back()->with('error', 'Stock Maksimal: ' . $variant->stock);
      }
      $cart[$variantId]['qty'] = (int) $request->qty;
      session()->put('cart', $cart);
    }

    return back()->with('success', 'Jumlah Item Telah di Perbarui');
  }

  public function remove($variantId)
  {
    $cart = session()->get('cart', []);
    unset($cart[$variantId]);
    session()->put('cart', $cart);

    return back()->with('success', 'Item Berhasil di hapus');
  }
}
