<?php
namespace App\Controller;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\HttpFoundation\Request;

class MainController {
    #[Route('/index')]
    public function index():Response{
        return new Response('<html>
            <body>
                Votre premiere page
            </body>
        </html>');
    }

    #[Route(path: '/bonjour/{nom}', requirements:['nom' => '[A-Za-z]+' ] , methods: ['GET'],defaults : [ "nom" => "INCONNU"])]
    public function indexBis($nom): Response{
        return new Response("Bonjour $nom ");
    }


    public static function indexter($id):Response{
        return new Response("Id de la page ${id}");
    }
}