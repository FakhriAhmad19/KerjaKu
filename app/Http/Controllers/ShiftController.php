<?php

namespace App\Http\Controllers;

use App\Models\Shift;
use Illuminate\Http\Request;

class ShiftController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $shifts = Shift::latest()->paginate(10);
        return view('shifts.index', compact('shifts'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('shifts.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'start_time' => 'required',
            'end_time' => 'required',
        ]);

        // Normalisasi format waktu jika H:i:s atau H:i
        $validated['start_time'] = date('H:i:00', strtotime($validated['start_time']));
        $validated['end_time'] = date('H:i:00', strtotime($validated['end_time']));

        Shift::create($validated);

        return redirect()->route('shifts.index')->with('success', 'Shift kerja berhasil ditambahkan.');
    }

    /**
     * Display the specified resource.
     */
    public function show(Shift $shift)
    {
        return redirect()->route('shifts.index');
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Shift $shift)
    {
        return view('shifts.edit', compact('shift'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Shift $shift)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'start_time' => 'required',
            'end_time' => 'required',
        ]);

        // Normalisasi format waktu jika H:i:s atau H:i
        $validated['start_time'] = date('H:i:00', strtotime($validated['start_time']));
        $validated['end_time'] = date('H:i:00', strtotime($validated['end_time']));

        $shift->update($validated);

        return redirect()->route('shifts.index')->with('success', 'Shift kerja berhasil diperbarui.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Shift $shift)
    {
        // Cek apakah ada karyawan yang menggunakan shift ini
        if ($shift->employees()->count() > 0) {
            return redirect()->route('shifts.index')->with('error', 'Shift tidak dapat dihapus karena sedang digunakan oleh karyawan.');
        }

        $shift->delete();

        return redirect()->route('shifts.index')->with('success', 'Shift kerja berhasil dihapus.');
    }
}
