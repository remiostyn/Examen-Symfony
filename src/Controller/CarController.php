<?php

namespace App\Controller;

use App\Entity\Car;
use App\Form\CarType;
use App\Repository\CarRepository;
use App\Service\FileUploader;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bridge\Doctrine\Attribute\MapEntity;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\Form\FormError;
use Symfony\Component\HttpFoundation\File\Exception\FileException;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

final class CarController extends AbstractController
{
    #[Route('/vente', name: 'cars_index')]
    public function index(CarRepository $repo): Response
    {
        return $this->render('car/index.html.twig', [
            'cars' => $repo->findBy([], ['id' => 'DESC']),
        ]);
    }

    #[Route('/vente/ajouter', name: 'cars_create')]
    public function create(Request $request, EntityManagerInterface $manager, FileUploader $uploader): Response
    {
        $car = new Car();
        $form = $this->createForm(CarType::class, $car);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            try {
                $car->setCoverImage($uploader->upload($form->get('coverFile')->getData()));

                foreach ($form->get('images') as $imageForm) {
                    $image = $imageForm->getData();
                    $image->setFileName($uploader->upload($imageForm->get('file')->getData()));
                }

                $manager->persist($car);
                $manager->flush();

                $this->addFlash('success', "La voiture ".$car->getFullName()." a bien été ajoutée");

                return $this->redirectToRoute('cars_show', [
                    'slug' => $car->getSlug()
                ]);
            } catch (FileException $e) {
                $form->addError(new FormError("Une image n'a pas pu être enregistrée, veuillez réessayer"));
            }
        }

        return $this->render('car/new.html.twig', [
            'myForm' => $form
        ]);
    }

    #[Route('/vente/{slug}', name: 'cars_show')]
    public function show(#[MapEntity(mapping: ['slug' => 'slug'])] Car $car): Response
    {
        return $this->render('car/show.html.twig', [
            'car' => $car
        ]);
    }
}
