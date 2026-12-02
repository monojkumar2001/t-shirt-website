<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Country;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class CountryController extends Controller
{
    public function index(Request $request): View
    {
        $countries = Country::query()
            ->when($request->filled('q'), function ($query) use ($request) {
                $q = $request->string('q')->toString();
                $query->where(function ($inner) use ($q) {
                    $inner->where('name', 'like', "%{$q}%")
                        ->orWhere('slug', 'like', "%{$q}%")
                        ->orWhere('code', 'like', "%{$q}%");
                });
            })
            ->orderBy('sort_order')
            ->orderBy('name')
            ->get();

        return view('admin.countries.index', ['countries' => $countries]);
    }

    public function create(): View
    {
        return view('admin.countries.form', [
            'country' => new Country([
                'sort_order' => (int) Country::query()->max('sort_order') + 1,
            ]),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $country = Country::query()->create($this->validated($request));

        return redirect()
            ->route('admin.countries.index')
            ->with('status', "Country \"{$country->name}\" created.");
    }

    public function edit(Country $country): View
    {
        return view('admin.countries.form', ['country' => $country]);
    }

    public function update(Request $request, Country $country): RedirectResponse
    {
        $country->update($this->validated($request, $country));

        return redirect()
            ->route('admin.countries.index')
            ->with('status', "Country \"{$country->name}\" updated.");
    }

    public function destroy(Country $country): RedirectResponse
    {
        $country->delete();

        return redirect()
            ->route('admin.countries.index')
            ->with('status', 'Country deleted.');
    }

    /**
     * @return array{name: string, slug: string, code: ?string, sort_order: int}
     */
    private function validated(Request $request, ?Country $country = null): array
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'slug' => [
                'nullable',
                'string',
                'max:255',
                Rule::unique('countries', 'slug')->ignore($country?->id),
            ],
            'code' => [
                'nullable',
                'string',
                'max:3',
                Rule::unique('countries', 'code')->ignore($country?->id),
            ],
            'sort_order' => ['nullable', 'integer', 'min:0'],
        ]);

        $slug = ($data['slug'] ?? null) ?: Str::slug($data['name']);
        $base = $slug;
        $n = 2;
        while (
            Country::query()
                ->where('slug', $slug)
                ->when($country, fn ($q) => $q->where('id', '!=', $country->id))
                ->exists()
        ) {
            $slug = $base.'-'.$n;
            $n++;
        }

        $code = isset($data['code']) && $data['code'] !== null && $data['code'] !== ''
            ? strtoupper($data['code'])
            : null;

        return [
            'name' => $data['name'],
            'slug' => $slug,
            'code' => $code,
            'sort_order' => $data['sort_order'] ?? 0,
        ];
    }
}
