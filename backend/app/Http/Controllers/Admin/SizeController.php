<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Size;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class SizeController extends Controller
{
    public function index(Request $request): View
    {
        $sizes = Size::query()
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

        return view('admin.sizes.index', ['sizes' => $sizes]);
    }

    public function create(): View
    {
        return view('admin.sizes.form', [
            'size' => new Size([
                'sort_order' => (int) Size::query()->max('sort_order') + 1,
            ]),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $size = Size::query()->create($this->validated($request));

        return redirect()
            ->route('admin.sizes.index')
            ->with('status', "Size \"{$size->name}\" created.");
    }

    public function edit(Size $size): View
    {
        return view('admin.sizes.form', ['size' => $size]);
    }

    public function update(Request $request, Size $size): RedirectResponse
    {
        $size->update($this->validated($request, $size));

        return redirect()
            ->route('admin.sizes.index')
            ->with('status', "Size \"{$size->name}\" updated.");
    }

    public function destroy(Size $size): RedirectResponse
    {
        // Only the product-size links are removed, products stay safe.
        $size->products()->detach();
        $size->delete();

        return redirect()
            ->route('admin.sizes.index')
            ->with('status', 'Size deleted.');
    }

    /**
     * @return array{name: string, slug: string, sort_order: int}
     */
    private function validated(Request $request, ?Size $size = null): array
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'slug' => [
                'nullable',
                'string',
                'max:255',
                Rule::unique('sizes', 'slug')->ignore($size?->id),
            ],
            'sort_order' => ['nullable', 'integer', 'min:0'],
        ]);

        $slug = ($data['slug'] ?? null) ?: Str::slug($data['name']);
        $base = $slug;
        $n = 2;
        while (
            Size::query()
                ->where('slug', $slug)
                ->when($size, fn ($q) => $q->where('id', '!=', $size->id))
                ->exists()
        ) {
            $slug = $base.'-'.$n;
            $n++;
        }

        return [
            'name' => $data['name'],
            'slug' => $slug,
            'sort_order' => $data['sort_order'] ?? 0,
        ];
    }
}
