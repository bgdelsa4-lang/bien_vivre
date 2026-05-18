<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class MaisonController extends Controller
{
    public function index()
    {

        $maisons = [

            [
                'image' => 'https://images.unsplash.com/photo-1568605114967-8130f3a36994',
                'nom' => 'Villa moderne',
                'ville' => 'Dakar',
                'prix' => 500000
            ],

            [
                'image' => 'https://images.unsplash.com/photo-1570129477492-45c003edd2be',
                'nom' => 'Maison familiale',
                'ville' => 'Thiès',
                'prix' => 300000
            ],

            [
                'image' => 'https://images.unsplash.com/photo-1600585154526-990dced4db0d',
                'nom' => 'Appartement luxe',
                'ville' => 'Saly',
                'prix' => 700000
            ]

        ];

        return view('maisons.index', compact('maisons'));
    }
}