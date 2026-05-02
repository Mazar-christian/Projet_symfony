<?php

namespace App\Controller;

use App\Repository\EtablissementRepository;
use App\Repository\FiliereRepository;
use App\Repository\UtilisateurRepository;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

final class AdminDashbordController extends AbstractController
{
    #[Route('/admin', name: 'app_admin_dashbord')]
    public function index(EtablissementRepository $etablissementRepository, FiliereRepository $filiereRepository,UtilisateurRepository $utilisateurRepository):Response
    {
        // On récupère toutes les données nécessaires pour le dashboard
        return $this->render('admin/index.html.twig', [
            'controller_name' => 'AdminDashbordController',
            'etablissements' => $etablissementRepository->findAll(),
            'filieres' => $filiereRepository->findAll(),
            'utilisateur'=>$utilisateurRepository->findAll(),
        ]);
    }
}