<?php

namespace App\Form;

use App\Entity\Car;
use Symfony\Component\Form\Extension\Core\Type\ChoiceType;
use Symfony\Component\Form\Extension\Core\Type\CollectionType;
use Symfony\Component\Form\Extension\Core\Type\FileType;
use Symfony\Component\Form\Extension\Core\Type\IntegerType;
use Symfony\Component\Form\Extension\Core\Type\TextareaType;
use Symfony\Component\Form\Extension\Core\Type\TextType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;
use Symfony\Component\Validator\Constraints as Assert;

class CarType extends ApplicationType
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $builder
            ->add('brand', TextType::class, $this->getConfiguration("Marque", "Ex : Volkswagen"))
            ->add('model', TextType::class, $this->getConfiguration("Modèle", "Ex : Golf 1.5 TSI"))
            ->add('km', IntegerType::class, $this->getConfiguration("Kilométrage (km)", "Ex : 45000"))
            ->add('price', IntegerType::class, $this->getConfiguration("Prix (€)", "Ex : 18500"))
            ->add('owners', IntegerType::class, $this->getConfiguration("Nombre de propriétaires", "Ex : 1"))
            ->add('year', IntegerType::class, $this->getConfiguration("Année de mise en circulation", "Ex : 2021"))
            ->add('displacement', IntegerType::class, $this->getConfiguration("Cylindrée (cm³)", "Ex : 1498, 0 si électrique"))
            ->add('power', IntegerType::class, $this->getConfiguration("Puissance (ch)", "Ex : 130"))
            ->add('fuel', ChoiceType::class, [
                "label" => "Carburant",
                "placeholder" => "Choisissez un carburant",
                "choices" => array_combine(Car::FUELS, Car::FUELS)
            ])
            ->add('transmission', ChoiceType::class, [
                "label" => "Transmission",
                "placeholder" => "Choisissez une transmission",
                "choices" => array_combine(Car::TRANSMISSIONS, Car::TRANSMISSIONS)
            ])
            ->add('description', TextareaType::class, $this->getConfiguration("Description", "Décrivez la voiture", [
                "attr" => ["rows" => 5]
            ]))
            ->add('options', TextareaType::class, $this->getConfiguration("Options", "Ex : GPS, sièges chauffants, caméra de recul", [
                "required" => false,
                "attr" => ["rows" => 3]
            ]))
            ->add('coverFile', FileType::class, [
                "label" => "Image de couverture",
                "mapped" => false,
                "help" => "jpg, png ou webp, 5 Mo maximum",
                "attr" => ["accept" => "image/jpeg,image/png,image/webp"],
                "constraints" => [
                    new Assert\NotNull(message: "Veuillez choisir une image de couverture"),
                    new Assert\Image(
                        maxSize: "5M",
                        mimeTypes: ["image/jpeg", "image/png", "image/webp"],
                        maxSizeMessage: "L'image est trop lourde (maximum {{ limit }} {{ suffix }})",
                        mimeTypesMessage: "Veuillez envoyer une image jpg, png ou webp"
                    )
                ]
            ])
            ->add('images', CollectionType::class, [
                "label" => "Galerie d'images",
                "entry_type" => ImageType::class,
                "entry_options" => ["constraints" => [new Assert\Valid()]],
                "allow_add" => true, // permet d'ajouter des éléments et d'avoir l'attribut data-prototype
                "allow_delete" => true,
                "by_reference" => false // oblige Symfony à passer par addImage(), qui lie l'image à la voiture
            ])
        ;
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults([
            'data_class' => Car::class,
        ]);
    }
}
