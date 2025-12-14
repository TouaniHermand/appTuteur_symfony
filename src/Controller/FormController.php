<?php

namespace App\Controller;

use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Twig\Environment;

class FormController {
    #[Route(path: "/hello/{prenom}", defaults: ['prenom' => 'INCONNU'], requirements: ['prenom' => '[A-Z]+'] )]
    public function hello($prenom, Environment $twig): Response{
        $html = $twig->render("hello.html.twig",[
            'prenom' => $prenom ]);

        return new Response("$html");
    }

    #[Route('/tuteurs')]
    public function liste(Environment $twig){
        $tuteurs = array(
            array(
                "nom"=> "Johnsohn",
                "prenom"=> "Paul",
            ),
            array(
                "nom"=> "Walbert",
                "prenom"=> "Mark"
            )
        );

        $html = $twig->render("tuteurs.html.twig", [
            "tuteurs" => $tuteurs
        ]);
        return new Response($html);
    }

    #[Route(path:'/search_tuteur', methods: ['GET', 'POST'])]
    public function verify(Request $request,Environment $twig){

        $tuteurs = array(
            array(
                "nom"=> "Johnsohn",
                "prenom"=> "Paul",
            ),
            array(
                "nom"=> "Walbert",
                "prenom"=> "Mark"
            )
        );

        $found = false;

        if($request->isMethod("POST")){
            $nom = $request->request->get('nom');
            foreach($tuteurs as $tuteur){
                if($tuteur['nom'] == $nom){
                    $found = true;
                    break;
                }
            }

            if($found){
                $result = "Le tuteur $nom existe bien";
            }else {
                $result = "Le tuteur $nom nexiste pas";
            }
        }

        $html = $twig->render("form.html.twig", [
            "result" => $result
        ]);
        return new Response($html);
    }
}
?>