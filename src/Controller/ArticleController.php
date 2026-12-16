<?php

namespace App\Controller;

use App\Entity\Article;
use App\Form\ArticleType;
use App\Repository\CategoryRepository;
use App\Service\ArticleService;
use App\Service\CategoryService;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\ExpressionLanguage\Expression;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\HttpKernel\Attribute\MapQueryParameter;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Security\Http\Attribute\IsCsrfTokenValid;
use Symfony\Component\Security\Http\Attribute\IsGranted;

final class ArticleController extends AbstractController
{
	#[Route('/', name: 'article_index', methods: ['GET'])]
	public function index(
		ArticleService $articleService,
		CategoryService $categoryService,
		CategoryRepository $categories,
		#[MapQueryParameter] ?int $category = null,
	): Response {
		$selected = null;
		if ($category !== null) {
			$selected = $categories->find($category)
				?? throw $this->createNotFoundException('Catégorie introuvable.');
		}
		return $this->render('article/index.html.twig', [
			'articles' => $selected
				? $articleService->getArticlesByCategory($selected)
				: $articleService->getArticles(),
			'categories' => $categoryService->getCategories(),
			'selected' => $selected
		]);
	}
	#[Route('/article/{id:article}', name: 'article_show', requirements: ['id' => '\d+'], methods: ['GET'])]
	public function show(Article $article): Response
	{
		return $this->render('article/show.html.twig', [
				'article' => $article
		]);
	}

	#[Route('/article/create', name: 'article_create', methods: ['POST', 'GET'])]
	#[IsGranted('ROLE_USER')]
	public function create(Request $request, ArticleService $articleService): Response
	{
		$article = new Article();
		$form = $this->createForm(ArticleType::class, $article);
		$form->handleRequest($request);

		if ($form->isSubmitted() && $form->isValid()) {
			$articleService->create($article, $this->getUser());
			$this->addFlash('success', 'Article crée.');

			return $this->redirectToRoute('article_show', [
				'id' => $article->getId()
			]);
		}
		return $this->render('article/form.html.twig', [
			'form' => $form,
			'isEdit' => false
		]);
	}

	#[Route('/article/update/{id:article}', name: 'article_update', methods: ['POST', 'GET'], requirements: ['id' => '\d+'])]
	#[IsGranted('ARTICLE_EDIT', subject: 'article')]
	public function update(Request $request, ArticleService $articleService, Article $article): Response
	{
		$form = $this->createForm(ArticleType::class, $article);
		$form->handleRequest($request);

		if ($form->isSubmitted() && $form->isValid()) {
			$articleService->update();
			$this->addFlash('success', 'Article modifié');

			return $this->redirectToRoute('article_show', [
				'id' => $article->getId()
			]);
		}
		return $this->render('article/form.html.twig', [
			'form' => $form,
			'isEdit' => true
		]);
	}

	#[Route('/article/delete/{id:article}', name: 'article_delete', methods: ['POST'], requirements: ['id' => '\d+'])]
	#[IsGranted('ARTICLE_EDIT', subject: 'article')]
	#[IsCsrfTokenValid(new Expression('"delete" ~ args["article"].getId()'))]
	public function delete(ArticleService $articleService, Article $article): Response
	{
		$articleService->delete($article);
		$this->addFlash('success', 'Article supprimé.');

		return $this->redirectToRoute('article_index');
	}

	#[Route('/article/myArticles', name: 'my_article', methods: ['GET'])]
	#[IsGranted('ROLE_USER')]
	public function myArticles(ArticleService $articleService): Response
	{
		$author = $this->getUser();

		return $this->render('article/my_article.html.twig', [
			'articles' => $articleService->getArticlesByAuthor($author)
		]);
	}
}
