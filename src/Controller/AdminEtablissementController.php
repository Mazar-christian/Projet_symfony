<?php

namespace App\Controller;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

final class AdminEtablissementController extends AbstractController
{
    #[Route('/admin/etablissement', name: 'app_admin_etablissement')]
    public function index(): Response
    {
        return $this->render('admin/etablissement/admin_etablissement/index.html.twig', [
            'controller_name' => 'AdminEtablissementController',
        ]);
    }
}
