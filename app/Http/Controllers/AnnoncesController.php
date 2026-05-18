<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class AnnoncesController extends Controller
{
   // Affiche la liste des annonces
    public function index()
    {
        $annonces = [
            [
                'titre' => 'Appartement à Dakar',
                'description' => 'Bel appartement de 3 pièces à louer à Dakar.',
                'prix' => 500000,
                'image' => 'https://images.unsplash.com/photo-1568605114967-8130f3a36994'
            ],
            [
                'titre' => 'Maison à Thiès',
                'description' => 'Spacieuse maison de 5 pièces à vendre à Thiès.',
                'prix' => 300000,
                'image' => 'https://images.unsplash.com/photo-1570129477492-45c003edd2be'
            ],
            [
                'titre' => 'Studio à Saly',
                'description' => 'Charmant studio meublé à louer à Saly.',
                'prix' => 200000,
                'image' => 'https://images.unsplash.com/photo-1600585154526-990dced4db0d'
            ]
        ];

        return view('annonces.index', compact('annonces'));
    }

    // Affiche les détails d'une annonce
    public function show()
    {
        $annonce = [
            'titre' => 'Appartement à Dakar',
            'description' => 'Bel appartement de 3 pièces à louer à Dakar. Proche de toutes commodités.',
            'prix' => 500000,
            'image' => 'https://images.unsplash.com/photo-1568605114967-8130f3a36994',
            'agence' => [
                'nom' => 'Agence ImmoDakar',
                'contact' => '+221 77 123 45 67'
            ]
        ];

        return view('annonces.show', compact('annonce'));
    }   
}
