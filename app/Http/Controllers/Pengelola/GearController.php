<?php

namespace App\Http\Controllers\Pengelola;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreGearRequest;
use App\Http\Requests\UpdateGearRequest;
use App\Models\Gear;
use Illuminate\Http\Request;

class GearController extends Controller
{
    public function index(Request $request)
    {
        $categories = Gear::select('category')->distinct()->orderBy('category')->pluck('category');

        $gears = Gear::query()
            ->when($request->q, fn ($q, $v) => $q->whereRaw('LOWER(name) LIKE ?', ['%' . strtolower($v) . '%']))
            ->when($request->category, fn ($q, $v) => $q->where('category', $v))
            ->orderBy('name')
            ->paginate(10)
            ->withQueryString();

        return view('pengelola.gears.index', compact('gears', 'categories'));
    }

    public function create()
    {
        return view('pengelola.gears.create');
    }

    public function store(StoreGearRequest $request)
    {
        Gear::create($request->validated());
        return redirect()->route('pengelola.gears.index')
            ->with('success', 'Alat berhasil ditambahkan.');
    }

    public function show(Gear $gear)
    {
        return view('pengelola.gears.show', compact('gear'));
    }

    public function edit(Gear $gear)
    {
        return view('pengelola.gears.edit', compact('gear'));
    }

    public function update(UpdateGearRequest $request, Gear $gear)
    {
        $gear->update($request->validated());
        return redirect()->route('pengelola.gears.index')
            ->with('success', 'Data alat berhasil diperbarui.');
    }

    public function destroy(Gear $gear)
    {
        if ($gear->rentalItems()->exists()) {
            return back()->with('error', 'Alat tidak bisa dihapus karena pernah disewa.');
        }

        $gear->delete();
        return redirect()->route('pengelola.gears.index')
            ->with('success', 'Alat berhasil dihapus.');
    }
}
