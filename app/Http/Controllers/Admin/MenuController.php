<?php
namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Menu;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class MenuController extends Controller
{
    public function index(Request $request)
    {
        $query = Menu::query();
        if ($request->filled('kategori')) $query->where('kategori', $request->kategori);
        if ($request->filled('search'))   $query->where('nama_menu','like','%'.$request->search.'%');
        $menus = $query->latest()->paginate(10)->withQueryString();
        return view('admin.menu.index', compact('menus'));
    }

    public function create()
    {
        return view('admin.menu.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama_menu' => 'required|string|max:150',
            'harga'     => 'required|numeric|min:0',
            'kategori'  => 'required|in:makanan,minuman,snack',
            'gambar'    => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
        ]);

        $data = $request->except('gambar');
        $data['is_available'] = $request->boolean('is_available', true);

        if ($request->hasFile('gambar')) {
            $data['gambar'] = $request->file('gambar')->store('menu','public');
        }

        Menu::create($data);
        return redirect()->route('admin.menu.index')
                         ->with('success', 'Menu berhasil ditambahkan!');
    }

    public function edit(Menu $menu)
    {
        return view('admin.menu.edit', compact('menu'));
    }

    public function update(Request $request, Menu $menu)
    {
        $request->validate([
            'nama_menu' => 'required|string|max:150',
            'harga'     => 'required|numeric|min:0',
            'kategori'  => 'required|in:makanan,minuman,snack',
            'gambar'    => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
        ]);

        $data = $request->except('gambar');
        $data['is_available'] = $request->boolean('is_available', false);

        if ($request->hasFile('gambar')) {
            if ($menu->gambar) Storage::disk('public')->delete($menu->gambar);
            $data['gambar'] = $request->file('gambar')->store('menu','public');
        }

        $menu->update($data);
        return redirect()->route('admin.menu.index')
                         ->with('success', 'Menu berhasil diperbarui!');
    }

    public function destroy(Menu $menu)
    {
        if ($menu->gambar) Storage::disk('public')->delete($menu->gambar);
        $nama = $menu->nama_menu;
        $menu->delete();
        return redirect()->route('admin.menu.index')
                         ->with('success', 'Menu "'.$nama.'" dihapus.');
    }

    public function toggleAvailable(Menu $menu)
    {
        $menu->update(['is_available' => !$menu->is_available]);
        $s = $menu->is_available ? 'tersedia' : 'tidak tersedia';
        return back()->with('success', "Menu sekarang $s.");
    }
}