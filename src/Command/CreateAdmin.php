<?php

namespace App\Command;

use App\Entity\User;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Component\Console\Attribute\AsCommand;
use Symfony\Component\Console\Command\Command;
use Symfony\Component\Console\Style\SymfonyStyle;
use Symfony\Component\PasswordHasher\Hasher\UserPasswordHasherInterface;
use Symfony\Component\Validator\Validator\ValidatorInterface;

#[AsCommand(name: 'app:create-admin', description: 'Crée un compte administrateur')]
class CreateAdmin
{
    public function __construct(
        private readonly EntityManagerInterface $entityManager,
        private readonly UserPasswordHasherInterface $hasher,
        private readonly ValidatorInterface $validator,
    ) {
    }

	// Methode permétant de créer un Admin en ligne de CMD.
    public function __invoke(SymfonyStyle $io): int
    {
        $email = (string) $io->ask('E-mail');
        $username = (string) $io->ask('Nom d\'utilisateur');
        $password = (string) $io->askHidden('Mot de passe (8 caractères minimum)');
		$confirmPassword = (string) $io->askHidden('Confirmation du mot de passe');

        if (mb_strlen($password) < 8) {
            $io->error('Le mot de passe doit contenir au moins 8 caractères.');

            return Command::FAILURE;
        }

		if($password !== $confirmPassword){
			$io->error('Les deux mots de passe ne coincide pas.');

			return Command::FAILURE;
		}

        $user = (new User())
            ->setEmail($email)
            ->setUsername($username)
            ->setRoles(['ROLE_ADMIN']);
        $user->setPassword($this->hasher->hashPassword($user, $password));

        $errors = $this->validator->validate($user);
        if (count($errors) > 0) {
            foreach ($errors as $error) {
                $io->error($error->getMessage());
            }

            return Command::FAILURE;
        }

        $this->entityManager->persist($user);
        $this->entityManager->flush();

        $io->success('Compte administrateur créé.');

        return Command::SUCCESS;
    }
}