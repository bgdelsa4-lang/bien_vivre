<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index()
    {
        // Récupération du rôle
        $role = session('role', 'bailleur');

        // Tableau des statistiques
        $stats = [];

        // Bailleur
        if($role == 'bailleur')
        {
            $stats = [

                [
                    'val' => 4,
                    'label' => 'Agences'
                ],

                [
                    'val' => 6,
                    'label' => 'Annonces'
                ],

                [
                    'val' => 2,
                    'label' => 'Locataires'
                ]

            ];
        }

        // Agence
        elseif($role == 'agence')
        {
            $stats = [

                [
                    'val' => 6,
                    'label' => 'Mes annonces'
                ],

                [
                    'val' => 89,
                    'label' => 'Clients'
                ],

                [
                    'val' => 3,
                    'label' => 'Visites'
                ]

            ];
        }

        // Locataire
        else
        {
            $stats = [

                [
                    'val' => 12,
                    'label' => 'Annonces vues'
                ],

                [
                    'val' => 4,
                    'label' => 'Favoris'
                ],

                [
                    'val' => 7,
                    'label' => 'Messages'
                ]

            ];
        }

        // Dernières annonces
        $recentListings = [

            [
                'title' => 'Appartement à Dakar',
                'city' => 'Dakar',
                'price' => 250000
            ],

            [
                'title' => 'Studio moderne',
                'city' => 'Thiès',
                'price' => 150000
            ],

            [
                'title' => 'Maison familiale',
                'city' => 'Saint-Louis',
                'price' => 300000
            ]

        ];

        // Activités récentes
        $activities = [

            [
                'text' => 'Nouvelle annonce publiée'
            ],

            [
                'text' => 'Un utilisateur a envoyé un message'
            ],

            [
                'text' => 'Une visite a été programmée'
            ]

        ];

        // Retour vers la vue
        return view('dashboard', compact(
            'stats',
            'recentListings',
            'activities'
        ));
    }
}