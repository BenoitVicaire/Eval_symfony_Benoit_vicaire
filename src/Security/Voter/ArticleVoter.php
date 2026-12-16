<?php

namespace App\Security\Voter;

use App\Entity\Article;
use Symfony\Bundle\SecurityBundle\Security;
use Symfony\Component\Security\Core\Authentication\Token\TokenInterface;
use Symfony\Component\Security\Core\Authorization\Voter\Vote;
use Symfony\Component\Security\Core\Authorization\Voter\Voter;


/*
* Seul un admin ou l'auteur d'un article peux le modifier/supprimer 
**/
class ArticleVoter extends Voter
{
    public function __construct(private readonly Security $security)
    {
    }

    protected function supports(string $attribute, mixed $subject): bool
    {
        return 'ARTICLE_EDIT' === $attribute && $subject instanceof Article;
    }

    protected function voteOnAttribute(string $attribute, mixed $subject, TokenInterface $token, ?Vote $vote = null): bool
    {
        $user = $token->getUser();

        if (null === $user) {
            return false;
        }

        return $subject->getAuthor() === $user || $this->security->isGranted('ROLE_ADMIN');
    }
}