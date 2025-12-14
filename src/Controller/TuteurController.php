<?php
namespace App\Controller;
use Symfony\Component\HttpFoundation\Response;
use Twig\Environment;
use Symfony\Component\Routing\Attribute\Route;

class TuteurController {
    #[Route('/liste')]
    public function index(Environment $twig):Response{
         $tuteurs = [
            [
                'id' => 1,
                'nom' => 'Johnson', 'prenom' => 'Paul',
                'entreprise' => 'Acme',
                'email' => 'paul.johnson@acme.com',
                'telephone' => '06 00 00 00 01',
                'etudiants' => [
                    ['nom' => 'Martin', 'prenom' => 'Léa', 'sujet' => 'Détection d’anomalies sur flux
                    bancaires'],
                    ['nom' => 'Durand', 'prenom' => 'Noah', 'sujet' => 'Dashboard risques crédit']
                ]
            ],
            [
                'id' => 2,
                'nom' => 'Walberg', 'prenom' => 'Mark',
                'entreprise' => 'Globex',
                'email' => 'mark.walberg@globex.com',
                'telephone' => '06 00 00 00 02',
                'etudiants' => []
            ]
        ];
        $html = $twig->render('index.html.twig', [
            "tuteurs" => $tuteurs
        ]);
        return new Response($html);
    }

    #[Route('/tuteur_show/{id}')]
    public function show($id, Environment $twig){
        $html = $twig->render('show.html.twig', [
            "id" => $id
        ]);
        return new Response($html);
    }
}