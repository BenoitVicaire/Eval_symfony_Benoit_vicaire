<?php

namespace App\Controller;

use App\Entity\Article;
use App\Repository\CategoryRepository;
use App\Service\ArticleService;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\HttpKernel\Attribute\MapQueryParameter;
use Symfony\Component\Routing\Attribute\Route;

final class ArticleController extends AbstractController
{
    #[Route('/', name: 'article_index', methods: ['GET'])]
    public function index(
		ArticleService $articleService,
		CategoryRepository $categories,
		#[MapQueryParameter] ?int $category = null,
	): Response
    {
		$selected = null;
		if ($category !== null){
			$selected = $categories->find($category)
				?? throw $this->createNotFoundException('Catégorie introuvable.');
		}
        return $this->render('article/index.html.twig', [
            'articles' => $articleService->getArticles($selected),
			'categories' => $categories->findBy([], ['name' => 'ASC']),
			'selected' => $selected
        ]);
    }
	#[Route('/article/{id:article}', name: 'article_show', requirements:['id' => '\d+'], methods: ['GET'])]
	public function show(Article $article): Response
		{
			return $this->render('article/show.html.twig', [
				'Article' => $article
				]);
		}
}
