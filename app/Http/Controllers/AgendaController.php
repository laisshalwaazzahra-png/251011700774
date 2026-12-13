<?php
namespace App\Http\Controllers;

use App\Models\Agenda;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class AgendaController extends Controller
{
    public function home(Request $request)
    {
        $cari = $request->string('cari')->toString();
        $agendas = Agenda::when($cari, fn ($q) => $q->where(fn ($w) => $w
                ->where('nama_kegiatan', 'like', "%$cari%")
                ->orWhere('lokasi', 'like', "%$cari%")
                ->orWhere('penyelenggara', 'like', "%$cari%")))
            ->orderBy('tanggal_kegiatan')->paginate(9)->withQueryString();
        return view('home', compact('agendas', 'cari'));
    }

    public function index() { return view('agenda.index', ['agendas' => Agenda::latest()->get()]); }
    public function create() { return view('agenda.form', ['agenda' => new Agenda]); }
    public function show(Agenda $agenda) { return view('agenda.show', compact('agenda')); }
    public function edit(Agenda $agenda) { return view('agenda.form', compact('agenda')); }

    public function store(Request $request)
    {
        $data = $this->check($request, true);
        $data['gambar'] = $request->file('gambar')->store('agenda', 'public');
        Agenda::create($data);
        return redirect()->route('agenda.index')->with('success', 'Agenda berhasil ditambahkan.');
    }

    public function update(Request $request, Agenda $agenda)
    {
        $data = $this->check($request, false);
        if ($request->hasFile('gambar')) {
            Storage::disk('public')->delete($agenda->gambar);
            $data['gambar'] = $request->file('gambar')->store('agenda', 'public');
        }
        $agenda->update($data);
        return redirect()->route('agenda.index')->with('success', 'Agenda berhasil diperbarui.');
    }

    public function destroy(Agenda $agenda)
    {
        Storage::disk('public')->delete($agenda->gambar);
        $agenda->delete();
        return redirect()->route('agenda.index')->with('success', 'Agenda berhasil dihapus.');
    }

    public function pdf()
    {
        $agendas = Agenda::orderBy('tanggal_kegiatan')->get();
        return Pdf::loadView('agenda.pdf', compact('agendas'))
            ->setPaper('a4', 'landscape')->download('laporan-agenda.pdf');
    }

    private function check(Request $request, bool $baru): array
    {
        return $request->validate([
            'gambar' => [$baru ? 'required' : 'nullable', 'image', 'mimes:jpg,jpeg,png', 'max:2048'],
            'nama_kegiatan' => 'required|string|max:150',
            'tanggal_kegiatan' => 'required|date',
            'lokasi' => 'required|string|max:150',
            'penyelenggara' => 'required|string|max:100',
        ], [
            'required' => ':attribute wajib diisi.',
            'max' => ':attribute terlalu besar atau panjang.',
            'image' => ':attribute harus berupa gambar.',
            'mimes' => ':attribute harus JPG atau PNG.',
        ]);
    }
}
