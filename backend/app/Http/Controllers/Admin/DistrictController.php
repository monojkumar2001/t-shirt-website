<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Country;
use App\Models\District;
use App\Models\State;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class DistrictController extends Controller
{
    public function index(Request $request): View
    {
        $districts = District::query()
            ->with('state.country')
            ->when($request->filled('q'), function ($query) use ($request) {
                $q = $request->string('q')->toString();
                $query->where(function ($inner) use ($q) {
                    $inner->where('name', 'like', "%{$q}%")
                        ->orWhere('slug', 'like', "%{$q}%")
                        ->orWhere('code', 'like', "%{$q}%")
                        ->orWhereHas('state', fn ($state) => $state->where('name', 'like', "%{$q}%")
                            ->orWhereHas('country', fn ($country) => $country->where('name', 'like', "%{$q}%")));
                });
            })
            ->when($request->filled('country'), fn ($query) => $query->whereHas(
                'state',
                fn ($state) => $state->where('country_id', $request->integer('country'))
            ))
            ->when($request->filled('state'), fn ($query) => $query->where('state_id', $request->integer('state')))
            ->orderBy('sort_order')
            ->orderBy('name')
            ->get();

        return view('admin.districts.index', [
            'districts' => $districts,
            'states' => $this->states(),
            'countries' => Country::query()->orderBy('sort_order')->orderBy('name')->get(),
        ]);
    }

    public function create(): View
    {
        return view('admin.districts.form', [
            'district' => new District([
                'sort_order' => (int) District::query()->max('sort_order') + 1,
            ]),
            'states' => $this->states(),
            'countries' => $this->countries(),
            'defaultCountryId' => $this->defaultCountryId(),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $district = District::query()->create($this->validated($request));

        return redirect()
            ->route('admin.districts.index')
            ->with('status', "District \"{$district->name}\" created.");
    }

    public function edit(District $district): View
    {
        $district->loadMissing('state');

        return view('admin.districts.form', [
            'district' => $district,
            'states' => $this->states(),
            'countries' => $this->countries(),
            'defaultCountryId' => $this->defaultCountryId(),
        ]);
    }

    public function update(Request $request, District $district): RedirectResponse
    {
        $district->update($this->validated($request, $district));

        return redirect()
            ->route('admin.districts.index')
            ->with('status', "District \"{$district->name}\" updated.");
    }

    public function destroy(District $district): RedirectResponse
    {
        $district->delete();

        return redirect()
            ->route('admin.districts.index')
            ->with('status', 'District deleted.');
    }

    private function states()
    {
        return State::query()
            ->with('country')
            ->orderBy('sort_order')
            ->orderBy('name')
            ->get();
    }

    private function countries()
    {
        return Country::query()->orderBy('sort_order')->orderBy('name')->get();
    }

    /** This store is built for India, so India is the default country everywhere. */
    private function defaultCountryId(): ?int
    {
        return Country::query()
            ->where('code', 'IN')
            ->orWhere('slug', 'india')
            ->orWhere('name', 'India')
            ->value('id');
    }

    /**
     * @return array{state_id: int, name: string, slug: string, code: ?string, sort_order: int}
     */
    private function validated(Request $request, ?District $district = null): array
    {
        $data = $request->validate([
            'country_id' => ['nullable', 'integer', 'exists:countries,id'],
            'state_id' => ['required', 'exists:states,id'],
            'name' => ['required', 'string', 'max:255'],
            'slug' => [
                'nullable',
                'string',
                'max:255',
                Rule::unique('districts', 'slug')->ignore($district?->id),
            ],
            'code' => ['nullable', 'string', 'max:10'],
            'sort_order' => ['nullable', 'integer', 'min:0'],
        ]);

        if (! empty($data['country_id'])) {
            $belongs = State::query()
                ->where('id', $data['state_id'])
                ->where('country_id', (int) $data['country_id'])
                ->exists();

            if (! $belongs) {
                throw ValidationException::withMessages([
                    'state_id' => 'The selected state does not belong to the selected country.',
                ]);
            }
        }

        $slug = ($data['slug'] ?? null) ?: Str::slug($data['name']);
        $base = $slug;
        $n = 2;
        while (
            District::query()
                ->where('slug', $slug)
                ->when($district, fn ($q) => $q->where('id', '!=', $district->id))
                ->exists()
        ) {
            $slug = $base.'-'.$n;
            $n++;
        }

        $code = isset($data['code']) && $data['code'] !== null && $data['code'] !== ''
            ? strtoupper($data['code'])
            : null;

        return [
            'state_id' => (int) $data['state_id'],
            'name' => $data['name'],
            'slug' => $slug,
            'code' => $code,
            'sort_order' => $data['sort_order'] ?? 0,
        ];
    }
}
