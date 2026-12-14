<?php

namespace App\Form;

use App\Entity\Image;
use Symfony\Component\Form\Extension\Core\Type\FileType;
use Symfony\Component\Form\Extension\Core\Type\TextType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;
use Symfony\Component\Validator\Constraints as Assert;

class ImageType extends ApplicationType
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $builder
            ->add('file', FileType::class, [
                "label" => "Image",
                "mapped" => false,
                "attr" => ["accept" => "image/jpeg,image/png,image/webp"],
                "constraints" => [
                    new Assert\NotNull(message: "Veuillez choisir une image"),
                    new Assert\Image(
                        maxSize: "5M",
                        mimeTypes: ["image/jpeg", "image/png", "image/webp"],
                        maxSizeMessage: "L'image est trop lourde (maximum {{ limit }} {{ suffix }})",
                        mimeTypesMessage: "Veuillez envoyer une image jpg, png ou webp"
                    )
                ]
            ])
            ->add('caption', TextType::class, $this->getConfiguration("Titre de l'image", "Ex : Intérieur, Jantes, Coffre"))
        ;
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults([
            'data_class' => Image::class,
        ]);
    }
}
