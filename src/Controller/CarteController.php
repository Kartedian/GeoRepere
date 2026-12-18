<?php

namespace App\Controller;

use App\Entity\PointInteret;
use App\Entity\Utilisateur;
use App\Repository\PointInteretRepository;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

final class CarteController extends AbstractController
{
    #[Route('/carte', name: 'app_carte', methods: ['GET'])]
    public function index(): Response
    {
        return $this->render('carte/index.html.twig');
    }

    #[Route('/carte/points', name: 'app_carte_points', methods: ['GET'])]
    public function points(Request $request, PointInteretRepository $repository): JsonResponse
    {
        $utilisateur = $this->getUser();
        $points = $repository->findVisiblesPour(
            $utilisateur instanceof Utilisateur ? $utilisateur : null,
            $request->query->getBoolean('passes'),
            new \DateTimeImmutable(),
        );

        // Aucune donnée sur le créateur : la carte n'en a pas besoin.
        return $this->json(array_map(static fn (PointInteret $p) => [
            'id' => $p->getId(),
            'nom' => $p->getNom(),
            'descriptif' => $p->getDescriptif(),
            'adresse' => $p->getAdresse(),
            'lat' => (float) $p->getLatitude(),
            'lng' => (float) $p->getLongitude(),
            'debut' => $p->getDateDebut()?->format('Y-m-d\TH:i:s'),
            'fin' => $p->getDateFin()?->format('Y-m-d\TH:i:s'),
        ], $points));
    }
}
