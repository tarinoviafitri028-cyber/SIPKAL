<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreKapalRequest;
use App\Http\Requests\UpdateKapalRequest;
use App\Models\Kapal;
use Illuminate\Http\Request;

class KapalController extends Controller
{
    public function index(Request $request)
    {
        $search = $request->input('search');

        $kapals = Kapal::when($search, function ($query, $search) {
            return $query->where('nama_kapal', 'like', "%{$search}%")
                ->orWhere('callsign', 'like', "%{$search}%")
                ->orWhere('mmsi', 'like', "%{$search}%");
        })->orderBy('nama_kapal')->paginate(20);

        return view('kapal.index', compact('kapals', 'search'));
    }

    public function create()
    {
        return view('kapal.create');
    }

    public function store(StoreKapalRequest $request)
    {
        Kapal::create($request->validated());

        return redirect()->route('kapal.index')
            ->with('success', 'Data kapal berhasil ditambahkan.');
    }

    public function edit(Kapal $kapal)
    {
        return view('kapal.edit', compact('kapal'));
    }

    public function update(UpdateKapalRequest $request, Kapal $kapal)
    {
        $kapal->update($request->validated());

        return redirect()->route('kapal.index')
            ->with('success', 'Data kapal berhasil diperbarui.');
    }

    public function destroy(Kapal $kapal)
    {
        if ($kapal->pergerakanKapals()->exists()) {
            return redirect()->route('kapal.index')
                ->with('error', 'Kapal tidak dapat dihapus karena memiliki riwayat pergerakan.');
        }

        $kapal->delete();

        return redirect()->route('kapal.index')
            ->with('success', 'Data kapal berhasil dihapus.');
    }

    public function search(Request $request)
    {
        $query = $request->input('q');

        $kapals = Kapal::where(function ($q) use ($query) {
            $q->where('nama_kapal', 'like', "%{$query}%")
                ->orWhere('callsign', 'like', "%{$query}%")
                ->orWhere('mmsi', 'like', "%{$query}%");
        })->limit(20)->get();

        return response()->json($kapals);
    }
}
