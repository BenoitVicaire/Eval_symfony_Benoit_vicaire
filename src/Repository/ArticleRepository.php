<?php

namespace App\Repository;

use App\Entity\Article;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;
use App\Entity\Category;
use App\Entity\User;

/**
 * @extends ServiceEntityRepository<Article>
 */
class ArticleRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, Article::class);
    }

	/**
	 * Retourne la liste de tout les articles
	 * @return Article[]
	 */
	public function findLatest():array
	{
		return $this->createQueryBuilder('a')
		->orderBy('a.createdAt','DESC')
		->getQuery()
		->getResult();
	}

	/**
	 * Recherche les articles d'une catégories, du plus récent au plus ancien
	 * 
	 * @param Category $category la catégorie sélectionnée
	 * 
	 * @return Article[]
	 */
	public function findByCategory(Category $category): array
	{
		return $this->createQueryBuilder('a')
		->innerJoin('a.categories', 'c')
		->andWhere('c = :category')
		->setParameter('category', $category)
		->orderBy('a.createdAt','DESC')
		->getQuery()
		->getResult();
	}

	/**
	 * Cherche la liste des articles écris par un Utilisateur
	 * 
	 * @param User $user un utilisateur
	 * 
	 * @return Article[]
	 */
	public function findByAuthor(User $user): array
	{
		return $this->createQueryBuilder('a')
		->andWhere('a.author = :user')
		->setParameter('user', $user)
		->orderBy('a.createdAt', 'DESC')
		->getQuery()
		->getResult();
	}

}
