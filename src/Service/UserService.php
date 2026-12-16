<?php

namespace App\Service;

use App\Entity\User;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Component\PasswordHasher\Hasher\UserPasswordHasherInterface;

class UserService
{
	public function __construct(
		private readonly EntityManagerInterface $em,
		private readonly UserPasswordHasherInterface $hasher
	){}

	/**
	 * Enregistre un utilisateur en BDD, hash le password et lui attribu le role 'ROLE_USER'
	 * 
	 * @param User $user  l'utilisateur a créer
	 * @param string $plainPassword le mot de passe en clair a hasher 
	 * 
	 */
	public function register(User $user, string $plainPassword): void
	{
		$user->setRoles(['ROLE_USER']);
		$user->setPassword($this->hasher->hashPassword($user, $plainPassword));

		$this->em->persist($user);
		$this->em->flush();
	}
}