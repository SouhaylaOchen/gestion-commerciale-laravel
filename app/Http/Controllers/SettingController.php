<?php

namespace App\Http\Controllers;

use App\Models\Setting;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class SettingController extends Controller
{
    public function index()
    {
        $setting = Setting::get();
        return view('settings.index', compact('setting'));
    }

    public function update(Request $request)
    {
        $request->validate([
            'company_name'    => 'required|string|max:255',
            'company_email'   => 'nullable|email',
            'company_phone'   => 'nullable|string|max:20',
            'company_phone2'  => 'nullable|string|max:20',
            'company_address' => 'nullable|string',
            'company_city'    => 'nullable|string|max:100',
            'company_ice'     => 'nullable|string|max:50',
            'company_rc'      => 'nullable|string|max:50',
            'company_if'      => 'nullable|string|max:50',
            'company_slogan'  => 'nullable|string|max:255',
            'currency'        => 'required|string|max:10',
            'invoice_prefix'  => 'required|string|max:10',
            'invoice_footer'  => 'nullable|string',
            'logo'            => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
        ]);

        $setting = Setting::get();

        $data = $request->except(['logo', '_token', '_method']);

        // رفع اللوغو
        if ($request->hasFile('logo')) {
            if ($setting->company_logo) {
                Storage::disk('public')->delete($setting->company_logo);
            }
            $data['company_logo'] = $request->file('logo')->store('logos', 'public');
        }

        $setting->update($data);

        return back()->with('success', 'Paramètres enregistrés avec succès.');
    }
}