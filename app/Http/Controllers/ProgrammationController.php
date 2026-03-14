<?php

namespace App\Http\Controllers;

use App\Models\programmation;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Throwable;

class ProgrammationController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        try {
            $validatedData = $request->validate([
                'code_ec' => 'required|exists:ec,code_ec',
                'num_salle' => 'required|exists:salle,num_salle',
                'code_pers' => 'required|exists:personnel,code_pers',
                'date' => 'required|date',
                'date_debut' => 'required|date',
                'date_fin' => 'required|date|after_or_equal:date_debut',
                'nbre_heure' => 'required|integer',
                'statut' => [
                    'required',
                    'string',
                    Rule::in(['EN COURS', 'EN ATTENTE', 'ACHEVER'])
                ]
            ]);
            $res = programmation::create($validatedData);
            return response()->json(
                ["message" => $res]
                ,
                201
            );
        } catch (Throwable $th) {
            return response()->json([
                'message' => $th->getMessage()
            ], 500);
        }
    }

    /**
     * Display the specified resource.
     */
    public function show(programmation $programmation)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, programmation $programmation)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(programmation $programmation)
    {
        //
    }
}
