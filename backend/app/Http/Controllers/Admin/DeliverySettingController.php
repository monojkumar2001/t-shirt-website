<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\View\View;

class DeliverySettingController extends Controller
{
    /**
     * Design-only page: values below are the visual defaults from the mockup.
     * Persistence is intentionally not wired yet (no migration / no save).
     */
    public function edit(): View
    {
        return view('admin.settings.delivery', [
            'defaults' => [
                'inside_dhaka' => '60.00',
                'outside_dhaka' => '120.00',
                'free_above' => '',
                'free_above_placeholder' => '999',
                'default_charge' => '120.00',
                'note' => '',
                'note_placeholder' => 'ঢাকার ভিতরে ১-২ দিনে, বাইরে ৩-৫ দিনে ডেলিভারি...',
            ],
            'districts' => [
                'Dhaka',
                'Gazipur',
                'Narayanganj',
                'Chattogram',
                "Cox's Bazar",
                'Cumilla',
                'Sylhet',
                'Khulna',
                'Rajshahi',
                'Rangpur',
                'Barishal',
                'Mymensingh',
            ],
        ]);
    }
}
