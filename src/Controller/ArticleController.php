<?php

namespace App\Controller;

use App\Form\Type\FormulaireArticleType;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

final class ArticleController extends AbstractController
{
    #[Route('/', name: 'app_article')]
    public function index(): Response
    {
        $formulaireProduit = $this->createForm(FormulaireArticleType::class);
        return $this->render('article/liste.html.twig', [
            'formulaire_produit' => $formulaireProduit,
        ]);
    }
}

