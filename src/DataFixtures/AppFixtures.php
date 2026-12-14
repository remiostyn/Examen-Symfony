<?php

namespace App\DataFixtures;

use App\Entity\Car;
use App\Entity\Image;
use Doctrine\Bundle\FixturesBundle\Fixture;
use Doctrine\Persistence\ObjectManager;
use Faker\Factory;

class AppFixtures extends Fixture
{
    public function load(ObjectManager $manager): void
    {
        $faker = Factory::create('fr_BE');

        $cars = [
            ['Volkswagen', 'Golf 1.5 TSI', 1498, 130, 'Essence', 'Manuelle', 2021, 48200, 19900, 'golf'],
            ['Peugeot', '208 1.2 PureTech', 1199, 100, 'Essence', 'Manuelle', 2020, 61500, 13450, '208'],
            ['BMW', '320d Touring', 1995, 190, 'Diesel', 'Automatique', 2019, 112000, 22900, 'bmw'],
            ['Toyota', 'RAV4 2.5 Hybrid', 2487, 218, 'Hybride', 'Automatique', 2022, 35800, 33500, 'rav4'],
            ['Tesla', 'Model 3', 0, 283, 'Électrique', 'Automatique', 2022, 41000, 28900, 'tesla'],
            ['Volvo', 'V60 D3', 1969, 150, 'Diesel', 'Automatique', 2018, 134500, 17250, 'volvo'],
        ];
        $captions = ['arriere' => 'Vue arrière', 'interieur' => 'Intérieur'];
        $options = ['GPS', 'Caméra de recul', 'Sièges chauffants', 'Régulateur de vitesse', 'Climatisation automatique', 'Toit ouvrant', 'Bluetooth'];

        foreach ($cars as [$brand, $model, $displacement, $power, $fuel, $transmission, $year, $km, $price, $picture]) {
            $car = new Car();
            $car->setBrand($brand)
                ->setModel($model)
                ->setDisplacement($displacement)
                ->setPower($power)
                ->setFuel($fuel)
                ->setTransmission($transmission)
                ->setYear($year)
                ->setKm($km)
                ->setPrice($price)
                ->setOwners($faker->numberBetween(1, 3))
                ->setDescription(join("\n\n", $faker->paragraphs(3)))
                ->setOptions(join("\n", $faker->randomElements($options, 4)))
                ->setCoverImage("demo/".$picture.".jpg");

            foreach ($captions as $name => $caption) {
                $image = new Image();
                $image->setFileName("demo/".$picture."-".$name.".jpg")
                    ->setCaption($caption);
                $car->addImage($image);
            }

            $manager->persist($car);
        }

        $manager->flush();
    }
}
