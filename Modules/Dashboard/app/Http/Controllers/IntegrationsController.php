<?php

namespace Modules\Dashboard\App\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Redirect;
use Modules\GateWays\App\Models\GatewaySetting;

class IntegrationsController extends Controller
{
    public function index()
    {
        $paymob = GatewaySetting::query()->where('driver', 'paymob')->first();
        $myfatoorah = GatewaySetting::query()->where('driver', 'myfatoorah')->first();

        return view('dashboard::integrations.index', [
            'paymob' => $paymob,
            'myfatoorah' => $myfatoorah,
        ]);
    }

    public function update(Request $request)
    {
        $data = $request->validate([
            'driver' => ['required', 'string'],
            'api_key' => ['nullable', 'string'],
            'integration_id' => ['nullable', 'integer'],
            'iframe_id' => ['nullable', 'string'],
            'hmac_secret' => ['nullable', 'string'],
            'test_mode' => ['nullable', 'boolean'],
            'base_url' => ['nullable', 'string'],
            'is_default' => ['nullable', 'boolean'],
        ]);

        $setting = GatewaySetting::query()->firstOrNew(['driver' => $data['driver']]);
        $setting->fill($data);
        $setting->save();

        $makeDefault = (bool) ($data['is_default'] ?? false);
        if ($makeDefault) {
            GatewaySetting::query()
                ->where('driver', '!=', $data['driver'])
                ->update(['is_default' => false]);
        }
        noty()->success(__(key: 'Updated Successfully'));

        return Redirect::route('dashboard.integrations.index')->with('status', 'Integration settings saved');
    }
}
