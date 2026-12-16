<?php

namespace App\Service;

use App\Entity\Category;
use App\Entity\Article;
use App\Entity\User;
use App\Repository\ArticleRepository;
use Doctrine\ORM\EntityManagerInterface;

class ArticleService
{
	public function __construct(
		private readonly ArticleRepository $articles,
		private readonly EntityManagerInterface $em,
	) {}

	/**
	 * @return Article[]
	 */
	public function getArticles( ): array
	{
		return $this->articles->findLatest();
	}

	/**
	 * @return Article[]
	 */
	public function getArticlesByCategory(Category $category): array
	{
		return $this->articles->findByCategory($category);
	}

	/**
	 * @return Article[]
	 */
	public function getArticlesByAuthor(User $author):array
	{
		return $this->articles->findByAuthor($author);
	}

	/**
	 * L'auteur et la date de création sont définis coté serveur.
	 */
	public function create(Article $article, User $user): void
	{
		$article->setAuthor($user);
		$article->setCreatedAt(new \DateTimeImmutable());

		$this->em->persist($article);
		$this->em->flush();
	}

	public function update(): void
	{
		$this->em->flush();
	}


	public function delete(Article $article): void
	{
		$this->em->remove($article);
		$this->em->flush();
	}
}
