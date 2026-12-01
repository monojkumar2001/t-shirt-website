<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Setting;
use Illuminate\Http\JsonResponse;

class ThemeController extends Controller
{
    public function __invoke(): JsonResponse
    {
        $theme = Setting::theme();

        return response()->json([
            'colors' => $theme,
            'css_variables' => [
                '--vs-wall' => $theme['wall'],
                '--vs-floor' => $theme['floor'],
                '--vs-wood' => $theme['wood'],
                '--vs-feature' => $theme['feature'],
                '--vs-metal' => $theme['metal'],
                '--vs-glow' => $theme['glow'],
                '--vs-ink' => $theme['ink'],
                '--vs-logo-ink' => $theme['logo_ink'],
                '--vs-ok' => $theme['ok'],
            ],
        ]);
    }
}
