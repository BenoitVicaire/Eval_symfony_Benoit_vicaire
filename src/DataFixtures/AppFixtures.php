<?php

namespace App\DataFixtures;

use App\Entity\Article;
use App\Entity\Category;
use App\Entity\User;
use Doctrine\Bundle\FixturesBundle\Fixture;
use Doctrine\Persistence\ObjectManager;
use Symfony\Component\PasswordHasher\Hasher\UserPasswordHasherInterface;

class AppFixtures extends Fixture
{
    public function __construct(private readonly UserPasswordHasherInterface $hasher)
    {
    }

    public function load(ObjectManager $manager): void
    {
        $admin = $this->createUser('admin@example.com', 'admin', ['ROLE_ADMIN']);
        $user = $this->createUser('user@example.com', 'user', []);
        $manager->persist($admin);
        $manager->persist($user);

        $categories = [];
        foreach (['Symfony', 'PHP', 'Doctrine', 'Sécurité', 'DevOps'] as $name) {
            $category = (new Category())->setName($name);
            $manager->persist($category);
            $categories[$name] = $category;
        }

        foreach ([$admin, $user] as $author) {
            $article = (new Article())
                ->setTitle('Article de '.$author->getUsername())
                ->setContent('Contenu de démonstration.')
                ->setCreatedAt(new \DateTimeImmutable())
                ->setAuthor($author)
                ->addCategory($categories['Symfony'])
                ->addCategory($categories['PHP']);
            $manager->persist($article);
        }

        $manager->flush();
    }

    /** @param list<string> $roles */
    private function createUser(string $email, string $username, array $roles): User
    {
        $user = (new User())
            ->setEmail($email)
            ->setUsername($username)
            ->setRoles($roles);

        return $user->setPassword($this->hasher->hashPassword($user, 'Password123!'));
    }
}