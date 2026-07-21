<?php

namespace App\Http\Controllers;

use App\Http\Requests\StorePergerakanRequest;
use App\Models\Kapal;
use App\Models\PergerakanKapal;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;

class PergerakanController extends Controller
{
    public function index(Request $request)
    {
        $search = $request->input('search');
        $tanggal = $request->input('tanggal');

        $pergerakans = PergerakanKapal::with('kapal', 'user', 'tkKapal')
            ->when($search, function ($query, $search) {
                return $query->whereHas('kapal', function ($q) use ($search) {
                    $q->where('nama_kapal', 'like', "%{$search}%")
                        ->orWhere('callsign', 'like', "%{$search}%");
                });
            })
            ->when($tanggal, function ($query, $tanggal) {
                return $query->whereDate('waktu_kejadian', $tanggal);
            })
            ->orderBy('waktu_kejadian', 'desc')
            ->paginate(20);

        return view('pergerakan.index', compact('pergerakans', 'search', 'tanggal'));
    }

    public function create()
    {
        $kapals = Kapal::orderBy('nama_kapal')->get();
        $tkKapals = Kapal::where('jenis_kapal', 'TKG')->orderBy('nama_kapal')->get();

        return view('pergerakan.create', compact('kapals', 'tkKapals'));
    }

    public function store(StorePergerakanRequest $request)
    {
        try {
            $data = $request->validated();
            $data['user_id'] = Auth::id();

            PergerakanKapal::create($data);

            return redirect()->route('pergerakan.index')
                ->with('success', 'Pergerakan kapal berhasil dicatat.');
        } catch (\Exception $e) {
            Log::error('Gagal menyimpan pergerakan: ' . $e->getMessage());

            return back()->withInput()
                ->with('error', 'Gagal menyimpan data. Silakan coba lagi.');
        }
    }

    public function show(PergerakanKapal $pergerakan)
    {
        $pergerakan->load('kapal', 'user', 'catatanPergerakans', 'tkKapal');

        return view('pergerakan.show', compact('pergerakan'));
    }
}
