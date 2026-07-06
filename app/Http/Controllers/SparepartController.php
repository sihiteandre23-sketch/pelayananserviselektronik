<?php

namespace App\Http\Controllers;

use App\Models\Sparepart;
use Illuminate\Http\Request;

class SparepartController extends Controller
{
    public function index()
    {
        $spareparts = Sparepart::all();
        return view('admin.spareparts.index', compact('spareparts'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string',
            'price' => 'required|numeric',
            'stock' => 'required|integer',
            'photo' => 'nullable|image|max:2048'
        ]);

        $data = $request->all();
        if ($request->hasFile('photo')) {
            $data['photo_path'] = $request->file('photo')->store('spareparts', 'public');
        }

        Sparepart::create($data);
        return back()->with('success', 'Sparepart berhasil ditambahkan');
    }

    public function update(Request $request, Sparepart $sparepart)
    {
        $request->validate([
            'name' => 'required|string',
            'price' => 'required|numeric',
            'stock' => 'required|integer',
            'photo' => 'nullable|image|max:2048'
        ]);

        $data = $request->all();
        if ($request->hasFile('photo')) {
            $data['photo_path'] = $request->file('photo')->store('spareparts', 'public');
        }

        $sparepart->update($data);
        return back()->with('success', 'Sparepart berhasil diupdate');
    }

    public function destroy(Sparepart $sparepart)
    {
        $sparepart->delete();
        return back()->with('success', 'Sparepart berhasil dihapus');
    }
}
