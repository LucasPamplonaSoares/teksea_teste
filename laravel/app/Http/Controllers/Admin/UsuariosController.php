<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\User;
use App\Models\Sector;
use Illuminate\Support\Facades\Auth;

use Illuminate\Support\Str;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;
use App\Mail\UsuarioCriado;


use Illuminate\Support\Facades\Storage;


class UsuariosController extends Controller
{
   
    public function index()
    {
        $users = User::with('sector')->get();

        return view('backend.users.index', compact('users'));
    }

    
    public function create()
    {
        $sectors = Sector::all();
        return view('backend.users.create', compact('sectors'));
    }

    
    public function store(Request $request)
    {
        $request->validate([
            'name'      => 'required|string|max:255',
            'email'     => 'required|email|unique:users,email',
            'role'      => 'required|in:admin,manager,user',
            'sector_id' => 'nullable|exists:sectors,id',
            'image'     => 'nullable|image',
            'position'  => 'nullable|string|max:100',
            'birthday'  => 'nullable|date',
        ]);


        $password = Str::random(10);
        $imagePath = null;

        if ($request->hasFile('image')) {
            $imagePath = $request->file('image')->store('users', 'public');
        }

        $user = \App\Models\User::create([
            'name'       => $request->name,
            'email'      => $request->email,
            'password'   => Hash::make($password),
            'image'      => $imagePath,
            'position'   => $request->position,
            'birthday'   => $request->birthday,
            'role'       => $request->role,
            'sector_id'  => $request->sector_id,
        ]);


        // Enviar e-mail com senha
        Mail::to($user->email)->send(new UsuarioCriado($user, $password));

        return redirect()->route('users.index')->with('success', 'Usuário cadastrado e e-mail enviado!');
    }


    public function edit(User $user)
    {
        $sectors = Sector::all();
        return view('backend.users.edit', compact('user', 'sectors'));
    }



    public function update(Request $request, User $user)
    {
        $request->validate([
            'name'      => 'required|string|max:255',
            'email'     => 'required|email|unique:users,email,' . $user->id,
            'role'      => 'required|in:admin,manager,user',
            'sector_id' => 'nullable|exists:sectors,id',
            'image'     => 'nullable|image',
            'position'  => 'nullable|string|max:100',
            'birthday'  => 'nullable|date',
            'password'  => 'nullable|min:6|confirmed',
        ]);

        if ($request->hasFile('image')) {
            if ($user->image) {
                Storage::disk('public')->delete($user->image);
            }
            $user->image = $request->file('image')->store('users', 'public');
        }

        $user->name      = $request->name;
        $user->email     = $request->email;
        $user->position  = $request->position;
        $user->birthday  = $request->birthday;
        $user->role      = $request->role;
        $user->sector_id = $request->sector_id;

        if ($request->filled('password')) {
            $user->password = Hash::make($request->password);
        }

        $user->save();

        return redirect()->route('users.index')->with('success', 'Usuário atualizado com sucesso!');
    }


    public function destroy(User $user)
    {

        $user->delete();

        return redirect()->route('users.index')->with('success', 'Usuário excluído com sucesso!');
    }


}
