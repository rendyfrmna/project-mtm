<?php
namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\Menu;
use Illuminate\Http\Request;

class CartController extends Controller
{
    public function index()
    {
        $cart  = session()->get('cart', []);
        $total = collect($cart)->sum(fn($i) => $i['subtotal']);
        return view('user.cart.index', compact('cart','total'));
    }

    public function add(Request $request)
    {
        $request->validate([
            'menu_id' => 'required|exists:menus,id',
            'jumlah'  => 'required|integer|min:1|max:20',
        ]);

        $menu = Menu::findOrFail($request->menu_id);
        $cart = session()->get('cart', []);
        $key  = 'menu_'.$menu->id;

        if (isset($cart[$key])) {
            $cart[$key]['jumlah']  += $request->jumlah;
            $cart[$key]['subtotal'] = $cart[$key]['jumlah'] * $cart[$key]['harga'];
        } else {
            $cart[$key] = [
                'menu_id'    => $menu->id,
                'nama_menu'  => $menu->nama_menu,
                'harga'      => $menu->harga,
                'gambar_url' => $menu->gambar_url,
                'jumlah'     => $request->jumlah,
                'subtotal'   => $menu->harga * $request->jumlah,
            ];
        }

        session()->put('cart', $cart);
        return redirect()->route('user.cart')
                         ->with('success', '"'.$menu->nama_menu.'" ditambahkan ke keranjang!');
    }

    public function update(Request $request)
    {
        $request->validate(['menu_id'=>'required','jumlah'=>'required|integer|min:1|max:20']);
        $cart = session()->get('cart', []);
        $key  = 'menu_'.$request->menu_id;
        if (isset($cart[$key])) {
            $cart[$key]['jumlah']  = $request->jumlah;
            $cart[$key]['subtotal'] = $cart[$key]['harga'] * $request->jumlah;
            session()->put('cart', $cart);
        }
        return redirect()->route('user.cart')->with('success','Keranjang diperbarui.');
    }

    public function remove(Request $request)
    {
        $request->validate(['menu_id'=>'required']);
        $cart = session()->get('cart', []);
        unset($cart['menu_'.$request->menu_id]);
        session()->put('cart', $cart);
        return redirect()->route('user.cart')->with('success','Item dihapus.');
    }

    public function clear()
    {
        session()->forget('cart');
        return redirect()->route('user.cart')->with('success','Keranjang dikosongkan.');
    }
}