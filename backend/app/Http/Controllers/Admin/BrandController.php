<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Brand;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class BrandController extends Controller
{
    public function index(Request $request): View
    {
        $brands = Brand::query()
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

        return view('admin.brands.index', ['brands' => $brands]);
    }

    public function create(): View
    {
        return view('admin.brands.form', [
            'brand' => new Brand([
                'sort_order' => (int) Brand::query()->max('sort_order') + 1,
            ]),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $brand = Brand::query()->create($this->validated($request));

        return redirect()
            ->route('admin.brands.index')
            ->with('status', "Brand \"{$brand->name}\" created.");
    }

    public function edit(Brand $brand): View
    {
        return view('admin.brands.form', ['brand' => $brand]);
    }

    public function update(Request $request, Brand $brand): RedirectResponse
    {
        $brand->update($this->validated($request, $brand));

        return redirect()
            ->route('admin.brands.index')
            ->with('status', "Brand \"{$brand->name}\" updated.");
    }

    public function destroy(Brand $brand): RedirectResponse
    {
        // products.brand_id is set to null automatically, products stay safe.
        $brand->delete();

        return redirect()
            ->route('admin.brands.index')
            ->with('status', 'Brand deleted. Products that used it now have no brand.');
    }

    /**
     * @return array{name: string, slug: string, sort_order: int}
     */
    private function validated(Request $request, ?Brand $brand = null): array
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'slug' => [
                'nullable',
                'string',
                'max:255',
                Rule::unique('brands', 'slug')->ignore($brand?->id),
            ],
            'sort_order' => ['nullable', 'integer', 'min:0'],
        ]);

        $slug = ($data['slug'] ?? null) ?: Str::slug($data['name']);
        $base = $slug;
        $n = 2;
        while (
            Brand::query()
                ->where('slug', $slug)
                ->when($brand, fn ($q) => $q->where('id', '!=', $brand->id))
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
