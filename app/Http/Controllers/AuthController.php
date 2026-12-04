<?php
namespace App\Http\Controllers;
use Illuminate\Http\Request; use Illuminate\Support\Facades\Auth;
class AuthController extends Controller { public function show(){return view('auth.login');} public function login(Request $r){$data=$r->validate(['usuario'=>'required|string','password'=>'required|string']); if(Auth::attempt($data)){$r->session()->regenerate();return redirect()->intended(route('dashboard'));} return back()->withErrors(['usuario'=>'El usuario o la contraseña no son correctos.'])->onlyInput('usuario');} public function logout(Request $r){Auth::logout();$r->session()->invalidate();$r->session()->regenerateToken();return redirect()->route('login');} }
