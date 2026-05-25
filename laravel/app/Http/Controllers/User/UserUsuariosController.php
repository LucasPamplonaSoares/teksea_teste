<?php
namespace App\Http\Controllers\User;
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


class UserUsuariosController extends Controller
{
    public function edit()
    {
        $conta = auth()->user();
        $sectors = Sector::all();
        return view('user.users.edit', compact('conta','sectors'));
    }

    public function update(Request $request)
    {
        $user = auth()->user();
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


}
