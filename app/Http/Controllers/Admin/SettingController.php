<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Setting;

class SettingController extends Controller
{
    public function index()
    {
        // Load default values if not available in DB
        $settings = [
            'whatsapp_number' => Setting::get('whatsapp_number', '081318342133'),
            'instagram_handler' => Setting::get('instagram_handler', 'taichankeun_'),
        ];

        return view('admin.settings.index', compact('settings'));
    }

    public function update(Request $request)
    {
        $request->validate([
            'whatsapp_number' => 'required|string|max:20',
            'instagram_handler' => 'required|string|max:50',
        ]);

        $waNumber = $request->input('whatsapp_number');
        // Clean leading zero to standard 62
        if (str_starts_with($waNumber, '0')) {
            $waNumber = '62' . substr($waNumber, 1);
        }

        Setting::set('whatsapp_number', $waNumber);
        Setting::set('instagram_handler', str_replace('@', '', $request->input('instagram_handler')));

        return redirect()->route('admin.settings.index')->with('success', 'Pengaturan kontak berhasil diperbarui!');
    }
}
