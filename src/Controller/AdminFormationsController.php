<?php

/* 
 * Click nbfs://nbhost/SystemFileSystem/Templates/Licenses/license-default.txt to change this license
 * Click nbfs://nbhost/SystemFileSystem/Templates/Scripting/EmptyPHP.php to edit this template
 */
namespace App\Controller;

use App\Entity\Formation;
use App\Repository\CategorieRepository;
use App\Repository\FormationRepository;
use App\Repository\PlaylistRepository;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;

class AdminFormationsController extends AbstractController
{
    private FormationRepository $formationRepository;
    private PlaylistRepository $playlistRepository;
    private CategorieRepository $categorieRepository;

    public function __construct(
        FormationRepository $formationRepository,
        PlaylistRepository $playlistRepository,
        CategorieRepository $categorieRepository
    ) {
        $this->formationRepository = $formationRepository;
        $this->playlistRepository = $playlistRepository;
        $this->categorieRepository = $categorieRepository;
    }

    #[Route('/admin/formations', name: 'admin.formations')]
    public function index(): Response
    {
        $formations = $this->formationRepository->findAll();
        return $this->render('admin/formations/index.html.twig', [
            'formations' => $formations,
        ]);
    }

    #[Route('/admin/formations/ajout', name: 'admin.formations.ajout')]
    public function ajout(Request $request): Response
    {
        $formation = new Formation();
        $playlists = $this->playlistRepository->findAllOrderByName('ASC');
        $categories = $this->categorieRepository->findAll();

        if ($request->getMethod() === 'POST') {
            $this->saveFormation($formation, $request);
            return $this->redirectToRoute('admin.formations');
        }

        return $this->render('admin/formations/form.html.twig', [
            'formation' => $formation,
            'playlists' => $playlists,
            'categories' => $categories,
        ]);
    }

    #[Route('/admin/formations/modif/{id}', name: 'admin.formations.modif')]
    public function modif(int $id, Request $request): Response
    {
        $formation = $this->formationRepository->find($id);
        $playlists = $this->playlistRepository->findAllOrderByName('ASC');
        $categories = $this->categorieRepository->findAll();

        if ($request->getMethod() === 'POST') {
            $this->saveFormation($formation, $request);
            return $this->redirectToRoute('admin.formations');
        }

        return $this->render('admin/formations/form.html.twig', [
            'formation' => $formation,
            'playlists' => $playlists,
            'categories' => $categories,
        ]);
    }

    #[Route('/admin/formations/suppr/{id}', name: 'admin.formations.suppr')]
    public function suppr(int $id): Response
    {
        $formation = $this->formationRepository->find($id);
        if ($formation !== null) {
            $this->formationRepository->remove($formation);
        }
        return $this->redirectToRoute('admin.formations');
    }

    private function saveFormation(Formation $formation, Request $request): void
    {
        $formation->setTitle($request->get('title'));
        $formation->setDescription($request->get('description'));
        $formation->setVideoId($request->get('videoId'));

        $publishedAt = $request->get('publishedAt');
        if ($publishedAt !== null && $publishedAt !== '') {
            $formation->setPublishedAt(new \DateTime($publishedAt));
        } else {
            $formation->setPublishedAt(null);
        }

        $playlistId = $request->get('playlist');
        if ($playlistId !== null && $playlistId !== '') {
            $playlist = $this->playlistRepository->find($playlistId);
            $formation->setPlaylist($playlist);
        } else {
            $formation->setPlaylist(null);
        }

        // Retirer toutes les catégories existantes
        foreach ($formation->getCategories() as $cat) {
            $formation->removeCategory($cat);
        }

        // Ajouter les catégories cochées
        $categorieIds = $request->get('categories', []);
        foreach ($categorieIds as $catId) {
            $categorie = $this->categorieRepository->find($catId);
            if ($categorie !== null) {
                $formation->addCategory($categorie);
            }
        }

        $this->formationRepository->add($formation);
    }
}
