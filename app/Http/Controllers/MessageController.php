<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class MessageController extends Controller
{
    public function index()
    {

        // Liste des messages
        $messages = [

            [
                'nom' => 'Agence Dakar Immo',
                'message' => 'Bonjour, votre demande a été reçue.'
            ],

            [
                'nom' => 'Bailleur Sénégal',
                'message' => 'Le logement est toujours disponible.'
            ],

            [
                'nom' => 'Locataire Mamadou',
                'message' => 'Je suis intéressé par la maison.'
            ]

        ];

        // Retour vers la vue
        return view('messages.index', compact('messages'));
    }
}