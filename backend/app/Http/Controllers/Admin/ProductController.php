<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Brand;
use App\Models\Category;
use App\Models\Color;
use App\Models\Product;
use App\Models\Size;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class ProductController extends Controller
{
    public function index(Request $request): View
    {
        $products = Product::query()
            ->with('category')
            ->when($request->filled('q'), function ($query) use ($request) {
                $q = $request->string('q')->toString();
                $query->where(function ($inner) use ($q) {
                    $inner->where('title', 'like', "%{$q}%")
                        ->orWhere('slug', 'like', "%{$q}%")
                        ->orWhere('product_code', 'like', "%{$q}%")
                        ->orWhere('kind', 'like', "%{$q}%");
                });
            })
            ->when($request->filled('category'), fn ($query) => $query->where('category_id', $request->integer('category')))
            ->orderBy('sort_order')
            ->orderBy('title')
            ->paginate(20)
            ->withQueryString();

        return view('admin.products.index', [
            'products' => $products,
            'categories' => Category::query()->orderBy('sort_order')->get(),
        ]);
    }

    public function create(): View
    {
        return view('admin.products.form', [
            'product' => new Product([
                'currency' => 'INR',
                'cutout_width' => 600,
                'cutout_height' => 900,
                'is_active' => true,
                'show_in_vitrine' => true,
                'sort_order' => (int) Product::query()->max('sort_order') + 1,
            ]),
            'categories' => Category::query()->orderBy('sort_order')->get(),
            'brands' => Brand::query()->orderBy('sort_order')->orderBy('name')->get(),
            'colors' => Color::query()->orderBy('sort_order')->orderBy('name')->get(),
            'sizes' => Size::query()->orderBy('sort_order')->orderBy('name')->get(),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $this->validated($request);
        $this->applyCutoutUpload($request, $data['attributes']);
        $product = Product::query()->create($data['attributes']);
        $this->syncDetailsAndImages($product, $data['details'], $data['images']);
        $product->colors()->sync($data['color_ids']);
        $product->sizes()->sync($data['size_ids']);

        return redirect()
            ->route('admin.products.edit', $product)
            ->with('status', 'Product created.');
    }

    public function edit(Product $product): View
    {
        return view('admin.products.form', [
            'product' => $product->load([
                'brand',
                'colors' => fn ($query) => $query->orderBy('sort_order'),
                'sizes' => fn ($query) => $query->orderBy('sort_order'),
                'details' => fn ($query) => $query->orderBy('sort_order'),
                'images' => fn ($query) => $query->orderBy('sort_order'),
            ]),
            'categories' => Category::query()->orderBy('sort_order')->get(),
            'brands' => Brand::query()->orderBy('sort_order')->orderBy('name')->get(),
            'colors' => Color::query()->orderBy('sort_order')->orderBy('name')->get(),
            'sizes' => Size::query()->orderBy('sort_order')->orderBy('name')->get(),
        ]);
    }

    public function update(Request $request, Product $product): RedirectResponse
    {
        $data = $this->validated($request, $product);
        $this->applyCutoutUpload($request, $data['attributes']);
        $previousPriceCents = $product->price_cents;
        $product->update($data['attributes']);
        // Variants that simply followed the old selling price keep following
        // the new one, so an admin price edit never leaves stale prices behind.
        if ($product->price_cents !== $previousPriceCents) {
            $product->variants()
                ->where('price_cents', $previousPriceCents)
                ->update(['price_cents' => $product->price_cents]);
        }
        $this->syncDetailsAndImages($product, $data['details'], $data['images']);
        $product->colors()->sync($data['color_ids']);
        $product->sizes()->sync($data['size_ids']);

        return redirect()
            ->route('admin.products.index')
            ->with('status', 'Product updated.');
    }

    /**
     * Convert an uploaded product image to WebP, store it as the cutout,
     * and fill cutout_path / width / height automatically.
     *
     * @param  array<string, mixed>  $attributes
     */
    private function applyCutoutUpload(Request $request, array &$attributes): void
    {
        if (! $request->hasFile('cutout_image')) {
            return;
        }

        $file = $request->file('cutout_image');
        if (! $file instanceof UploadedFile) {
            return;
        }

        $contents = file_get_contents($file->getRealPath());
        $image = $contents !== false ? @imagecreatefromstring($contents) : false;

        if ($image === false) {
            throw ValidationException::withMessages([
                'cutout_image' => 'This image could not be read. Please upload a JPG, PNG or WebP file.',
            ]);
        }

        // Keep transparency (PNG/WebP cutouts) when flattening to truecolor.
        imagepalettetotruecolor($image);
        imagealphablending($image, false);
        imagesavealpha($image, true);

        $filename = Str::slug((string) ($attributes['slug'] ?? 'product')).'-'.strtolower(Str::random(6)).'.webp';
        $directory = public_path('cutouts');
        if (! is_dir($directory)) {
            mkdir($directory, 0775, true);
        }

        $fullPath = $directory.DIRECTORY_SEPARATOR.$filename;
        if (! imagewebp($image, $fullPath, 85)) {
            imagedestroy($image);
            throw ValidationException::withMessages([
                'cutout_image' => 'This image could not be converted to WebP.',
            ]);
        }

        $width = imagesx($image);
        $height = imagesy($image);
        imagedestroy($image);

        // The Next.js storefront serves /cutouts from its own public folder.
        $frontendDirectory = base_path('../frontend/public/cutouts');
        if (is_dir($frontendDirectory)) {
            copy($fullPath, $frontendDirectory.DIRECTORY_SEPARATOR.$filename);
        }

        $attributes['cutout_path'] = '/cutouts/'.$filename;
        $attributes['cutout_width'] = $width;
        $attributes['cutout_height'] = $height;
    }

    /**
     * @param  array<int, array{detail_type: string, description: string}>  $details
     * @param  array<int, array{path: string, alt_text: string|null}>  $images
     */
    private function syncDetailsAndImages(Product $product, array $details, ?array $images): void
    {
        $product->details()->delete();
        foreach ($details as $index => $detail) {
            $product->details()->create([...$detail, 'sort_order' => $index]);
        }

        // The gallery images section is not part of the product form anymore,
        // so only touch stored images when they are actually submitted.
        if ($images !== null) {
            $product->images()->delete();
            foreach ($images as $index => $image) {
                $product->images()->create([...$image, 'sort_order' => $index]);
            }
        }
    }

    public function destroy(Product $product): RedirectResponse
    {
        $product->variants()->delete();
        $product->delete();

        return redirect()
            ->route('admin.products.index')
            ->with('status', 'Product deleted.');
    }

    /**
     * @return array{
     *     attributes: array<string, mixed>,
     *     details: array<int, array{detail_type: string, description: string}>,
     *     images: array<int, array{path: string, alt_text: string|null}>|null,
     *     color_ids: array<int, int>,
     *     size_ids: array<int, int>
     * }
     */
    private function validated(Request $request, ?Product $product = null): array
    {
        $data = $request->validate([
            'category_id' => ['required', 'exists:categories,id'],
            'brand_id' => ['nullable', 'integer', 'exists:brands,id'],
            'colors' => ['nullable', 'array'],
            'colors.*' => ['integer', 'exists:colors,id'],
            'sizes' => ['nullable', 'array'],
            'sizes.*' => ['integer', 'exists:sizes,id'],
            'title' => ['required', 'string', 'max:255'],
            'slug' => [
                'nullable',
                'string',
                'max:255',
                Rule::unique('products', 'slug')->ignore($product?->id),
            ],
            'product_code' => [
                'nullable',
                'string',
                'max:255',
                Rule::unique('products', 'product_code')->ignore($product?->id),
            ],
            'kind' => ['nullable', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
            'price' => ['required', 'numeric', 'min:0'],
            'buy_price' => ['nullable', 'numeric', 'min:0'],
            'old_price' => ['nullable', 'numeric', 'min:0'],
            'stock_quantity' => ['nullable', 'integer', 'min:0'],
            'sold_count' => ['nullable', 'integer', 'min:0'],
            'warranty' => ['nullable', 'string', 'max:255'],
            'return_policy' => ['nullable', 'string'],
            'whatsapp_number' => ['nullable', 'string', 'max:30'],
            'delivery_time' => ['nullable', 'string', 'max:255'],
            'seo_title' => ['nullable', 'string', 'max:255'],
            'seo_description' => ['nullable', 'string', 'max:500'],
            'seo_keywords' => ['nullable', 'string', 'max:500'],
            'details' => ['nullable', 'array'],
            'details.*.detail_type' => ['nullable', 'string', 'max:255'],
            'details.*.description' => ['nullable', 'string'],
            'images' => ['nullable', 'array'],
            'images.*.path' => ['nullable', 'string', 'max:255'],
            'images.*.alt_text' => ['nullable', 'string', 'max:255'],
            'currency' => ['required', 'string', 'size:3'],
            'cutout_image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:5120'],
            'cutout_path' => ['required', 'string', 'max:255'],
            'cutout_width' => ['required', 'integer', 'min:1'],
            'cutout_height' => ['required', 'integer', 'min:1'],
            'sort_order' => ['required', 'integer', 'min:0'],
            'is_active' => ['sometimes', 'boolean'],
            'show_in_vitrine' => ['sometimes', 'boolean'],
        ]);

        $details = [];
        foreach ($data['details'] ?? [] as $index => $row) {
            $detailType = trim((string) ($row['detail_type'] ?? ''));
            $description = trim((string) ($row['description'] ?? ''));

            if ($detailType === '' && $description === '') {
                continue;
            }

            if ($detailType === '' || $description === '') {
                throw ValidationException::withMessages([
                    "details.{$index}.detail_type" => 'Detail type and description are both required.',
                ]);
            }

            $details[] = ['detail_type' => $detailType, 'description' => $description];
        }

        $images = [];
        foreach ($data['images'] ?? [] as $index => $row) {
            $path = trim((string) ($row['path'] ?? ''));
            $altText = trim((string) ($row['alt_text'] ?? ''));

            if ($path === '' && $altText === '') {
                continue;
            }

            if ($path === '') {
                throw ValidationException::withMessages([
                    "images.{$index}.path" => 'Image path is required.',
                ]);
            }

            $images[] = ['path' => $path, 'alt_text' => $altText ?: null];
        }

        $slug = ($data['slug'] ?? null) ?: Str::slug($data['title']);
        $base = $slug;
        $n = 2;
        while (
            Product::query()
                ->where('slug', $slug)
                ->when($product, fn ($q) => $q->where('id', '!=', $product->id))
                ->exists()
        ) {
            $slug = $base.'-'.$n;
            $n++;
        }

        return [
            'attributes' => [
                'category_id' => $data['category_id'],
                'brand_id' => $data['brand_id'] ?? null,
                'title' => $data['title'],
                'slug' => $slug,
                'product_code' => $data['product_code'] ?? null,
                'kind' => $data['kind'] ?? null,
                'description' => $data['description'] ?? null,
                'price_cents' => (int) round(((float) $data['price']) * 100),
                'buy_price_cents' => isset($data['buy_price']) ? (int) round(((float) $data['buy_price']) * 100) : null,
                'old_price_cents' => isset($data['old_price']) ? (int) round(((float) $data['old_price']) * 100) : null,
                'stock_quantity' => $data['stock_quantity'] ?? 0,
                'sold_count' => $data['sold_count'] ?? 0,
                'warranty' => $data['warranty'] ?? null,
                'return_policy' => $data['return_policy'] ?? null,
                'whatsapp_number' => $data['whatsapp_number'] ?? null,
                'delivery_time' => $data['delivery_time'] ?? null,
                'seo_title' => $data['seo_title'] ?? null,
                'seo_description' => $data['seo_description'] ?? null,
                'seo_keywords' => $data['seo_keywords'] ?? null,
                'currency' => strtoupper($data['currency']),
                'cutout_path' => $data['cutout_path'],
                'cutout_width' => $data['cutout_width'],
                'cutout_height' => $data['cutout_height'],
                'sort_order' => $data['sort_order'],
                'is_active' => $request->boolean('is_active'),
                'show_in_vitrine' => $request->boolean('show_in_vitrine'),
            ],
            'details' => $details,
            'images' => $request->has('images') ? $images : null,
            'color_ids' => collect($data['colors'] ?? [])->map(fn ($id) => (int) $id)->unique()->values()->all(),
            'size_ids' => collect($data['sizes'] ?? [])->map(fn ($id) => (int) $id)->unique()->values()->all(),
        ];
    }
}
