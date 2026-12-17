@extends('components.admin-layout')

@section('title', 'Pesan Konsultasi')

@section('content')
<div class="mx-auto max-w-7xl px-4 py-8">
    <div class="mb-6 flex items-center justify-between gap-4">
        <div><p class="text-sm font-bold uppercase tracking-wider text-red-700">Inbox</p><h1 class="mt-1 text-3xl font-bold text-slate-900">Pesan / Formulir Konsultasi</h1></div>
        <a href="{{ route('admin.dashboard') }}" class="rounded-lg border border-slate-300 px-4 py-2 font-semibold text-slate-700 hover:bg-slate-50">Dashboard</a>
    </div>
    @if(session('success'))<div class="mb-5 rounded-lg border border-green-200 bg-green-50 p-4 text-sm text-green-800">{{ session('success') }}</div>@endif
    <div class="space-y-4">
        @forelse($consultations as $consultation)
            <article class="rounded-xl border border-slate-200 bg-white p-6 shadow-sm">
                <div class="flex flex-wrap items-start justify-between gap-4">
                    <div>
                        <h2 class="text-lg font-bold text-slate-900">{{ $consultation->subject }}</h2>
                        <p class="mt-1 text-sm text-slate-600">{{ $consultation->name }} · @if($consultation->email)<a class="text-blue-700 hover:underline" href="mailto:{{ $consultation->email }}">{{ $consultation->email }}</a>@else Tanpa email @endif · {{ $consultation->phone ?: 'Tanpa nomor telepon' }}</p>
                    </div>
                    <form method="POST" action="{{ route('admin.consultations.update', $consultation) }}" class="flex items-center gap-2">
                        @csrf @method('PATCH')
                        <label for="status-{{ $consultation->id }}" class="sr-only">Status</label>
                        <select id="status-{{ $consultation->id }}" name="status" class="rounded-lg border border-slate-300 px-3 py-2 text-sm">
                            @foreach(['baru' => 'Baru', 'diproses' => 'Diproses', 'selesai' => 'Selesai'] as $value => $label)
                                <option value="{{ $value }}" @selected($consultation->status === $value)>{{ $label }}</option>
                            @endforeach
                        </select>
                        <button class="rounded-lg bg-slate-900 px-3 py-2 text-sm font-semibold text-white">Simpan</button>
                    </form>
                </div>
                <p class="mt-4 whitespace-pre-line text-sm leading-6 text-slate-700">{{ $consultation->message }}</p>
                <p class="mt-4 text-xs text-slate-400">{{ $consultation->created_at->format('d M Y, H:i') }}</p>
            </article>
        @empty
            <div class="rounded-xl border border-dashed border-slate-300 bg-white p-12 text-center text-slate-500">Belum ada konsultasi masuk.</div>
        @endforelse
    </div>
    <div class="mt-6">{{ $consultations->links() }}</div>
</div>
@endsection
