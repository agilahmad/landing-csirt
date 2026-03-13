<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\PedomanTeknis;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class PedomanTeknisController extends Controller
{
    public function index()
    {
        $pedomanTeknis = PedomanTeknis::latest()->paginate(15);
        return view('pedoman.index', compact('pedomanTeknis'));
    }

    public function create()
    {
        return view('pedoman.create');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'category'  => 'required|string|max:255',
            'platform'  => 'required|string|max:255',
            'icon'      => 'nullable|string',
            'title'     => 'required|string|max:255',
            'file'      => 'required|file|mimes:pdf,doc,docx|max:20480',
        ]);

        $data['file_path'] = $request->file('file')->store('pedoman', 'public');
        unset($data['file']);

        PedomanTeknis::create($data);

        return redirect()->route('admin.pedoman-teknis.index')->with('success', 'Pedoman teknis berhasil ditambahkan.');
    }

    public function edit(PedomanTeknis $pedoman_teknis)
    {
        return view('pedoman.edit', ['pedoman' => $pedoman_teknis]);
    }

    public function update(Request $request, PedomanTeknis $pedoman_teknis)
    {
        $data = $request->validate([
            'category'  => 'required|string|max:255',
            'platform'  => 'required|string|max:255',
            'icon'      => 'nullable|string',
            'title'     => 'required|string|max:255',
            'file'      => 'nullable|file|mimes:pdf,doc,docx|max:20480',
        ]);

        if ($request->hasFile('file')) {
            if ($pedoman_teknis->file_path) {
                Storage::disk('public')->delete($pedoman_teknis->file_path);
            }
            $data['file_path'] = $request->file('file')->store('pedoman', 'public');
        }

        unset($data['file']);
        $pedoman_teknis->update($data);

        return redirect()->route('admin.pedoman-teknis.index')->with('success', 'Pedoman teknis berhasil diperbarui.');
    }

    public function destroy(PedomanTeknis $pedoman_teknis)
    {
        if ($pedoman_teknis->file_path) {
            Storage::disk('public')->delete($pedoman_teknis->file_path);
        }
        $pedoman_teknis->delete();

        return back()->with('success', 'Pedoman teknis berhasil dihapus.');
    }
}
