@extends('components.admin-layout')

@section('title', ($item->exists ? 'Edit ' : 'Tambah ') . $label)

@section('content')
<div class="mx-auto max-w-4xl px-4 py-8">
    <div class="mb-6 flex items-center justify-between gap-4">
        <div>
            <p class="text-sm font-bold uppercase tracking-wider text-red-700">{{ $label }}</p>
            <h1 class="mt-1 text-3xl font-bold text-slate-900">{{ $item->exists ? 'Edit Konten' : 'Tambah Konten' }}</h1>
        </div>
        <a href="{{ route('admin.showcase.index', $type) }}" class="rounded-lg border border-slate-300 px-4 py-2 font-semibold text-slate-700 hover:bg-slate-50">Kembali</a>
    </div>
    @if($errors->any())
        <div class="mb-5 rounded-lg border border-red-200 bg-red-50 p-4 text-sm text-red-800">
            @foreach($errors->all() as $error)<p>{{ $error }}</p>@endforeach
        </div>
    @endif
    <form method="POST" action="{{ $item->exists ? route('admin.showcase.update', [$type, $item]) : route('admin.showcase.store', $type) }}" class="space-y-5 rounded-2xl border border-slate-200 bg-white p-6 shadow-sm">
        @csrf
        @if($item->exists) @method('PUT') @endif
        <div class="grid gap-5 md:grid-cols-2">
            <div>
                <label for="title" class="mb-2 block text-sm font-semibold text-slate-700">Nama konten *</label>
                <input id="title" name="title" required maxlength="180" value="{{ old('title', $item->title) }}" class="w-full rounded-lg border border-slate-300 px-4 py-3">
            </div>
            <div>
                <label for="category" class="mb-2 block text-sm font-semibold text-slate-700">Kategori</label>
                <input id="category" name="category" maxlength="100" value="{{ old('category', $item->category) }}" class="w-full rounded-lg border border-slate-300 px-4 py-3">
            </div>
            <div>
                <label for="price" class="mb-2 block text-sm font-semibold text-slate-700">Harga / estimasi</label>
                <input id="price" name="price" maxlength="120" value="{{ old('price', $item->price) }}" placeholder="Contoh: Mulai Rp 500.000" class="w-full rounded-lg border border-slate-300 px-4 py-3">
            </div>
            <div>
                <label for="slug" class="mb-2 block text-sm font-semibold text-slate-700">Slug (opsional)</label>
                <input id="slug" name="slug" maxlength="190" value="{{ old('slug', $item->slug) }}" class="w-full rounded-lg border border-slate-300 px-4 py-3">
            </div>
        </div>
        <div>
            <label for="description" class="mb-2 block text-sm font-semibold text-slate-700">Deskripsi *</label>
            <textarea id="description" name="description" required rows="4" class="w-full rounded-lg border border-slate-300 px-4 py-3">{{ old('description', $item->description) }}</textarea>
        </div>
        <div>
            <label for="body" class="mb-2 block text-sm font-semibold text-slate-700">Isi tutorial / artikel lengkap</label>
            <textarea id="body" name="body" rows="8" class="w-full rounded-lg border border-slate-300 px-4 py-3">{{ old('body', $item->body) }}</textarea>
        </div>
        <div class="grid gap-5 md:grid-cols-2">
            <div>
                <label for="features" class="mb-2 block text-sm font-semibold text-slate-700">Fitur (satu per baris)</label>
                <textarea id="features" name="features" rows="4" class="w-full rounded-lg border border-slate-300 px-4 py-3">{{ old('features', implode("\n", $item->features ?? [])) }}</textarea>
            </div>
            <div>
                <label for="technologies" class="mb-2 block text-sm font-semibold text-slate-700">Teknologi (pisahkan koma/baris)</label>
                <textarea id="technologies" name="technologies" rows="4" class="w-full rounded-lg border border-slate-300 px-4 py-3">{{ old('technologies', implode("\n", $item->technologies ?? [])) }}</textarea>
            </div>
            <div>
                <label for="image_url" class="mb-2 block text-sm font-semibold text-slate-700">URL gambar preview</label>
                <input id="image_url" type="url" name="image_url" value="{{ old('image_url', $item->image_url) }}" class="w-full rounded-lg border border-slate-300 px-4 py-3">
            </div>
            <div>
                <label for="demo_url" class="mb-2 block text-sm font-semibold text-slate-700">URL demo</label>
                <input id="demo_url" type="url" name="demo_url" value="{{ old('demo_url', $item->demo_url) }}" class="w-full rounded-lg border border-slate-300 px-4 py-3">
            </div>
            <div>
                <label for="read_minutes" class="mb-2 block text-sm font-semibold text-slate-700">Estimasi waktu baca (menit)</label>
                <input id="read_minutes" type="number" min="1" max="120" name="read_minutes" value="{{ old('read_minutes', $item->read_minutes) }}" class="w-full rounded-lg border border-slate-300 px-4 py-3">
            </div>
        </div>
        <div class="flex flex-wrap items-center justify-between gap-4 border-t border-slate-100 pt-5">
            <label class="inline-flex items-center gap-2 text-sm font-semibold text-slate-700"><input type="checkbox" name="is_published" value="1" @checked(old('is_published', $item->is_published ?? true))> Tampilkan di website publik</label>
            <div class="flex items-center gap-3">
                <label for="sort_order" class="text-sm font-semibold text-slate-700">Urutan</label>
                <input id="sort_order" type="number" min="0" name="sort_order" value="{{ old('sort_order', $item->sort_order ?? 0) }}" class="w-24 rounded-lg border border-slate-300 px-3 py-2">
                <button class="rounded-lg bg-red-700 px-5 py-3 font-semibold text-white hover:bg-red-800">Simpan</button>
            </div>
        </div>
    </form>
</div>
@endsection
