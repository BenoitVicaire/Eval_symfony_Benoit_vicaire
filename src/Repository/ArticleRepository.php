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

//    /**
//     * @return Article[] Returns an array of Article objects
//     */
//    public function findByExampleField($value): array
//    {
//        return $this->createQueryBuilder('a')
//            ->andWhere('a.exampleField = :val')
//            ->setParameter('val', $value)
//            ->orderBy('a.id', 'ASC')
//            ->setMaxResults(10)
//            ->getQuery()
//            ->getResult()
//        ;
//    }

//    public function findOneBySomeField($value): ?Article
//    {
//        return $this->createQueryBuilder('a')
//            ->andWhere('a.exampleField = :val')
//            ->setParameter('val', $value)
//            ->getQuery()
//            ->getOneOrNullResult()
//        ;
//    }
	/**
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
