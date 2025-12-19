<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Cart;
use App\Models\Menu;
use Illuminate\Support\Facades\Auth;

class CartController extends Controller
{
    // =======================
    //   HALAMAN KERANJANG
    // =======================
    public function index()
    {
        $cartItems = Cart::where('user_id', Auth::id())->get();
        return view('cart.index', compact('cartItems'));
    }

    // ==================================================
    //   TAMBAH ITEM KE CART (NORMAL REDIRECT)
    // ==================================================
    public function add(Request $request)
    {
        $request->validate([
            "id" => "required|exists:menus,id"
        ]);

        $menu = Menu::findOrFail($request->id);

        $item = Cart::firstOrCreate(
            [
                'user_id' => Auth::id(),
                'menu_id' => $menu->id
            ],
            [
                'item_name' => $menu->name,
                'price'     => $menu->price,
                'quantity'  => 0,
                'note'      => $request->note ?? null,
            ]
        );

        $item->quantity += 1;
        $item->save();

        return redirect()->route('cart')
                         ->with('success', 'Berhasil ditambahkan ke keranjang!');
    }

    // ==================================================
    //   TAMBAH ITEM DENGAN AJAX
    // ==================================================
    public function addAjax(Request $request)
    {
        if (!Auth::check()) {
            return response()->json(['status' => 'unauthenticated'], 401);
        }

        $menuId = $request->input('id');

        if (!$menuId) {
            return response()->json(['status' => 'error', 'message' => 'ID menu tidak terkirim'], 400);
        }

        $menu = Menu::find($menuId);

        if (!$menu) {
            return response()->json(['status' => 'error', 'message' => 'Menu tidak ditemukan'], 404);
        }

        $item = Cart::firstOrCreate(
            [
                'user_id' => Auth::id(),
                'menu_id' => $menuId,
            ],
            [
                'item_name' => $menu->name,
                'price'     => $menu->price,
                'quantity'  => 0,
                'note'      => $request->note ?? null,
            ]
        );

        $item->quantity += 1;
        $item->save();

        $cartCount = Cart::where('user_id', Auth::id())->sum('quantity');

        return response()->json([
            'status'     => 'success',
            'message'    => 'Berhasil ditambahkan!',
            'quantity'   => $item->quantity,
            'cart_count' => $cartCount,
        ]);
    }

    // ==================================================
    //   KURANGI ITEM DENGAN AJAX (TANPA RELOAD) — NEW
    // ==================================================
    public function minusAjax(Request $request)
    {
        if (!Auth::check()) {
            return response()->json(['status' => 'unauthenticated'], 401);
        }

        $itemId = $request->input('id');

        if (!$itemId) {
            return response()->json(['status' => 'error', 'message' => 'ID item tidak terkirim'], 400);
        }

        $item = Cart::where('user_id', Auth::id())->find($itemId);

        if (!$item) {
            return response()->json(['status' => 'error', 'message' => 'Item tidak ditemukan'], 404);
        }

        // Jika qty > 1 → kurangi
        if ($item->quantity > 1) {
            $item->quantity -= 1;
            $item->save();
        }
        // Jika qty = 1 → hapus item
        else {
            $item->delete();

            $cartCount = Cart::where('user_id', Auth::id())->sum('quantity');

            return response()->json([
                'status'     => 'deleted',
                'message'    => 'Item dihapus',
                'cart_count' => $cartCount
            ]);
        }

        $cartCount = Cart::where('user_id', Auth::id())->sum('quantity');

        return response()->json([
            'status'     => 'success',
            'message'    => 'Quantity dikurangi',
            'quantity'   => $item->quantity,
            'cart_count' => $cartCount
        ]);
    }

    // =======================
    //   UPDATE (FORM NORMAL)
    // =======================
    public function update(Request $request, $id)
    {
        $item = Cart::where('user_id', Auth::id())->findOrFail($id);

        if ($request->action === 'plus') {
            $item->quantity += 1;
        } elseif ($request->action === 'minus') {
            if ($item->quantity > 1) {
                $item->quantity -= 1;
            } else {
                $item->delete();
                return back()->with('success', 'Item dihapus dari keranjang');
            }
        }

        $item->save();
        return back()->with('success', 'Keranjang diperbarui');
    }

    // =======================
    //   UPDATE CATATAN
    // =======================
    public function updateNote(Request $request, $id)
    {
        $request->validate(['note' => 'nullable|string']);

        $item = Cart::where('user_id', Auth::id())->findOrFail($id);
        $item->note = $request->note;
        $item->save();

        return back()->with('success', 'Catatan disimpan!');
    }

    // =======================
    //   HAPUS ITEM
    // =======================
    public function delete($id)
    {
        $item = Cart::where('user_id', Auth::id())->findOrFail($id);
        $item->delete();

        return back()->with('success', 'Item berhasil dihapus!');
    }

    // =======================
    //   HALAMAN CHECKOUT
    // =======================
    public function checkout()
    {
        $cartItems = Cart::where('user_id', Auth::id())->get();

        if ($cartItems->isEmpty()) {
            return back()->with('error', 'Keranjang masih kosong!');
        }

        return view('cart.checkout', compact('cartItems'));
    }
}
