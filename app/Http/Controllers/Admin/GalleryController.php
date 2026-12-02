<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Gallery;
use Illuminate\Support\Facades\Storage;

class GalleryController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        return view('admin.galleries.index',['galleries'=>Gallery::latest()->paginate(15)]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('admin.galleries.form',['item'=>null]);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated=$request->validate(['title'=>['required','string','max:255'],'description'=>['nullable','string'],'category'=>['nullable','string','max:100'],'is_published'=>['required','boolean'],'image'=>['required','image','mimes:jpg,jpeg,png,webp','max:4096']]);
        $validated['image']=$request->file('image')->store('gallery','public');
        Gallery::create($validated);
        return redirect()->route('admin.galleries.index')->with('success','Foto berhasil ditambahkan.');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        return redirect()->route('admin.galleries.edit', Gallery::findOrFail($id));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        return view('admin.galleries.form',['item'=>Gallery::findOrFail($id)]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $item=Gallery::findOrFail($id);
        $validated=$request->validate(['title'=>['required','string','max:255'],'description'=>['nullable','string'],'category'=>['nullable','string','max:100'],'is_published'=>['required','boolean'],'image'=>['nullable','image','mimes:jpg,jpeg,png,webp','max:4096']]);
        if($request->hasFile('image')) {
            if ($item->image) {
                Storage::disk('public')->delete($item->image);
            }
            $validated['image']=$request->file('image')->store('gallery','public');
        }
        $item->update($validated);
        return redirect()->route('admin.galleries.index')->with('success','Foto berhasil diperbarui.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $item = Gallery::findOrFail($id);

        if ($item->image) {
            Storage::disk('public')->delete($item->image);
        }

        $item->delete();
        return back()->with('success','Foto berhasil dihapus.');
    }
}
