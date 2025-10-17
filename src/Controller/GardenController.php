<?php

namespace App\Controller;

use App\Entity\GardenRayenDoggaz;
use App\Form\AddEditGardenType;
use App\Repository\GardenRayenDoggazRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

final class GardenController extends AbstractController
{
    #[Route('/garden', name: 'app_garden')]
    public function index(): Response
    {
        return $this->render('garden/index.html.twig', [
            'controller_name' => 'GardenController',
        ]);
    }

    #[Route('/garden/list', name:'app_garden_list')]
    public function gardenList(GardenRayenDoggazRepository $gardenRayenDoggazRepository): Response {
        $gardenDB= $gardenRayenDoggazRepository->findAll();
        return $this->render('garden/list.html.twig', [
            'gardens' => $gardenDB
        ]);
    }

    #[Route('/garden/details/{id}', name:'app_garden_details')]
    public function gardenDetails($id, GardenRayenDoggazRepository $gardenRayenDoggazRepository): Response {
        $gardenDB= $gardenRayenDoggazRepository->find($id);
        return $this->render('garden/details.html.twig', [
            "title" => "garden Details",
            'garden' => $gardenDB
        ]);
    }

    #[Route('/garden/create', name:'app_garden_create')]
    public function creategarden(Request $request, EntityManagerInterface $em){
        $garden = new GardenRayenDoggaz();
        //$garden->setUsername('Defaulttt');
        $form = $this->createForm(AddEditGardenType::class, $garden);
        $form->handleRequest($request);
        if($form->isSubmitted()){
            //dd($garden);
            dump($garden);
            $em->persist($garden);
            $em->flush();
            return $this->redirectToRoute('app_garden_list');
        }
        return $this->render('garden/form.html.twig', [
            "title" => "Create a new garden",
            "form" => $form
        ]);
    }

    #[Route('/garden/update/{id}', name:'app_garden_update')]
    public function updategarden($id, Request $request, EntityManagerInterface $em, GardenRayenDoggazRepository $gardenRayenDoggazRepository){
        $garden = $gardenRayenDoggazRepository->find( $id );
        //$garden->setUsername('Defaulttt');
        $form = $this->createForm(AddEditgardenType::class, $garden);
        $form->handleRequest($request);
        if($form->isSubmitted()){
            //dd($garden);
            //dump($garden);
            //$em->persist($garden);
            $em->flush();
            return $this->redirectToRoute('app_garden_list');
        }
        return $this->render('garden/form.html.twig', [
            "title" => "Update garden",
            "form" => $form
        ]);
    }

    #[Route('/garden/delete/{id}', name:'app_garden_delete')]
    public function deletegarden($id, gardenRayenDoggazRepository $gardenRayenDoggazRepository, EntityManagerInterface $em){
        $garden = $gardenRayenDoggazRepository->find($id);
        $em->remove($garden);
        $em->flush();
        return $this->redirectToRoute('app_garden_list');
        //dd("garden Deleted");
    }
}
