<?php

namespace App\DataFixtures;

use Doctrine\Bundle\FixturesBundle\Fixture;
use Doctrine\Persistence\ObjectManager;
use App\Factory\AuteurFactory;
use App\Factory\EditeurFactory;
use App\Factory\LivreFactory;
use App\Factory\UtilisateurFactory;
use App\Factory\CommentaireFactory;

class AppFixtures extends Fixture
{
    public function load(ObjectManager $manager): void
    {
        AuteurFactory::createMany(10);
        EditeurFactory::createMany(5);
        // UtilisateurFactory::createMany(2);
        LivreFactory::createMany(14);
        // CommentaireFactory::createMany(10);
    }
}
