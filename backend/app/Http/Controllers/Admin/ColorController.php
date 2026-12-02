<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Color;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class ColorController extends Controller
{
    public function index(Request $request): View
    {
        $colors = Color::query()
            ->withCount('products')
            ->when($request->filled('q'), function ($query) use ($request) {
                $q = $request->string('q')->toString();
                $query->where(function ($inner) use ($q) {
                    $inner->where('name', 'like', "%{$q}%")
                        ->orWhere('slug', 'like', "%{$q}%");
                });
            })
            ->orderBy('sort_order')
            ->orderBy('name')
            ->get();

        return view('admin.colors.index', ['colors' => $colors]);
    }

    public function create(): View
    {
        return view('admin.colors.form', [
            'color' => new Color([
                'hex_code' => '#000000',
                'sort_order' => (int) Color::query()->max('sort_order') + 1,
            ]),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $color = Color::query()->create($this->validated($request));

        return redirect()
            ->route('admin.colors.index')
            ->with('status', "Color \"{$color->name}\" created.");
    }

    public function edit(Color $color): View
    {
        return view('admin.colors.form', ['color' => $color]);
    }

    public function update(Request $request, Color $color): RedirectResponse
    {
        $color->update($this->validated($request, $color));

        return redirect()
            ->route('admin.colors.index')
            ->with('status', "Color \"{$color->name}\" updated.");
    }

    public function destroy(Color $color): RedirectResponse
    {
        // Only the product-color links are removed, products stay safe.
        $color->products()->detach();
        $color->delete();

        return redirect()
            ->route('admin.colors.index')
            ->with('status', 'Color deleted.');
    }

    /**
     * @return array{name: string, slug: string, hex_code: string|null, sort_order: int}
     */
    private function validated(Request $request, ?Color $color = null): array
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'slug' => [
                'nullable',
                'string',
                'max:255',
                Rule::unique('colors', 'slug')->ignore($color?->id),
            ],
            'hex_code' => ['nullable', 'string', 'regex:/^#[0-9A-Fa-f]{6}$/'],
            'sort_order' => ['nullable', 'integer', 'min:0'],
        ]);

        $slug = ($data['slug'] ?? null) ?: Str::slug($data['name']);
        $base = $slug;
        $n = 2;
        while (
            Color::query()
                ->where('slug', $slug)
                ->when($color, fn ($q) => $q->where('id', '!=', $color->id))
                ->exists()
        ) {
            $slug = $base.'-'.$n;
            $n++;
        }

        return [
            'name' => $data['name'],
            'slug' => $slug,
            'hex_code' => isset($data['hex_code']) ? strtoupper($data['hex_code']) : null,
            'sort_order' => $data['sort_order'] ?? 0,
        ];
    }
}
