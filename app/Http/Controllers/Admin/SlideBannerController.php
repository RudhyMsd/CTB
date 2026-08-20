<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Controllers\Concerns\UploadsMedia;
use App\Models\SlideBanner;
use App\Support\ActivityLogger;
use Illuminate\Http\Request;

class SlideBannerController extends Controller
{
    use UploadsMedia;

    public function index()
    {
        return view('admin.slide-banner.index', ['items' => SlideBanner::with('author')->orderBy('order')->get()]);
    }

    public function create()
    {
        return view('admin.slide-banner.form', ['item' => null]);
    }

    public function store(Request $request)
    {
        $data = $this->validated($request);
        unset($data['image']);
        $data['image'] = $this->handleMedia($request, 'image', 'uploads/slide-banner', null);
        $data['user_id'] = auth()->id();
        $item = SlideBanner::create($data);
        ActivityLogger::log('create', 'slide_banner', 'Membuat slide banner: '.($item->title ?? 'tanpa judul'));

        return redirect()->route('admin.slide-banner.index')->with('success', 'Slide banner berhasil dibuat.');
    }

    public function show(SlideBanner $slideBanner)
    {
        $this->authorize('view', $slideBanner);
        return view('admin.slide-banner.show', ['item' => $slideBanner]);
    }

    public function edit(SlideBanner $slideBanner)
    {
        $this->authorize('update', $slideBanner);
        return view('admin.slide-banner.form', ['item' => $slideBanner]);
    }

    public function update(Request $request, SlideBanner $slideBanner)
    {
        $this->authorize('update', $slideBanner);
        $data = $this->validated($request);
        unset($data['image']);
        $data['image'] = $this->handleMedia($request, 'image', 'uploads/slide-banner', $slideBanner->image);
        $slideBanner->update($data);
        ActivityLogger::log('update', 'slide_banner', 'Memperbarui slide banner: '.($slideBanner->title ?? 'tanpa judul'));

        return redirect()->route('admin.slide-banner.index')->with('success', 'Slide banner berhasil diperbarui.');
    }

    public function destroy(SlideBanner $slideBanner)
    {
        $this->authorize('delete', $slideBanner);
        ActivityLogger::log('delete', 'slide_banner', 'Menghapus slide banner: '.($slideBanner->title ?? 'tanpa judul'));
        $slideBanner->delete();

        return redirect()->route('admin.slide-banner.index')->with('success', 'Slide banner berhasil dihapus.');
    }

    protected function validated(Request $request): array
    {
        return $request->validate([
            'title' => ['nullable', 'string', 'max:255'],
            'image' => ['nullable', 'image', 'mimes:jpeg,png,webp,gif', 'max:30720'],
            'order' => ['nullable', 'integer', 'min:0'],
            'is_active' => ['nullable', 'boolean'],
        ]);
    }
}