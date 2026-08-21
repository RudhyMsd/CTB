<?php

namespace App\Http\Controllers\Public;

use App\Http\Controllers\Controller;
use App\Models\Agenda;
use App\Models\Berita;
use App\Models\DokumenPpid;
use App\Models\Galeri;
use App\Models\Kelurahan;
use App\Models\Layanan;
use App\Models\PermohonanInfo;
use App\Models\PesanMasuk;
use App\Models\Setting;
use App\Models\SlideBanner;
use App\Models\Pejabat;
use App\Support\ActivityLogger;
use Illuminate\Http\Request;

class PageController extends Controller
{
    public function home()
    {
        $slides = SlideBanner::where('is_active', true)->orderBy('order')->get();
        $services = Layanan::where('status', 'active')->latest()->take(4)->get();
        $berita = Berita::published()->latest()->take(3)->get();
        $bukti = $this->buktiQuery()->take(3)->get();
        $grafikPengaduan = $this->grafikPengaduan();

        return view('pages.home', compact('slides', 'services', 'berita', 'bukti', 'grafikPengaduan'));
    }

    private function grafikPengaduan(): array
    {
        $settings = Setting::allAsArray();
        $tahun = (int) ($settings['stat_tahun'] ?? '') ?: now()->year;

        $masuk = array_fill(0, 12, 0);
        PesanMasuk::query()
            ->whereYear('created_at', $tahun)
            ->selectRaw('MONTH(created_at) as bulan, COUNT(*) as jumlah')
            ->groupBy('bulan')
            ->get()
            ->each(function ($row) use (&$masuk) {
                $masuk[$row->bulan - 1] = (int) $row->jumlah;
            });

        $selesai = array_fill(0, 12, 0);
        PesanMasuk::query()
            ->where('status', 'selesai')
            ->whereYear('updated_at', $tahun)
            ->selectRaw('MONTH(updated_at) as bulan, COUNT(*) as jumlah')
            ->groupBy('bulan')
            ->get()
            ->each(function ($row) use (&$selesai) {
                $selesai[$row->bulan - 1] = (int) $row->jumlah;
            });

        return ['tahun' => $tahun, 'masuk' => $masuk, 'selesai' => $selesai];
    }

    private function buktiQuery()
    {
        return PesanMasuk::whereIn('status', ['selesai', 'diproses'])
            ->where(function ($q) {
                $q->whereNotNull('balasan')->orWhereNotNull('balasan_foto');
            })
            ->latest();
    }

    public function buktiPengaduan()
    {
        $bukti = $this->buktiQuery()->paginate(9);

        return view('pages.bukti-pengaduan', compact('bukti'));
    }

    public function news(Request $request)
    {
        $query = Berita::published()->with('author');

        if ($request->filled('kategori')) {
            $query->where('category', $request->kategori);
        }

        if ($request->filled('q')) {
            $query->where(function ($q) use ($request) {
                $q->where('title', 'like', '%'.$request->q.'%')
                    ->orWhere('excerpt', 'like', '%'.$request->q.'%');
            });
        }

        $items = $query->latest()->get();
        $featured = $items->shift();
        $categories = Berita::published()->pluck('category')->filter()->unique()->values();

        return view('pages.news', compact('items', 'featured', 'categories'));
    }

    public function newsDetail(string $slug)
    {
        $berita = Berita::published()->where('slug', $slug)->firstOrFail();

        return view('pages.news-detail', ['item' => $berita]);
    }

    public function services(Request $request)
    {
        $query = Layanan::where('status', 'active');

        if ($request->filled('q')) {
            $query->where(function ($q) use ($request) {
                $q->where('title', 'like', '%'.$request->q.'%')
                    ->orWhere('description', 'like', '%'.$request->q.'%');
            });
        }

        $layanan = $query->latest()->get();

        return view('pages.services', compact('layanan'));
    }

    public function serviceDetail(string $slug)
    {
        $layanan = Layanan::where('status', 'active')->where('slug', $slug)->firstOrFail();
        $requirements = collect(preg_split('/\r\n|\r|\n/', (string) $layanan->requirements))
            ->filter(fn ($line) => trim($line) !== '')
            ->values();
        $prosedur = collect(preg_split('/\r\n|\r|\n/', (string) $layanan->prosedur))
            ->filter(fn ($line) => trim($line) !== '')
            ->values();

        return view('pages.service-detail', compact('layanan', 'requirements', 'prosedur'));
    }

    public function formulir()
    {
        $formulirs = \App\Models\Formulir::orderBy('title')->get();

        return view('pages.formulir', compact('formulirs'));
    }

    public function about()
    {
        return view('pages.about');
    }

    public function visiMisi()
    {
        return view('pages.visi-misi');
    }

    public function organisasi()
    {
        $pejabats = Pejabat::where('status', 'active')->orderBy('sort_order')->get();

        return view('pages.struktur-organisasi', compact('pejabats'));
    }

    public function kelurahan()
    {
        $kelurahan = Kelurahan::orderBy('name')->get();

        return view('pages.kelurahan', compact('kelurahan'));
    }

    public function ppidProfil()
    {
        return view('pages.ppid-profil');
    }

    public function ppidPermohonan()
    {
        return view('pages.ppid-permohonan');
    }

    public function ppidPermohonanStore(Request $request)
    {
        $data = $request->validate([
            'nama' => ['required', 'string', 'max:191'],
            'nik' => ['required', 'string', 'digits_between:6,16'],
            'telepon' => ['required', 'string', 'max:25'],
            'email' => ['nullable', 'email', 'max:191'],
            'alamat' => ['required', 'string'],
            'rincian' => ['required', 'string'],
        ]);

        $data['kode_tiket'] = PermohonanInfo::generateKodeTiket();
        $permohonan = PermohonanInfo::create($data);

        ActivityLogger::log('create', 'permohonan_info', 'Permohonan informasi baru dari '.($data['nama'] ?? '-').' — kode tiket '.$permohonan->kode_tiket);

        return back()->with('success', $permohonan->kode_tiket);
    }

    public function ppidStatus()
    {
        return view('pages.ppid-status');
    }

    public function ppidStatusCheck(Request $request)
    {
        $request->validate(['kode_tiket' => ['required', 'string', 'max:50']]);

        $permohonan = PermohonanInfo::where('kode_tiket', $request->kode_tiket)->first();

        return view('pages.ppid-status', [
            'permohonan' => $permohonan,
            'kode' => $request->kode_tiket,
            'checked' => true,
        ]);
    }

    public function sp4n()
    {
        return view('pages.sp4n');
    }

    public function ppidDocuments(Request $request)
    {
        $query = DokumenPpid::query();

        if ($request->filled('kategori')) {
            $query->where('category', $request->kategori);
        }

        if ($request->filled('tahun')) {
            $query->where('year', $request->tahun);
        }

        if ($request->filled('q')) {
            $query->where('title', 'like', '%'.$request->q.'%');
        }

        $items = $query->latest()->get();
        $tahunList = DokumenPpid::pluck('year')->filter()->unique()->sortDesc()->values();

        return view('pages.ppid-documents', compact('items', 'tahunList'));
    }

    public function agenda()
    {
        $items = Agenda::where('status', 'published')
            ->whereDate('event_date', '>=', now()->toDateString())
            ->orderBy('event_date')
            ->get();

        return view('pages.agenda', compact('items'));
    }

    public function galeri(Request $request)
    {
        $query = Galeri::query();

        if ($request->filled('kategori')) {
            $query->where('category', $request->kategori);
        }

        $items = $query->latest()->get();
        $categories = Galeri::pluck('category')->filter()->unique()->values();

        return view('pages.galeri', compact('items', 'categories'));
    }

    public function contact()
    {
        return view('pages.contact');
    }

    public function contactStore(Request $request)
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'phone' => ['required', 'string', 'max:20'],
            'email' => ['nullable', 'email'],
            'category' => ['required', 'string', 'in:Administrasi,Infrastruktur,Kebersihan,Keamanan'],
            'subject' => ['required', 'string', 'max:255'],
            'message' => ['required', 'string'],
            'photo' => ['nullable', 'image', 'mimes:jpeg,png,webp,gif', 'max:30720'],
        ]);

        $data['email'] = $request->email ?: null;

        if ($request->hasFile('photo')) {
            $data['photo'] = $request->file('photo')->store('uploads/pesan-masuk', 'public');
        }

        $data['kode_tiket'] = PesanMasuk::generateKodeTiket();
        $pesan = PesanMasuk::create($data);

        ActivityLogger::log('create', 'pesan_masuk', 'Pesan masuk baru: '.$data['subject'].' dari '.($data['name'] ?? '-').' — kode '.$pesan->kode_tiket);

        return redirect()->route('contact')->with('success', 'Pesan Anda telah terkirim. Terima kasih!')->with('kode', $pesan->kode_tiket);
    }

    public function pengaduanStatus(Request $request)
    {
        return view('pages.pengaduan-status', ['kode' => $request->query('kode_tiket')]);
    }

    public function pengaduanStatusCheck(Request $request)
    {
        $request->validate(['kode_tiket' => ['required', 'string', 'max:50']]);

        $pesan = PesanMasuk::where('kode_tiket', $request->kode_tiket)->first();

        return view('pages.pengaduan-status', [
            'pengaduan' => $pesan,
            'kode' => $request->kode_tiket,
            'checked' => true,
        ]);
    }
}