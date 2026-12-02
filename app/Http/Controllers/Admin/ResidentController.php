<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Resident;
use Illuminate\Database\Eloquent\Builder;

class ResidentController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $residents = Resident::query()
            ->when($request->filled('search'), fn (Builder $query) => $query->where('full_name', 'like', '%'.$request->string('search').'%' ))
            ->when($request->filled('gender'), fn (Builder $query) => $query->where('gender', $request->string('gender')))
            ->when($request->filled('status'), fn (Builder $query) => $query->where('status', $request->string('status')))
            ->latest()->paginate(15)->withQueryString();

        return view('admin.residents.index', compact('residents'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('admin.residents.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'nik' => ['required','digits:16','unique:residents,nik'], 'family_card_number' => ['required','digits:16'],
            'full_name' => ['required','string','max:255'], 'gender' => ['required','in:male,female'],
            'birth_place' => ['nullable','string','max:255'], 'birth_date' => ['nullable','date'],
            'address' => ['nullable','string'], 'rt' => ['nullable','string','max:10'], 'rw' => ['nullable','string','max:10'],
            'religion' => ['nullable','string','max:100'], 'education' => ['nullable','string','max:100'],
            'occupation' => ['nullable','string','max:100'], 'marital_status' => ['nullable','string','max:100'],
            'status' => ['required','string','max:50'],
        ]);
        Resident::create($validated);
        return redirect()->route('admin.residents.index')->with('success', 'Data penduduk berhasil ditambahkan.');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $resident = Resident::findOrFail($id);
        return view('admin.residents.show', compact('resident'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $resident = Resident::findOrFail($id);
        return view('admin.residents.edit', compact('resident'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $resident = Resident::findOrFail($id);
        $validated = $request->validate([
            'nik' => ['required','digits:16','unique:residents,nik,'.$resident->id], 'family_card_number' => ['required','digits:16'],
            'full_name' => ['required','string','max:255'], 'gender' => ['required','in:male,female'],
            'birth_place' => ['nullable','string','max:255'], 'birth_date' => ['nullable','date'],
            'address' => ['nullable','string'], 'rt' => ['nullable','string','max:10'], 'rw' => ['nullable','string','max:10'],
            'religion' => ['nullable','string','max:100'], 'education' => ['nullable','string','max:100'],
            'occupation' => ['nullable','string','max:100'], 'marital_status' => ['nullable','string','max:100'],
            'status' => ['required','string','max:50'],
        ]);
        $resident->update($validated);
        return redirect()->route('admin.residents.index')->with('success', 'Data penduduk berhasil diperbarui.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        Resident::findOrFail($id)->delete();
        return redirect()->route('admin.residents.index')->with('success', 'Data penduduk berhasil dihapus.');
    }
}
