<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class UserController extends Controller
{
    private function authorizeSuperAdmin(): void
    {
        abort_unless(auth()->user()?->isSuperAdmin(), 403);
    }
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $this->authorizeSuperAdmin();
        return view('admin.users.index',['users'=>User::latest()->paginate(15)]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $this->authorizeSuperAdmin();
        return view('admin.users.form',['item'=>null]);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $this->authorizeSuperAdmin();
        $validated=$request->validate(['name'=>['required','string','max:255'],'email'=>['required','email','max:255','unique:users,email'],'password'=>['required','string','min:8'],'role'=>['required','in:super_admin,admin'],'is_active'=>['required','boolean']]);
        $validated['password']=Hash::make($validated['password']);
        User::create($validated);
        return redirect()->route('admin.users.index')->with('success','Akun administrator berhasil ditambahkan.');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $this->authorizeSuperAdmin();
        return redirect()->route('admin.users.edit', User::findOrFail($id));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $this->authorizeSuperAdmin();
        return view('admin.users.form',['item'=>User::findOrFail($id)]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $this->authorizeSuperAdmin();
        $item=User::findOrFail($id);
        $validated=$request->validate(['name'=>['required','string','max:255'],'email'=>['required','email','max:255','unique:users,email,'.$item->id],'password'=>['nullable','string','min:8'],'role'=>['required','in:super_admin,admin'],'is_active'=>['required','boolean']]);
        if(!empty($validated['password'])) $validated['password']=Hash::make($validated['password']); else unset($validated['password']);
        $item->update($validated);
        return redirect()->route('admin.users.index')->with('success','Akun administrator berhasil diperbarui.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $this->authorizeSuperAdmin();
        $item=User::findOrFail($id);
        abort_if($item->id===auth()->id(),403,'Akun sedang digunakan tidak dapat dihapus.');
        abort_if($item->isSuperAdmin() && User::where('role','super_admin')->count()<=1,403,'Super Admin terakhir tidak dapat dihapus.');
        $item->delete();
        return back()->with('success','Akun administrator berhasil dihapus.');
    }
}
