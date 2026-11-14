<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Announcement;
use Illuminate\Http\Request;

class PengumumanController extends Controller
{
    public function index(Request $request)
    {
        $q = trim((string) $request->get('q'));

        $announcements = Announcement::query()
            ->when($q !== '', fn ($b) => $b->where(fn ($w) => $w
                ->where('title', 'like', "%{$q}%")
                ->orWhere('excerpt', 'like', "%{$q}%")))
            ->orderByDesc('is_pinned')
            ->orderByDesc('published_at')
            ->orderByDesc('id')
            ->paginate(15)
            ->withQueryString();

        return view('admin.pengumuman.index', [
            'announcements' => $announcements,
            'q'             => $q,
        ]);
    }

    public function create()
    {
        return view('admin.pengumuman.form', [
            'announcement' => new Announcement([
                'tone'         => 'teal',
                'is_published' => true,
                'published_at' => now(),
            ]),
            'categories' => Announcement::CATEGORIES,
            'tones'      => Announcement::TONES,
        ]);
    }

    public function store(Request $request)
    {
        $data = $this->validateData($request);
        $data['slug']  = Announcement::makeSlug($data['title']);
        $data['image'] = Announcement::storeImage($request->file('image'), 'pengumuman');

        Announcement::create($data);

        return redirect()->route('admin.pengumuman.index')
            ->with('success', 'Pengumuman “' . $data['title'] . '” berhasil ditambahkan.');
    }

    public function edit(Announcement $pengumuman)
    {
        return view('admin.pengumuman.form', [
            'announcement' => $pengumuman,
            'categories'   => Announcement::CATEGORIES,
            'tones'        => Announcement::TONES,
        ]);
    }

    public function update(Request $request, Announcement $pengumuman)
    {
        $data = $this->validateData($request);

        if ($pengumuman->title !== $data['title']) {
            $data['slug'] = Announcement::makeSlug($data['title'], $pengumuman->id);
        }

        if ($request->boolean('remove_image')) {
            Announcement::deleteImage($pengumuman->image);
            $data['image'] = null;
        } elseif ($request->hasFile('image')) {
            $data['image'] = Announcement::storeImage($request->file('image'), 'pengumuman', $pengumuman->image);
        }

        $pengumuman->update($data);

        return redirect()->route('admin.pengumuman.index')
            ->with('success', 'Pengumuman “' . $pengumuman->title . '” berhasil diperbarui.');
    }

    public function destroy(Announcement $pengumuman)
    {
        $title = $pengumuman->title;
        $pengumuman->delete();

        return redirect()->route('admin.pengumuman.index')
            ->with('success', 'Pengumuman “' . $title . '” berhasil dihapus.');
    }

    private function validateData(Request $request): array
    {
        $v = $request->validate([
            'title'        => ['required', 'string', 'max:180'],
            'category'     => ['required', 'string', 'max:60'],
            'excerpt'      => ['nullable', 'string', 'max:400'],
            'image'        => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:4096'],
            'body'         => ['nullable', 'string'],
            'tone'         => ['required', 'in:teal,green,blue'],
            'link_url'     => ['nullable', 'url', 'max:255'],
            'published_at' => ['nullable', 'date'],
            'is_published' => ['nullable', 'boolean'],
            'is_pinned'    => ['nullable', 'boolean'],
        ], [
            'title.required'    => 'Judul pengumuman wajib diisi.',
            'category.required' => 'Kategori wajib dipilih.',
            'tone.required'     => 'Warna kartu wajib dipilih.',
            'image.image'       => 'Berkas harus berupa gambar.',
            'image.mimes'       => 'Format gambar harus JPG, PNG, atau WebP.',
            'image.max'         => 'Ukuran gambar maksimal 4 MB.',
            'link_url.url'      => 'Tautan harus berupa URL yang valid (contoh: https://…).',
        ]);

        $v['is_published'] = $request->boolean('is_published');
        $v['is_pinned']    = $request->boolean('is_pinned');
        $v['published_at'] = $v['published_at'] ?? now()->toDateString();

        return $v;
    }
}
