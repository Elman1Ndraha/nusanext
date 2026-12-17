@extends('components.admin-layout')

@section('title', 'Kelola ' . $label)

@section('content')
<div class="mx-auto max-w-7xl px-4 py-8">
    <div class="mb-6 flex flex-wrap items-end justify-between gap-4">
        <div>
            <p class="text-sm font-bold uppercase tracking-wider text-red-700">Manajemen Konten</p>
            <h1 class="mt-1 text-3xl font-bold text-slate-900">{{ $label }}</h1>
        </div>
        <div class="flex gap-3">
            <a href="{{ route('admin.dashboard') }}" class="rounded-lg border border-slate-300 px-4 py-2 font-semibold text-slate-700 hover:bg-slate-50">Dashboard</a>
            <a href="{{ route('admin.showcase.create', $type) }}" class="rounded-lg bg-red-700 px-4 py-2 font-semibold text-white hover:bg-red-800">Tambah konten</a>
        </div>
    </div>
    @if(session('success'))
        <div class="mb-5 rounded-lg border border-green-200 bg-green-50 p-4 text-sm text-green-800">{{ session('success') }}</div>
    @endif
    <div class="overflow-hidden rounded-xl border border-slate-200 bg-white shadow-sm">
        <div class="overflow-x-auto">
            <table class="w-full text-left text-sm">
                <thead class="bg-slate-50 text-xs uppercase text-slate-500">
                    <tr><th class="px-5 py-3">Nama</th><th class="px-5 py-3">Kategori</th><th class="px-5 py-3">Harga</th><th class="px-5 py-3">Status</th><th class="px-5 py-3">Aksi</th></tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse($items as $item)
                        <tr>
                            <td class="px-5 py-4 font-semibold text-slate-900">{{ $item->title }}</td>
                            <td class="px-5 py-4 text-slate-600">{{ $item->category ?: '—' }}</td>
                            <td class="px-5 py-4 text-slate-600">{{ $item->price ?: '—' }}</td>
                            <td class="px-5 py-4"><span class="rounded-full px-3 py-1 text-xs font-semibold {{ $item->is_published ? 'bg-green-50 text-green-700' : 'bg-slate-100 text-slate-600' }}">{{ $item->is_published ? 'Publik' : 'Draft' }}</span></td>
                            <td class="px-5 py-4">
                                <div class="flex items-center gap-3">
                                    <a href="{{ route('admin.showcase.edit', [$type, $item]) }}" class="font-semibold text-blue-700 hover:underline">Edit</a>
                                    <form action="{{ route('admin.showcase.destroy', [$type, $item]) }}" method="POST" onsubmit="return confirm('Hapus konten ini?')">
                                        @csrf @method('DELETE')
                                        <button class="font-semibold text-red-700 hover:underline">Hapus</button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="5" class="px-5 py-10 text-center text-slate-500">Belum ada konten. Tambahkan konten baru untuk mulai mengelola bagian ini.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="border-t border-slate-100 p-4">{{ $items->links() }}</div>
    </div>
</div>
@endsection
