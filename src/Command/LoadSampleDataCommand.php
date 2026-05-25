<?php

namespace App\Command;

use App\Entity\Category;
use App\Entity\Product;
use App\Entity\User;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Component\Console\Attribute\AsCommand;
use Symfony\Component\Console\Command\Command;
use Symfony\Component\Console\Input\InputInterface;
use Symfony\Component\Console\Output\OutputInterface;
use Symfony\Component\PasswordHasher\Hasher\UserPasswordHasherInterface;

#[AsCommand(name: 'app:load-sample-data')]
class LoadSampleDataCommand extends Command
{
    public function __construct(
        private EntityManagerInterface $entityManager,
        private UserPasswordHasherInterface $passwordHasher
    ) {
        parent::__construct();
    }

    protected function execute(InputInterface $input, OutputInterface $output): int
    {
        $categoriesData = [
            ['Smartphones', 'smartphones'],
            ['Ordinateurs', 'ordinateurs'],
            ['Accessoires', 'accessoires'],
        ];

        $categories = [];

        foreach ($categoriesData as [$name, $slug]) {
            $category = $this->entityManager->getRepository(Category::class)->findOneBy(['slug' => $slug]);

            if (!$category) {
                $category = new Category();
                $category->setName($name);
                $category->setSlug($slug);
                $this->entityManager->persist($category);
            }

            $categories[$slug] = $category;
        }

        $productsData = [
            ['iPhone 15', 'smartphones', 9500, 'Smartphone performant avec un design moderne.'],
            ['Samsung Galaxy', 'smartphones', 7200, 'Téléphone Android avec un bon écran.'],
            ['PC Portable HP', 'ordinateurs', 6800, 'Ordinateur portable pour études et travail.'],
            ['MacBook Air', 'ordinateurs', 12500, 'Ordinateur léger et rapide.'],
            ['Casque Bluetooth', 'accessoires', 450, 'Casque sans fil avec bonne autonomie.'],
            ['Clavier mécanique', 'accessoires', 650, 'Clavier confortable pour développeurs.'],
        ];

        foreach ($productsData as [$name, $categorySlug, $price, $description]) {
            $product = $this->entityManager->getRepository(Product::class)->findOneBy(['name' => $name]);

            if (!$product) {
                $product = new Product();
                $product->setName($name);
                $product->setCategory($categories[$categorySlug]);
                $product->setPrice($price);
                $product->setDescription($description);
                $product->setImage('/images/product.svg');
                $this->entityManager->persist($product);
            }
        }

        $admin = $this->entityManager->getRepository(User::class)->findOneBy(['email' => 'admin@test.com']);

        if (!$admin) {
            $admin = new User();
            $admin->setFullName('Admin Test');
            $admin->setEmail('admin@test.com');
            $admin->setRoles(['ROLE_ADMIN']);
            $admin->setPassword($this->passwordHasher->hashPassword($admin, 'password'));
            $this->entityManager->persist($admin);
        }

        $this->entityManager->flush();

        $output->writeln('Données ajoutées.');

        return Command::SUCCESS;
    }
}
