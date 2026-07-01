<?php

namespace App\Http\Controllers;

use App\Models\Aspirasi;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;
use App\Mail\AspirasiMail;

class AspirasiController extends Controller
{
    public function index()
    {
        return view('aspirasi.form');
    }

    public function verifyNim(Request $request)
    {
        $request->validate(['nim' => 'required|string|max:50']);

        $data = app(\App\Services\SikaduService::class)->verifyByNim($request->nim);

        if (is_null($data)) {
            return response()->json(['valid' => false, 'message' => 'Gagal menghubungi SIKADU.']);
        }

        if (($data['status'] ?? null) === 'success') {
            $nama = $this->extractName($data);

            return response()->json([
                'valid' => true,
                'nama' => $nama,
                'debug' => $data,
            ]);
        }

        return response()->json([
            'valid' => false,
            'message' => $data['message'] ?? 'NIM tidak ditemukan.',
            'debug' => $data,
        ]);
    }

    private function extractName(array $data): ?string
    {
        $candidates = [
            data_get($data, 'data.nama'),
            data_get($data, 'data.name'),
            data_get($data, 'nama'),
            data_get($data, 'name'),
            data_get($data, 'mahasiswa.nama'),
            data_get($data, 'mahasiswa.name'),
        ];

        foreach ($candidates as $value) {
            if (is_string($value) && trim($value) !== '') {
                return $value;
            }
        }

        return null;
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'nama' => 'required|string|max:255',
            'nim' => 'nullable|string|max:50',
            'email' => 'required|email|max:255',
            'kategori' => 'nullable|string|max:100',
            'isi' => 'required|string|max:5000',
        ]);

        $aspirasi = Aspirasi::create($data + ['status' => 'diterima']);

        // Kirim notifikasi ke BEM
        try {
            Mail::to('icoces@unwahas.ac.id')->send(new AspirasiMail($aspirasi));
        } catch (\Throwable $e) {
            // lanjut; notifikasi opsional
        }

        return redirect()->route('aspirasi.sukses', $aspirasi);
    }

    public function sukses(Aspirasi $aspirasi)
    {
        return view('aspirasi.sukses', ['aspirasi' => $aspirasi]);
    }

    public function tracking(Request $request)
    {
        $aspirasi = null;
        if ($request->filled('id') || $request->filled('email')) {
            $aspirasi = Aspirasi::when($request->id, fn($q) => $q->where('id', $request->id))
                ->when($request->email, fn($q) => $q->where('email', $request->email))
                ->first();
        }

        return view('aspirasi.tracking', ['aspirasi' => $aspirasi, 'request' => $request]);
    }

    public function admin(Request $request)
    {
        $query = Aspirasi::query();
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }
        if ($request->filled('q')) {
            $q = $request->q;
            $query->where(function ($query) use ($q) {
                $query->where('nama', 'like', "%$q%")
                    ->orWhere('email', 'like', "%$q%")
                    ->orWhere('isi', 'like', "%$q%");
            });
        }

        $aspirasis = $query->latest()->paginate(20);
        $stats = [
            'total' => Aspirasi::count(),
            'diterima' => Aspirasi::where('status', 'diterima')->count(),
            'diproses' => Aspirasi::where('status', 'diproses')->count(),
            'ditindaklanjuti' => Aspirasi::where('status', 'ditindaklanjuti')->count(),
            'selesai' => Aspirasi::where('status', 'selesai')->count(),
        ];

        return view('aspirasi.admin', compact('aspirasis', 'stats'));
    }

    public function adminUpdate(Request $request, Aspirasi $aspirasi)
    {
        $data = $request->validate([
            'status' => 'required|in:diterima,diproses,ditindaklanjuti,selesai',
            'balasan' => 'nullable|string|max:5000',
        ]);

        $aspirasi->update($data);

        return back()->with('ok', 'Status diperbarui.');
    }
}
