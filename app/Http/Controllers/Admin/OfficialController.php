<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\VillageOfficial;
use Illuminate\Support\Facades\Storage;

class OfficialController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        return view('admin.officials.index',['officials'=>VillageOfficial::orderBy('sort_order')->latest()->paginate(15)]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('admin.officials.form',['item'=>null]);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated=$request->validate(['name'=>['required','string','max:255'],'position'=>['required','string','max:255'],'description'=>['nullable','string'],'sort_order'=>['required','integer','min:0'],'is_active'=>['required','boolean'],'photo'=>['nullable','image','mimes:jpg,jpeg,png,webp','max:2048']]);
        if($request->hasFile('photo')) $validated['photo']=$request->file('photo')->store('officials','public');
        VillageOfficial::create($validated);
        return redirect()->route('admin.officials.index')->with('success','Data perangkat desa berhasil ditambahkan.');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        return redirect()->route('admin.officials.edit', VillageOfficial::findOrFail($id));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        return view('admin.officials.form',['item'=>VillageOfficial::findOrFail($id)]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $item=VillageOfficial::findOrFail($id);
        $validated=$request->validate(['name'=>['required','string','max:255'],'position'=>['required','string','max:255'],'description'=>['nullable','string'],'sort_order'=>['required','integer','min:0'],'is_active'=>['required','boolean'],'photo'=>['nullable','image','mimes:jpg,jpeg,png,webp','max:2048']]);
        if($request->hasFile('photo')) {
            if ($item->photo) {
                Storage::disk('public')->delete($item->photo);
            }
            $validated['photo']=$request->file('photo')->store('officials','public');
        }
        $item->update($validated);
        return redirect()->route('admin.officials.index')->with('success','Data perangkat desa berhasil diperbarui.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $item = VillageOfficial::findOrFail($id);

        if ($item->photo) {
            Storage::disk('public')->delete($item->photo);
        }

        $item->delete();
        return back()->with('success','Data perangkat desa berhasil dihapus.');
    }
}
