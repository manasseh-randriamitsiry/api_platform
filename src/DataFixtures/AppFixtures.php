<?php

namespace App\DataFixtures;

use Doctrine\Bundle\FixturesBundle\Fixture;
use Doctrine\Persistence\ObjectManager;
use App\Factory\SellerFactory;

class AppFixtures extends Fixture
{
    public function load(ObjectManager $manager): void
    {
        SellerFactory::createMany(10);
    }
}
