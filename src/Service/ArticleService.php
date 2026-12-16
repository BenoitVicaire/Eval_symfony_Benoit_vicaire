<?php

namespace App\Service;

use App\Entity\Category;
use App\Entity\Article;
use App\Repository\ArticleRepository;

class ArticleService
{
	public function __construct(
		private readonly ArticleRepository $articles
	)
	{}

	/**
	 * @return Article[]
	 */
	public function getArticles(?Category $category = null): array
	{
		return $category
			? $this->articles->findByCategory($category)
			:$this->articles->findLatest();
	}
}