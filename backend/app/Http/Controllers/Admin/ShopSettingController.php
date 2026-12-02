<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Country;
use App\Models\DeliveryDistrictCharge;
use App\Models\DeliverySetting;
use App\Models\District;
use App\Models\State;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ShopSettingController extends Controller
{
    public function edit(): View
    {
        $setting = DeliverySetting::current();

        $districtCharges = DeliveryDistrictCharge::query()
            ->with('district.state.country')
            ->get()
            ->sortBy(fn (DeliveryDistrictCharge $charge) => $charge->district?->name)
            ->values();

        $firstCharge = $districtCharges->first();

        return view('admin.settings.delivery', [
            'setting' => $setting,
            'districtCharges' => $districtCharges,
            'countries' => $this->countries(),
            'states' => $this->states(),
            'districts' => $this->districts(),
            'selectedCountryId' => $firstCharge?->district?->state?->country_id ?? $this->defaultCountryId(),
            'selectedStateId' => $firstCharge?->district?->state_id,
            'notePlaceholder' => 'Delivery inside Kolkata within 1-2 days, outside Kolkata within 3-5 days...',
        ]);
    }

    public function update(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'mode' => ['required', 'in:regular,specific,free'],
            'inside_dhaka' => ['nullable', 'numeric', 'min:0'],
            'outside_dhaka' => ['nullable', 'numeric', 'min:0'],
            'free_above' => ['nullable', 'numeric', 'min:0'],
            'default_charge' => ['nullable', 'numeric', 'min:0'],
            'note_regular' => ['nullable', 'string'],
            'note_specific' => ['nullable', 'string'],
            'note_free' => ['nullable', 'string'],
            'country_id' => ['nullable', 'integer', 'exists:countries,id'],
            'state_id' => ['nullable', 'integer', 'exists:states,id'],
            'districts' => ['nullable', 'array'],
            'districts.*' => ['nullable', 'integer', 'exists:districts,id'],
            'district_charges' => ['nullable', 'array'],
            'district_charges.*' => ['nullable', 'numeric', 'min:0'],
        ]);

        $setting = DeliverySetting::current();
        $setting->update([
            'mode' => $data['mode'],
            'inside_charge' => $data['inside_dhaka'] ?? null,
            'outside_charge' => $data['outside_dhaka'] ?? null,
            'free_above' => $data['free_above'] ?? null,
            'default_charge' => $data['default_charge'] ?? null,
            'note' => $data['note_'.$data['mode']] ?? $setting->note,
        ]);

        DeliveryDistrictCharge::query()->delete();

        $districtIds = $data['districts'] ?? [];
        $charges = $data['district_charges'] ?? [];

        foreach ($districtIds as $i => $districtId) {
            if (empty($districtId)) {
                continue;
            }

            $charge = $charges[$i] ?? null;

            DeliveryDistrictCharge::query()->updateOrCreate(
                ['district_id' => (int) $districtId],
                ['charge' => ($charge === null || $charge === '') ? ($data['default_charge'] ?? 0) : $charge],
            );
        }

        return redirect()
            ->route('admin.settings.shop-setting')
            ->with('status', 'Delivery settings saved.');
    }

    private function countries()
    {
        return Country::query()->orderBy('sort_order')->orderBy('name')->get();
    }

    private function states()
    {
        return State::query()
            ->with('country')
            ->orderBy('sort_order')
            ->orderBy('name')
            ->get();
    }

    private function districts()
    {
        return District::query()
            ->with('state.country')
            ->orderBy('sort_order')
            ->orderBy('name')
            ->get();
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
}
