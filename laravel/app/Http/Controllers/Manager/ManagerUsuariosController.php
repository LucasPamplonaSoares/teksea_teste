<?php

namespace App\Http\Controllers\Manager;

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


class ManagerUsuariosController extends Controller
{
   
    public function index()
    {
        $users = User::with('sector')->where('sector_id', auth()->user()->sector_id)->get();

        return view('manager.users.index', compact('users'));
    }

    
    public function create()
    {
        $sectors = Sector::all();
        return view('manager.users.create', compact('sectors'));
    }

    
    public function store(Request $request)
    {
        $request->validate([
            'name'      => 'required|string|max:255',
            'email'     => 'required|email|unique:users,email',
            'role'      => 'required|in:admin,manager,user',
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
            'sector_id'  => auth()->user()->sector_id,
        ]);


        // Enviar e-mail com senha
        Mail::to($user->email)->send(new UsuarioCriado($user, $password));

        return redirect()->route('usuarios.index')->with('success', 'Usuário cadastrado e e-mail enviado!');
    }


    public function edit(User $usuario)
    {
        return view('manager.users.edit', compact('usuario'));
    }


    
    public function update(Request $request, User $user)
    {
        $user = Auth::user();

        $request->validate([
            'name'     => 'required|string|max:255',
            'email'    => 'required|email|unique:users,email,' . $user->id,
            'image'    => 'nullable|image',
            'position' => 'nullable|string|max:100',
            'birthday' => 'nullable|date',
            'password' => 'nullable|min:6|confirmed',
        ]);

        if ($request->hasFile('image')) {
            if ($user->image) {
                Storage::disk('public')->delete($user->image);
            }
            $user->image = $request->file('image')->store('users', 'public');
        }

        $user->name     = $request->name;
        $user->email    = $request->email;
        $user->position = $request->position;
        $user->birthday = $request->birthday;

        if ($request->filled('password')) {
            $user->password = Hash::make($request->password);
        }

        $user->save();

        return back()->with('success', 'Dados atualizados com sucesso!');
    }


    public function destroy(User $usuario)
    {

        $usuario->delete();

        return redirect()->route('usuarios.index')->with('success', 'Usuário excluído com sucesso!');
    }


}
