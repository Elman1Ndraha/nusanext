<?php

namespace App\Http\Controllers;

use App\Models\Consultation;
use App\Models\ShowcaseItem;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class AdminShowcaseController extends Controller
{
    private const TYPES = [
        'service' => 'Layanan',
        'website' => 'Katalog Website',
        'portfolio' => 'Portofolio',
        'tutorial' => 'Tutorial Gratis',
        'article' => 'Artikel / Blog',
        'product' => 'Produk Digital',
        'testimonial' => 'Testimoni',
    ];

    public function index(string $type): View
    {
        $this->ensureType($type);

        return view('admin.showcase.index', [
            'type' => $type,
            'label' => self::TYPES[$type],
            'items' => ShowcaseItem::query()->where('type', $type)->latest()->paginate(20),
        ]);
    }

    public function create(string $type): View
    {
        $this->ensureType($type);

        return view('admin.showcase.form', [
            'type' => $type,
            'label' => self::TYPES[$type],
            'item' => new ShowcaseItem(),
        ]);
    }

    public function store(Request $request, string $type): RedirectResponse
    {
        $this->ensureType($type);
        $validated = $this->validated($request);
        $validated['type'] = $type;
        $validated['slug'] = $this->uniqueSlug($validated['slug'] ?? $validated['title']);
        $validated['features'] = $this->splitList($validated['features'] ?? null);
        $validated['technologies'] = $this->splitList($validated['technologies'] ?? null);
        $validated['is_published'] = $request->boolean('is_published');

        ShowcaseItem::create($validated);

        return redirect()->route('admin.showcase.index', $type)->with('success', 'Konten berhasil ditambahkan.');
    }

    public function edit(string $type, ShowcaseItem $item): View
    {
        $this->ensureItemType($type, $item);

        return view('admin.showcase.form', [
            'type' => $type,
            'label' => self::TYPES[$type],
            'item' => $item,
        ]);
    }

    public function update(Request $request, string $type, ShowcaseItem $item): RedirectResponse
    {
        $this->ensureItemType($type, $item);
        $validated = $this->validated($request, $item);
        $validated['slug'] = $this->uniqueSlug($validated['slug'] ?? $validated['title'], $item->id);
        $validated['features'] = $this->splitList($validated['features'] ?? null);
        $validated['technologies'] = $this->splitList($validated['technologies'] ?? null);
        $validated['is_published'] = $request->boolean('is_published');
        $item->update($validated);

        return redirect()->route('admin.showcase.index', $type)->with('success', 'Konten berhasil diperbarui.');
    }

    public function destroy(string $type, ShowcaseItem $item): RedirectResponse
    {
        $this->ensureItemType($type, $item);
        $item->delete();

        return redirect()->route('admin.showcase.index', $type)->with('success', 'Konten berhasil dihapus.');
    }

    public function consultations(): View
    {
        return view('admin.consultations', [
            'consultations' => Consultation::query()->latest()->paginate(25),
        ]);
    }

    public function updateConsultation(Request $request, Consultation $consultation): RedirectResponse
    {
        $validated = $request->validate(['status' => ['required', Rule::in(['baru', 'diproses', 'selesai'])]]);
        $consultation->update($validated);

        return back()->with('success', 'Status konsultasi berhasil diperbarui.');
    }

    private function validated(Request $request, ?ShowcaseItem $item = null): array
    {
        return $request->validate([
            'title' => ['required', 'string', 'max:180'],
            'slug' => ['nullable', 'string', 'max:190', Rule::unique('showcase_items', 'slug')->ignore($item?->id)],
            'category' => ['nullable', 'string', 'max:100'],
            'description' => ['required', 'string', 'max:5000'],
            'body' => ['nullable', 'string', 'max:20000'],
            'price' => ['nullable', 'string', 'max:120'],
            'features' => ['nullable', 'string', 'max:2000'],
            'technologies' => ['nullable', 'string', 'max:500'],
            'read_minutes' => ['nullable', 'integer', 'min:1', 'max:120'],
            'demo_url' => ['nullable', 'url', 'max:2048'],
            'image_url' => ['nullable', 'url', 'max:2048'],
            'sort_order' => ['nullable', 'integer', 'min:0'],
        ]);
    }

    private function ensureType(string $type): void
    {
        abort_unless(isset(self::TYPES[$type]), 404);
    }

    private function ensureItemType(string $type, ShowcaseItem $item): void
    {
        $this->ensureType($type);
        abort_unless($item->type === $type, 404);
    }

    private function uniqueSlug(string $value, ?int $ignoreId = null): string
    {
        $base = Str::slug($value) ?: 'konten';
        $slug = $base;
        $suffix = 2;

        while (ShowcaseItem::query()->where('slug', $slug)->when($ignoreId, fn ($query) => $query->whereKeyNot($ignoreId))->exists()) {
            $slug = $base . '-' . $suffix++;
        }

        return $slug;
    }

    private function splitList(?string $value): array
    {
        return collect(preg_split('/[\r\n,]+/', $value ?? ''))
            ->map(fn (string $item) => trim($item))
            ->filter()
            ->values()
            ->all();
    }
}
