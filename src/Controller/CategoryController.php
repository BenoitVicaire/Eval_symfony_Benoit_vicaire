<?php

namespace App\Controller;

use App\Entity\Category;
use App\Form\CategoryType;
use App\Service\CategoryService;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\ExpressionLanguage\Expression;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Security\Http\Attribute\IsCsrfTokenValid;
use Symfony\Component\Security\Http\Attribute\IsGranted;

#[IsGranted('ROLE_ADMIN')]
final class CategoryController extends AbstractController
{
    #[Route('/admin/categories', name: 'category_index', methods: ['GET', 'POST'])]
    public function index(Request $request, CategoryService $categoryService): Response
    {
        $category = new Category();
        $form = $this->createForm(CategoryType::class, $category);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $categoryService->create($category);
            $this->addFlash('success', 'Catégorie créée.');

            return $this->redirectToRoute('category_index');
        }

        return $this->render('category/index.html.twig', [
            'categories' => $categoryService->getCategories(),
            'form' => $form,
        ]);
    }

    #[Route('/admin/categories/{id:category}/delete', name: 'category_delete', requirements: ['id' => '\d+'], methods: ['POST'])]
    #[IsCsrfTokenValid(new Expression('"delete-category" ~ args["category"].getId()'))]
    public function delete(Category $category, CategoryService $categoryService): Response
    {
        if ($categoryService->delete($category)) {
            $this->addFlash('success', 'Catégorie supprimée.');
        } else {
            $this->addFlash('error', 'Cette catégorie est utilisée par un article.');
        }

        return $this->redirectToRoute('category_index');
    }
}
