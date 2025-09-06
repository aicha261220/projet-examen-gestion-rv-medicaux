<?php

namespace App\Http\Controllers\Api;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class AuthController extends Controller
{
    public function register(Request $r){
        $data = $r->validate([
            'name'=>'required','email'=>'required|email|unique:users','password'=>'required|min:6',
            'role'=>'required|in:patient,medecin'
        ]);
        $user = User::create([
            'name'=>$data['name'],'email'=>$data['email'],'password'=>bcrypt($data['password'])
        ]);
        $user->assignRole($data['role']);

        if($user->hasRole('patient')){
            Patient::create(['user_id'=>$user->id]);
        } else {
            $spec = Specialite::first();
            Medecin::create(['user_id'=>$user->id,'specialite_id'=>$spec->id]);
        }
        $token = $user->createToken('api')->plainTextToken;
        return response()->json(['user'=>$user,'token'=>$token]);
    }

    public function login(Request $r){
        $r->validate(['email'=>'required|email','password'=>'required']);
        $user = User::where('email',$r->email)->first();
        if(!$user || !Hash::check($r->password,$user->password)){
            return response()->json(['message'=>'Identifiants invalides'],401);
        }
        $token = $user->createToken('api')->plainTextToken;
        return response()->json(['user'=>$user,'token'=>$token]);
    }

    public function me(Request $r){
        return $r->user()->load(['medecin.specialite','patient']);
    }
}

