<?php

namespace App\Service;

use App\Entity\User;
use App\Repository\UserRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Component\PasswordHasher\Hasher\UserPasswordHasherInterface;

class UserService
{
	public function __construct(
		private readonly UserRepository $userRepository,
		private readonly EntityManagerInterface $em,
		private readonly UserPasswordHasherInterface $hasher
	){}

	public function register(User $user, string $plainPassword): void
	{
		$user->setRoles(['ROLE_USER']);
		$user->setPassword($this->hasher->hashPassword($user, $plainPassword));

		$this->em->persist($user);
		$this->em->flush();
	}
}