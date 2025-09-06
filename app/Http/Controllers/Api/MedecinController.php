<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class MedecinController extends Controller
{
    public function index(Request $r)
    {
        $q = Medecin::with('user','specialite')
            ->when($r->specialite, fn($qq)=>$qq->whereHas('specialite', fn($s)=>$s->where('nom','ilike','%'.$r->specialite.'%')))
            ->when($r->ville, fn($qq)=>$qq->where('ville','ilike','%'.$r->ville.'%'))
            ->when($r->nom, fn($qq)=>$qq->whereHas('user', fn($u)=>$u->where('name','ilike','%'.$r->nom.'%')))
            ->paginate(10);
        return response()->json($q);
    }
}

