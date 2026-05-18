<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class LocataireController extends Controller
{
    public function index()
    {

        // Biens achetés
        $biensAchetes = [

            [
                'nom' => 'Appartement Dakar',
                'prix' => 250000
            ],

            [
                'nom' => 'Studio Thiès',
                'prix' => 150000
            ]

        ];

        // Biens likés
        $biensLikes = [

            [
                'nom' => 'Villa Saly',
                'prix' => 500000
            ],

            [
                'nom' => 'Maison Rufisque',
                'prix' => 300000
            ]

        ];

        return view('locataire', compact(
            'biensAchetes',
            'biensLikes'
        ));
    }
}