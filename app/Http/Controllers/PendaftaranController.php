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
        $ipk = 3.2; // konstanta IPK otomatis
        return view('daftar', compact('ipk'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'nama' => 'required',
            'email' => 'required|email',
            'no_hp' => 'required|numeric',
            'semester' => 'required|integer|min:1|max:8',
            'beasiswa' => 'required',
            'berkas' => 'required|file|max:2048'
        ]);

        // IPK otomatis (tidak dari form)
        $ipk = $request->ipk;

        // VALIDASI
        if ($ipk < 3.0) {
            return back()->with('error', "Maaf, IPK Anda ($ipk) belum memenuhi syarat minimal 3.0");
        }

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
