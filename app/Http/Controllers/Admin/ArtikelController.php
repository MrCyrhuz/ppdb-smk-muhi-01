<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Article;
use Illuminate\Http\Request;

class ArtikelController extends Controller
{
    public function index(Request $request)
    {
        $q = trim((string) $request->get('q'));
        $kategori = $request->get('kategori');

        $articles = Article::query()
            ->when($q !== '', fn ($b) => $b->where(fn ($w) => $w
                ->where('title', 'like', "%{$q}%")
                ->orWhere('excerpt', 'like', "%{$q}%")))
            ->when($kategori, fn ($b) => $b->where('category', $kategori))
            ->orderByDesc('published_at')
            ->orderByDesc('id')
            ->paginate(15)
            ->withQueryString();

        return view('admin.artikel.index', [
            'articles'   => $articles,
            'categories' => Article::CATEGORIES,
            'q'          => $q,
            'kategori'   => $kategori,
        ]);
    }

    public function create()
    {
        return view('admin.artikel.form', [
            'article'    => new Article(['tone' => 'teal', 'is_published' => true, 'published_at' => now()]),
            'categories' => Article::CATEGORIES,
            'tones'      => Article::TONES,
        ]);
    }

    public function store(Request $request)
    {
        $data = $this->validateData($request);
        $data['slug']  = Article::makeSlug($data['title']);
        $data['image'] = Article::storeImage($request->file('image'), 'artikel');

        Article::create($data);

        return redirect()->route('admin.artikel.index')
            ->with('success', 'Artikel “' . $data['title'] . '” berhasil ditambahkan.');
    }

    public function edit(Article $artikel)
    {
        return view('admin.artikel.form', [
            'article'    => $artikel,
            'categories' => Article::CATEGORIES,
            'tones'      => Article::TONES,
        ]);
    }

    public function update(Request $request, Article $artikel)
    {
        $data = $this->validateData($request);

        // slug hanya dibuat ulang bila judul berubah
        if ($artikel->title !== $data['title']) {
            $data['slug'] = Article::makeSlug($data['title'], $artikel->id);
        }

        // hapus gambar bila diminta
        if ($request->boolean('remove_image')) {
            Article::deleteImage($artikel->image);
            $data['image'] = null;
        } elseif ($request->hasFile('image')) {
            $data['image'] = Article::storeImage($request->file('image'), 'artikel', $artikel->image);
        }

        $artikel->update($data);

        return redirect()->route('admin.artikel.index')
            ->with('success', 'Artikel “' . $artikel->title . '” berhasil diperbarui.');
    }

    public function destroy(Article $artikel)
    {
        $title = $artikel->title;
        $artikel->delete();

        return redirect()->route('admin.artikel.index')
            ->with('success', 'Artikel “' . $title . '” berhasil dihapus.');
    }

    /** Validasi terpusat untuk store & update */
    private function validateData(Request $request): array
    {
        $v = $request->validate([
            'title'        => ['required', 'string', 'max:180'],
            'category'     => ['required', 'string', 'max:60'],
            'excerpt'      => ['nullable', 'string', 'max:400'],
            'image'        => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:4096'],
            'body'         => ['nullable', 'string'],
            'tone'         => ['required', 'in:teal,green,blue'],
            'published_at' => ['nullable', 'date'],
            'is_published' => ['nullable', 'boolean'],
            'is_featured'  => ['nullable', 'boolean'],
        ], [
            'title.required'    => 'Judul artikel wajib diisi.',
            'image.image'       => 'Berkas sampul harus berupa gambar.',
            'image.mimes'       => 'Format gambar harus JPG, PNG, atau WebP.',
            'image.max'         => 'Ukuran gambar maksimal 4 MB.',
            'category.required' => 'Kategori wajib dipilih.',
            'tone.required'     => 'Warna kartu wajib dipilih.',
        ]);

        $v['is_published'] = $request->boolean('is_published');
        $v['is_featured']  = $request->boolean('is_featured');
        $v['published_at'] = $v['published_at'] ?? now()->toDateString();

        return $v;
    }
}
