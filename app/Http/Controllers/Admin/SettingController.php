<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Setting;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class SettingController extends Controller
{
    public function edit(): View
    {
        return view('admin.settings.edit', [
            'settings' => [
                'store_name' => Setting::valueFor('store_name', 'City Auto Tech'),
                'currency' => Setting::valueFor('currency', '$'),
                'whatsapp_number' => Setting::valueFor('whatsapp_number', '+212600000000'),
                'low_stock_threshold' => Setting::valueFor('low_stock_threshold', '5'),
            ],
        ]);
    }

    public function update(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'store_name' => ['required', 'string', 'max:255'],
            'currency' => ['required', 'string', 'max:8'],
            'whatsapp_number' => ['required', 'string', 'max:40'],
            'low_stock_threshold' => ['required', 'integer', 'min:0'],
        ]);

        foreach ($data as $key => $value) {
            Setting::put($key, (string) $value);
        }

        return redirect()->route('admin.settings.edit')->with('status', 'Settings updated.');
    }
}
