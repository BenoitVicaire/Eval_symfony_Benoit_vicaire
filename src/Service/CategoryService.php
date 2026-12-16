<?php

namespace App\Service;

use App\Entity\Category;
use App\Repository\CategoryRepository;
use Doctrine\ORM\EntityManagerInterface;

class CategoryService
{
    public function __construct(
        private readonly CategoryRepository $categories,
        private readonly EntityManagerInterface $em,
    ) {
    }

    /** @return Category[] */
    public function getCategories(): array
    {
        return $this->categories->findBy([], ['name' => 'ASC']);
    }

    public function create(Category $category): void
    {
        $this->em->persist($category);
        $this->em->flush();
    }

    /**
	 * Supprime la categorie indiqué, sauf si au moins un article l'utilise
	 * @param Category $category la catégorie à supprimer
	 * 
	 * @return bool false si la suppression est refusée
     */
    public function delete(Category $category): bool
    {
        if (!$category->getArticles()->isEmpty()) {
            return false;
        }

        $this->em->remove($category);
        $this->em->flush();

        return true;
    }
}
