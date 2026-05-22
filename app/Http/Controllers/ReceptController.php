<?php

namespace App\Http\Controllers;

use App\Models\Recept;
use Illuminate\Http\Request;

class ReceptController extends Controller
{
    public function index()
    {
        return response()->json(
            Recept::with('kategoria')->get()
        );
    }

    public function szures($kat_id)
    {
        return response()->json(
            Recept::with('kategoria')
                ->where('kat_id', $kat_id)
                ->get()
        );
    }

    public function store(Request $request)
    {
        return response()->json(
            Recept::create($request->all()),
            201
        );
    }

    public function destroy($id)
    {
        Recept::findOrFail($id)->delete();
        return response()->json(['message' => 'Törölve']);
    }
}
