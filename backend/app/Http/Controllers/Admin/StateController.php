<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Country;
use App\Models\State;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class StateController extends Controller
{
    public function index(Request $request): View
    {
        $states = State::query()
            ->with('country')
            ->when($request->filled('q'), function ($query) use ($request) {
                $q = $request->string('q')->toString();
                $query->where(function ($inner) use ($q) {
                    $inner->where('name', 'like', "%{$q}%")
                        ->orWhere('slug', 'like', "%{$q}%")
                        ->orWhere('code', 'like', "%{$q}%")
                        ->orWhereHas('country', fn ($country) => $country->where('name', 'like', "%{$q}%"));
                });
            })
            ->when($request->filled('country'), fn ($query) => $query->where('country_id', $request->integer('country')))
            ->orderBy('sort_order')
            ->orderBy('name')
            ->get();

        return view('admin.states.index', [
            'states' => $states,
            'countries' => $this->countries(),
        ]);
    }

    public function create(): View
    {
        return view('admin.states.form', [
            'state' => new State([
                'sort_order' => (int) State::query()->max('sort_order') + 1,
            ]),
            'countries' => $this->countries(),
            'defaultCountryId' => $this->defaultCountryId(),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $state = State::query()->create($this->validated($request));

        return redirect()
            ->route('admin.states.index')
            ->with('status', "State \"{$state->name}\" created.");
    }

    public function edit(State $state): View
    {
        return view('admin.states.form', [
            'state' => $state,
            'countries' => $this->countries(),
            'defaultCountryId' => $this->defaultCountryId(),
        ]);
    }

    public function update(Request $request, State $state): RedirectResponse
    {
        $state->update($this->validated($request, $state));

        return redirect()
            ->route('admin.states.index')
            ->with('status', "State \"{$state->name}\" updated.");
    }

    public function destroy(State $state): RedirectResponse
    {
        $state->delete();

        return redirect()
            ->route('admin.states.index')
            ->with('status', 'State deleted.');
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
     * @return array{country_id: int, name: string, slug: string, code: ?string, sort_order: int}
     */
    private function validated(Request $request, ?State $state = null): array
    {
        $data = $request->validate([
            'country_id' => ['required', 'exists:countries,id'],
            'name' => ['required', 'string', 'max:255'],
            'slug' => [
                'nullable',
                'string',
                'max:255',
                Rule::unique('states', 'slug')->ignore($state?->id),
            ],
            'code' => ['nullable', 'string', 'max:10'],
            'sort_order' => ['nullable', 'integer', 'min:0'],
        ]);

        $slug = ($data['slug'] ?? null) ?: Str::slug($data['name']);
        $base = $slug;
        $n = 2;
        while (
            State::query()
                ->where('slug', $slug)
                ->when($state, fn ($q) => $q->where('id', '!=', $state->id))
                ->exists()
        ) {
            $slug = $base.'-'.$n;
            $n++;
        }

        $code = isset($data['code']) && $data['code'] !== null && $data['code'] !== ''
            ? strtoupper($data['code'])
            : null;

        return [
            'country_id' => (int) $data['country_id'],
            'name' => $data['name'],
            'slug' => $slug,
            'code' => $code,
            'sort_order' => $data['sort_order'] ?? 0,
        ];
    }
}
