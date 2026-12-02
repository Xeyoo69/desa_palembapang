<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Family;
use App\Models\Resident;

class FamilyController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        return view('admin.families.index',['families'=>Family::withCount('members')->latest()->paginate(15)]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('admin.families.form',['item'=>null,'residents'=>Resident::orderBy('full_name')->get()]);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated=$request->validate(['family_card_number'=>['required','digits:16','unique:families,family_card_number'],'head_of_family_name'=>['required','string','max:255'],'address'=>['nullable','string'],'rt'=>['nullable','string','max:10'],'rw'=>['nullable','string','max:10'],'resident_ids'=>['nullable','array'],'resident_ids.*'=>['exists:residents,id']]);
        $family=Family::create($validated);
        if(!empty($validated['resident_ids'])) $family->residents()->sync($validated['resident_ids']);
        return redirect()->route('admin.families.index')->with('success','Data keluarga berhasil ditambahkan.');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $family=Family::with('residents')->findOrFail($id);
        return view('admin.families.show',compact('family'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $family=Family::with('residents')->findOrFail($id);
        return view('admin.families.form',['item'=>$family,'residents'=>Resident::orderBy('full_name')->get()]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $family=Family::findOrFail($id);
        $validated=$request->validate(['family_card_number'=>['required','digits:16','unique:families,family_card_number,'.$family->id],'head_of_family_name'=>['required','string','max:255'],'address'=>['nullable','string'],'rt'=>['nullable','string','max:10'],'rw'=>['nullable','string','max:10'],'resident_ids'=>['nullable','array'],'resident_ids.*'=>['exists:residents,id']]);
        $family->update($validated);
        $family->residents()->sync($validated['resident_ids'] ?? []);
        return redirect()->route('admin.families.index')->with('success','Data keluarga berhasil diperbarui.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        Family::findOrFail($id)->delete();
        return redirect()->route('admin.families.index')->with('success','Data keluarga berhasil dihapus.');
    }
}
