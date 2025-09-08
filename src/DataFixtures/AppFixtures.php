<?php

namespace App\DataFixtures;

use App\Entity\Product;
use Doctrine\Bundle\FixturesBundle\Fixture;
use Doctrine\Persistence\ObjectManager;

// Simple fixtures to populate demo products
class AppFixtures extends Fixture
{
    public function load(ObjectManager $manager)
    {
        for ($i = 1; $i <= 5; $i++) {
            $p = new Product();
            $p->setName('Demo Product '.$i);
            $p->setDescription('This is a demo description for product '.$i.'.');
            $p->setPrice(number_format(9.99 * $i, 2, '.', ''));
            $manager->persist($p);
        }

        $manager->flush();
    }
}
