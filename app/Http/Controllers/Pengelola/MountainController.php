<?php

namespace App\Http\Controllers\Pengelola;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreMountainRequest;
use App\Http\Requests\UpdateMountainRequest;
use App\Models\Mountain;
use Illuminate\Http\Request;

class MountainController extends Controller
{
    public function index(Request $request)
    {
        $mountains = Mountain::query()
            ->when($request->q, fn ($q, $v) => $q->whereRaw('LOWER(name) LIKE ?', ['%' . strtolower($v) . '%']))
            ->orderBy('name')
            ->paginate(10)
            ->withQueryString();

        return view('pengelola.mountains.index', compact('mountains'));
    }

    public function create()
    {
        return view('pengelola.mountains.create');
    }

    public function store(StoreMountainRequest $request)
    {
        Mountain::create($request->validated());
        return redirect()->route('pengelola.mountains.index')
            ->with('success', 'Gunung berhasil ditambahkan.');
    }

    public function show(Mountain $mountain)
    {
        return view('pengelola.mountains.show', compact('mountain'));
    }

    public function edit(Mountain $mountain)
    {
        return view('pengelola.mountains.edit', compact('mountain'));
    }

    public function update(UpdateMountainRequest $request, Mountain $mountain)
    {
        $mountain->update($request->validated());
        return redirect()->route('pengelola.mountains.index')
            ->with('success', 'Data gunung berhasil diperbarui.');
    }

    public function destroy(Mountain $mountain)
    {
        if ($mountain->trips()->exists()) {
            return back()->with('error', 'Gunung tidak bisa dihapus karena masih memiliki trip.');
        }

        $mountain->delete();
        return redirect()->route('pengelola.mountains.index')
            ->with('success', 'Gunung berhasil dihapus.');
    }
}
