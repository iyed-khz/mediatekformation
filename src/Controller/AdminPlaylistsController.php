<?php

/* 
 * Click nbfs://nbhost/SystemFileSystem/Templates/Licenses/license-default.txt to change this license
 * Click nbfs://nbhost/SystemFileSystem/Templates/Scripting/EmptyPHP.php to edit this template
 */
namespace App\Controller;

use App\Entity\Playlist;
use App\Repository\CategorieRepository;
use App\Repository\PlaylistRepository;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;

class AdminPlaylistsController extends AbstractController
{
    private PlaylistRepository $playlistRepository;
    private CategorieRepository $categorieRepository;

    public function __construct(
        PlaylistRepository $playlistRepository,
        CategorieRepository $categorieRepository
    ) {
        $this->playlistRepository = $playlistRepository;
        $this->categorieRepository = $categorieRepository;
    }

    #[Route('/admin/playlists', name: 'admin.playlists')]
    public function index(): Response
    {
        $playlists = $this->playlistRepository->findAllOrderByName('ASC');
        return $this->render('admin/playlists/index.html.twig', [
            'playlists' => $playlists,
        ]);
    }

    #[Route('/admin/playlists/ajout', name: 'admin.playlists.ajout')]
    public function ajout(Request $request): Response
    {
        $playlist = new Playlist();

        if ($request->getMethod() === 'POST') {
            $this->savePlaylist($playlist, $request);
            return $this->redirectToRoute('admin.playlists');
        }

        return $this->render('admin/playlists/form.html.twig', [
            'playlist' => $playlist,
        ]);
    }

    #[Route('/admin/playlists/modif/{id}', name: 'admin.playlists.modif')]
    public function modif(int $id, Request $request): Response
    {
        $playlist = $this->playlistRepository->find($id);

        if ($request->getMethod() === 'POST') {
            $this->savePlaylist($playlist, $request);
            return $this->redirectToRoute('admin.playlists');
        }

        return $this->render('admin/playlists/form.html.twig', [
            'playlist' => $playlist,
        ]);
    }

    #[Route('/admin/playlists/suppr/{id}', name: 'admin.playlists.suppr')]
    public function suppr(int $id): Response
    {
        $playlist = $this->playlistRepository->find($id);
        if ($playlist !== null && $playlist->getFormations()->isEmpty()) {
            $this->playlistRepository->remove($playlist);
        }
        return $this->redirectToRoute('admin.playlists');
    }

    private function savePlaylist(Playlist $playlist, Request $request): void
    {
        $playlist->setName($request->get('name'));
        $playlist->setDescription($request->get('description'));
        $this->playlistRepository->add($playlist);
    }
}
