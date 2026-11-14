<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\JobVacancy;
use Illuminate\Http\Request;

class BkkController extends Controller
{
    public function index(Request $request)
    {
        $q        = trim((string) $request->get('q'));
        $status   = (string) $request->get('status', 'semua');
        $jenis    = (string) $request->get('jenis', 'semua');

        $vacancies = JobVacancy::query()
            ->when($q !== '', fn ($b) => $b->where(fn ($w) => $w
                ->where('title', 'like', "%{$q}%")
                ->orWhere('company', 'like', "%{$q}%")
                ->orWhere('location', 'like', "%{$q}%")))
            ->when($jenis !== 'semua', fn ($b) => $b->where('job_type', $jenis))
            ->when($status === 'aktif', fn ($b) => $b->aktif())
            ->when($status === 'draf', fn ($b) => $b->where('is_published', false))
            ->when($status === 'tutup', fn ($b) => $b->whereNotNull('deadline')
                ->where('deadline', '<', now()->toDateString()))
            ->orderByDesc('is_pinned')
            ->orderByDesc('published_at')
            ->orderByDesc('id')
            ->paginate(15)
            ->withQueryString();

        return view('admin.bkk.index', [
            'vacancies' => $vacancies,
            'q'         => $q,
            'status'    => $status,
            'jenis'     => $jenis,
            'jobTypes'  => JobVacancy::JOB_TYPES,
        ]);
    }

    public function create()
    {
        return view('admin.bkk.form', [
            'v'          => new JobVacancy([
                'job_type'     => 'Penuh waktu',
                'education'    => 'SMA/SMK',
                'gender'       => 'Semua',
                'is_published' => true,
                'published_at' => now(),
            ]),
            'jobTypes'   => JobVacancy::JOB_TYPES,
            'educations' => JobVacancy::EDUCATIONS,
            'genders'    => JobVacancy::GENDERS,
            'placements' => JobVacancy::PLACEMENTS,
        ]);
    }

    public function store(Request $request)
    {
        $data = $this->validateData($request);

        $data['slug']  = JobVacancy::makeSlug($data['title']);
        $data['image'] = JobVacancy::storeImage($request->file('image'), 'bkk');

        JobVacancy::create($data);

        return redirect()->route('admin.bkk.index')
            ->with('success', 'Lowongan “' . $data['title'] . '” berhasil ditambahkan.');
    }

    public function edit(JobVacancy $bkk)
    {
        return view('admin.bkk.form', [
            'v'          => $bkk,
            'jobTypes'   => JobVacancy::JOB_TYPES,
            'educations' => JobVacancy::EDUCATIONS,
            'genders'    => JobVacancy::GENDERS,
            'placements' => JobVacancy::PLACEMENTS,
        ]);
    }

    public function update(Request $request, JobVacancy $bkk)
    {
        $data = $this->validateData($request);

        if ($bkk->title !== $data['title']) {
            $data['slug'] = JobVacancy::makeSlug($data['title'], $bkk->id);
        }

        if ($request->boolean('remove_image')) {
            JobVacancy::deleteImage($bkk->image);
            $data['image'] = null;
        } elseif ($request->hasFile('image')) {
            $data['image'] = JobVacancy::storeImage($request->file('image'), 'bkk', $bkk->image);
        }

        $bkk->update($data);

        return redirect()->route('admin.bkk.index')
            ->with('success', 'Lowongan “' . $bkk->title . '” berhasil diperbarui.');
    }

    public function destroy(JobVacancy $bkk)
    {
        $title = $bkk->title;
        JobVacancy::deleteImage($bkk->image);
        $bkk->delete();

        return redirect()->route('admin.bkk.index')
            ->with('success', 'Lowongan “' . $title . '” berhasil dihapus.');
    }

    /** Sematkan / lepas semat */
    public function pin(JobVacancy $bkk)
    {
        $bkk->update(['is_pinned' => ! $bkk->is_pinned]);

        return back()->with('success', $bkk->is_pinned
            ? 'Lowongan disematkan di paling atas.'
            : 'Sematkan dilepas.');
    }

    private function validateData(Request $request): array
    {
        $v = $request->validate([
            'title'         => ['required', 'string', 'max:150'],
            'company'       => ['required', 'string', 'max:150'],
            'location'      => ['nullable', 'string', 'max:120'],
            'placement'     => ['nullable', 'string', 'max:60'],
            'job_type'      => ['required', 'in:' . implode(',', JobVacancy::JOB_TYPES)],
            'education'     => ['nullable', 'string', 'max:60'],
            'gender'        => ['nullable', 'string', 'max:30'],
            'age_min'       => ['nullable', 'integer', 'min:15', 'max:70'],
            'age_max'       => ['nullable', 'integer', 'min:15', 'max:70', 'gte:age_min'],
            'slots'         => ['nullable', 'integer', 'min:1', 'max:999'],
            'salary_min'    => ['nullable', 'integer', 'min:0', 'max:999999999'],
            'salary_max'    => ['nullable', 'integer', 'min:0', 'max:999999999', 'gte:salary_min'],
            'salary_note'   => ['nullable', 'string', 'max:80'],
            'description'   => ['nullable', 'string', 'max:5000'],
            'requirements'  => ['nullable', 'string', 'max:5000'],
            'benefits'      => ['nullable', 'string', 'max:5000'],
            'contact_name'  => ['nullable', 'string', 'max:120'],
            'contact_phone' => ['nullable', 'string', 'max:30'],
            'contact_email' => ['nullable', 'email', 'max:120'],
            'apply_url'     => ['nullable', 'url', 'max:255'],
            'image'         => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:4096'],
            'deadline'      => ['nullable', 'date'],
            'published_at'  => ['nullable', 'date'],
            'is_published'  => ['nullable', 'boolean'],
            'is_pinned'     => ['nullable', 'boolean'],
        ], [
            'title.required'       => 'Posisi/judul lowongan wajib diisi.',
            'company.required'     => 'Nama perusahaan wajib diisi.',
            'job_type.required'    => 'Jenis pekerjaan wajib dipilih.',
            'age_max.gte'          => 'Usia maksimal tidak boleh lebih kecil dari usia minimal.',
            'salary_max.gte'       => 'Gaji maksimal tidak boleh lebih kecil dari gaji minimal.',
            'contact_email.email'  => 'Format email tidak valid.',
            'apply_url.url'        => 'Tautan lamaran harus berupa URL lengkap (https://…).',
            'image.image'          => 'Berkas harus berupa gambar.',
            'image.mimes'          => 'Format gambar harus JPG, PNG, atau WebP.',
            'image.max'            => 'Ukuran gambar maksimal 4 MB.',
        ]);

        $v['is_published'] = $request->boolean('is_published');
        $v['is_pinned']    = $request->boolean('is_pinned');
        $v['published_at'] = $v['published_at'] ?? now()->toDateString();

        // buang nilai kosong agar tidak menimpa dengan string kosong
        foreach (['education', 'gender', 'placement', 'salary_note'] as $f) {
            if (($v[$f] ?? '') === '') {
                $v[$f] = null;
            }
        }

        return $v;
    }
}
