<?php

namespace App\Http\Controllers;

use App\Models\Pendaftar;
use Illuminate\Http\Request;

class PendaftaranController extends Controller
{
    public function index()
    {
        return view('welcome');
    }

    public function create()
    {
        $ipk = 3.5; // konstanta IPK otomatis
        return view('daftar', compact('ipk'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'nama' => 'required',
            'email' => 'required|email',
            'no_hp' => 'required|numeric',
            'semester' => 'required|integer|min:1|max:8',
            'beasiswa' => 'nullable',
            'berkas' => 'nullable|file'
        ]);

        $ipk = 3.4; // asumsi IPK tetap

        if ($request->hasFile('berkas')) {
            $validated['berkas'] = $request->file('berkas')->store('berkas', 'public');
        }

        $validated['ipk'] = $ipk;
        $validated['status_ajuan'] = 'Belum diverifikasi';

        Pendaftar::create($validated);

        return redirect()->route('daftar.hasil');
    }

    public function hasil()
    {
        $data = Pendaftar::latest()->get();
        return view('hasil', compact('data'));
    }
}
