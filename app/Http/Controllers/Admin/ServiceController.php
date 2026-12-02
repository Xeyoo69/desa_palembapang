<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Service;
use Illuminate\Support\Str;

class ServiceController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        return view('admin.services.index',['services'=>Service::latest()->paginate(15)]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('admin.services.form',['item'=>null]);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated=$request->validate(['name'=>['required','string','max:255'],'description'=>['nullable','string'],'requirements'=>['nullable','string'],'icon'=>['nullable','string','max:100'],'is_active'=>['required','boolean']]);
        $validated['slug']=Str::slug($validated['name']);
        Service::create($validated);
        return redirect()->route('admin.services.index')->with('success','Layanan berhasil ditambahkan.');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        return redirect()->route('admin.services.edit', Service::findOrFail($id));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        return view('admin.services.form',['item'=>Service::findOrFail($id)]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $item=Service::findOrFail($id);
        $validated=$request->validate(['name'=>['required','string','max:255'],'description'=>['nullable','string'],'requirements'=>['nullable','string'],'icon'=>['nullable','string','max:100'],'is_active'=>['required','boolean']]);
        $validated['slug']=Str::slug($validated['name']);
        $item->update($validated);
        return redirect()->route('admin.services.index')->with('success','Layanan berhasil diperbarui.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        Service::findOrFail($id)->delete();
        return back()->with('success','Layanan berhasil dihapus.');
    }
}
