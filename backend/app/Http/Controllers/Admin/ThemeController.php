<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Setting;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ThemeController extends Controller
{
    public function edit(): View
    {
        return view('admin.theme.edit', [
            'theme' => Setting::theme(),
            'labels' => [
                'wall' => 'Wall',
                'floor' => 'Floor',
                'wood' => 'Wood / oak',
                'feature' => 'Feature wall',
                'metal' => 'Metal / brass',
                'glow' => 'Glow / warm light',
                'ink' => 'Ink / text',
                'logo_ink' => 'Logo cream',
                'ok' => 'Success / accent',
            ],
        ]);
    }

    public function update(Request $request): RedirectResponse
    {
        $keys = array_keys(Setting::themeDefaults());
        $rules = [];
        foreach ($keys as $key) {
            $rules[$key] = ['required', 'regex:/^#[0-9A-Fa-f]{6}$/'];
        }

        $data = $request->validate($rules);
        $theme = [];
        foreach ($keys as $key) {
            $theme[$key] = strtoupper($data[$key]);
        }

        Setting::putValue('theme', $theme);

        return redirect()
            ->route('admin.theme.edit')
            ->with('status', 'Theme colors saved.');
    }
}
