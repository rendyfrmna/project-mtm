<?php
namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\Menu;
use Illuminate\Http\Request;

class MenuController extends Controller
{
    public function index(Request $request)
    {
        $query = Menu::available();
        if ($request->filled('kategori') && $request->kategori !== 'semua') {
            $query->byKategori($request->kategori);
        }
        if ($request->filled('search')) {
            $query->where('nama_menu','like','%'.$request->search.'%');
        }
        $menus    = $query->latest()->paginate(9)->withQueryString();
        $kategori = $request->get('kategori','semua');
        return view('user.menu.index', compact('menus','kategori'));
    }

    public function show(Menu $menu)
    {
        $menuLain = Menu::available()
                        ->where('kategori', $menu->kategori)
                        ->where('id', '!=', $menu->id)
                        ->take(4)->get();
        return view('user.menu.show', compact('menu','menuLain'));
    }
}