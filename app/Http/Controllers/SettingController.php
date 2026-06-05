<?php

namespace App\Http\Controllers;

use App\Models\Setting;
use App\Models\ActivityLog;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class SettingController extends Controller
{
    /**
     * Tampilkan halaman pengaturan sistem
     */
    public function index()
    {
        $user = Auth::user();
        if (!$user->isAdminHrd()) {
            abort(403, 'Anda tidak memiliki wewenang untuk mengakses pengaturan sistem.');
        }

        $settings = [
            'office_latitude' => Setting::get('office_latitude', config('attendance.office_latitude', -6.200000)),
            'office_longitude' => Setting::get('office_longitude', config('attendance.office_longitude', 106.816666)),
            'office_radius' => Setting::get('office_radius', config('attendance.office_radius', 100)),
            'overtime_rate' => Setting::get('overtime_rate', 25000),
        ];

        return view('settings.index', compact('settings'));
    }

    /**
     * Simpan pembaruan pengaturan sistem
     */
    public function update(Request $request)
    {
        $user = Auth::user();
        if (!$user->isAdminHrd()) {
            abort(403, 'Anda tidak memiliki wewenang untuk mengubah pengaturan sistem.');
        }

        $request->validate([
            'office_latitude' => 'required|numeric|between:-90,90',
            'office_longitude' => 'required|numeric|between:-180,180',
            'office_radius' => 'required|numeric|min:1',
            'overtime_rate' => 'required|numeric|min:0',
        ], [
            'office_latitude.required' => 'Latitude kantor wajib diisi.',
            'office_latitude.numeric' => 'Latitude harus berupa nilai numerik.',
            'office_latitude.between' => 'Latitude harus bernilai antara -90 dan 90.',
            'office_longitude.required' => 'Longitude kantor wajib diisi.',
            'office_longitude.numeric' => 'Longitude harus berupa nilai numerik.',
            'office_longitude.between' => 'Longitude harus bernilai antara -180 dan 180.',
            'office_radius.required' => 'Radius geofence wajib diisi.',
            'office_radius.numeric' => 'Radius harus berupa nilai numerik.',
            'office_radius.min' => 'Radius minimal adalah 1 meter.',
            'overtime_rate.required' => 'Upah lembur per jam wajib diisi.',
            'overtime_rate.numeric' => 'Upah lembur harus berupa nilai numerik.',
            'overtime_rate.min' => 'Upah lembur minimal adalah 0.',
        ]);

        Setting::set('office_latitude', $request->input('office_latitude'));
        Setting::set('office_longitude', $request->input('office_longitude'));
        Setting::set('office_radius', $request->input('office_radius'));
        Setting::set('overtime_rate', $request->input('overtime_rate'));

        ActivityLog::log('Ubah Pengaturan', 'Memperbarui koordinat GPS geofence kantor (' . $request->input('office_latitude') . ', ' . $request->input('office_longitude') . '), radius ' . $request->input('office_radius') . 'm, dan upah lembur per jam Rp ' . number_format($request->input('overtime_rate'), 0, ',', '.'));

        return redirect()->route('settings.index')
            ->with('success', 'Pengaturan sistem berhasil diperbarui.');
    }
}
