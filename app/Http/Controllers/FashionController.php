<?php

namespace App\Http\Controllers;

use App\Models\Fashion;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\File;

class FashionController extends Controller
{
    public function index(Request $request)
    {
        $query = Fashion::latest();

        if ($request->filled('search')) {
            $search = $request->search;

            $query->where(function ($q) use ($search) {
                $q->where('nama_item', 'like', "%{$search}%")
                  ->orWhere('brand', 'like', "%{$search}%")
                  ->orWhere('warna', 'like', "%{$search}%");
            });
        }

        $fashions = $query->paginate(10)->withQueryString();

        return view('admin.fashions.index', compact('fashions'));
    }

    public function create()
    {
        return view('admin.fashions.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'gambar' => 'required|image|mimes:jpg,jpeg,png,webp|max:2048',
            'nama_item' => 'required|string|max:255',
            'ukuran' => 'required|string|max:50',
            'warna' => 'required|string|max:100',
            'brand' => 'required|string|max:100',
        ]);

        $folder = public_path('fashions');
        File::ensureDirectoryExists($folder);

        $file = $request->file('gambar');
        $filename = Str::uuid() . '.' . $file->getClientOriginalExtension();

        $file->move($folder, $filename);

        $validated['gambar'] = 'fashions/' . $filename;

        Fashion::create($validated);

        return redirect()->route('admin.fashions.index')
            ->with('success', 'Fashion berhasil ditambahkan.');
    }

    public function show(Fashion $fashion)
    {
        return view('admin.fashions.show', compact('fashion'));
    }

    public function edit(Fashion $fashion)
    {
        return view('admin.fashions.edit', compact('fashion'));
    }

    public function update(Request $request, Fashion $fashion)
    {
        $validated = $request->validate([
            'gambar' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
            'nama_item' => 'required|string|max:255',
            'ukuran' => 'required|string|max:50',
            'warna' => 'required|string|max:100',
            'brand' => 'required|string|max:100',
        ]);

        if ($request->hasFile('gambar')) {
            $folder = public_path('fashions');
            File::ensureDirectoryExists($folder);

            $file = $request->file('gambar');
            $filename = Str::uuid() . '.' . $file->getClientOriginalExtension();

            $file->move($folder, $filename);

            $oldImage = public_path($fashion->gambar);

            if (File::exists($oldImage)) {
                File::delete($oldImage);
            }

            $validated['gambar'] = 'fashions/' . $filename;
        }

        $fashion->update($validated);

        return redirect()->route('admin.fashions.index')
            ->with('success', 'Data fashion berhasil diperbarui.');
    }

    public function destroy(Fashion $fashion)
    {
        $image = public_path($fashion->gambar);

        if (File::exists($image)) {
            File::delete($image);
        }

        $fashion->delete();

        return redirect()->route('admin.fashions.index')
            ->with('success', 'Data fashion berhasil dihapus.');
    }
}
