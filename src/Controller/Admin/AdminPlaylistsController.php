<?php
namespace App\Controller\Admin;

use App\Repository\PlaylistRepository;
use App\Repository\CategorieRepository;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\Routing\Annotation\Route;
use App\Form\PlaylistType;
use App\Entity\Playlist;
use Doctrine\ORM\EntityManagerInterface;

/**
 * Controller pour la gestion des playlists en admin 
 *
 * @author warda
 */
class AdminPlaylistsController extends AbstractController {
    
    /**
     * @var PlaylistRepository
     */
    private $playlistRepository;
    
    /**
     * @var CategorieRepository
     */
    private $categorieRepository;
    
    public function __construct(PlaylistRepository $playlistRepository,
            CategorieRepository $categorieRepository) {
        $this->playlistRepository = $playlistRepository;
        $this->categorieRepository = $categorieRepository;
    }
    
    // affiche la liste des playlists
    #[Route('/admin/playlists', name: 'admin.playlists')]
    public function index(): Response{
        $playlists = $this->playlistRepository->findAllOrderByName('ASC');
        $categories = $this->categorieRepository->findAll();
        return $this->render("admin/admin.playlists.html.twig", [
            'playlists' => $playlists,
            'categories' => $categories,
        ]);
    }
    
     // tri des playlists
    #[Route('/admin/playlists/tri/{champ}/{ordre}', name: 'admin.playlists.sort')]
    public function sort($champ, $ordre): Response{
        switch($champ){
            case "name":
                $playlists = $this->playlistRepository->findAllOrderByName($ordre);
                break;
            case "nbformations":
                $playlists = $this->playlistRepository->findAllOrderByNbFormations($ordre);
                break;
            default:
                $playlists = $this->playlistRepository->findAllOrderByName('ASC');
                break;
        }
        $categories = $this->categorieRepository->findAll();
        return $this->render("admin/admin.playlists.html.twig", [
            'playlists' => $playlists,
            'categories' => $categories
        ]); 
    }   
    
    // filtre des playlists 
    #[Route('/admin/playlists/recherche/{champ}/{table}', name: 'admin.playlists.findallcontain')]
    public function findAllContain($champ, Request $request, $table=""): Response{
        $valeur = $request->get("recherche");
        $playlists = $this->playlistRepository->findByContainValue($champ, $valeur, $table);
        $categories = $this->categorieRepository->findAll();
        return $this->render("admin/admin.playlists.html.twig", [
            'playlists' => $playlists,
            'categories' => $categories,
            'valeur' => $valeur, 
            'table' => $table
        ]);
    }
    
    // affiche le formulaire d'ajout
    #[Route('/admin/playlists/ajout', name: 'admin.playlists.ajout')]
    public function ajout(Request $request, EntityManagerInterface $entityManager):Response{
        $playlist = new Playlist();
        $form = $this->createForm(PlaylistType::class, $playlist);
        $form->handleRequest($request);
        
        if($form->isSubmitted() && $form->isValid()){
            $entityManager->persist($playlist);
            $entityManager->flush();
            return $this->redirectToRoute('admin.playlists');
        }
        
        return $this->render("admin/admin.playlist.form.html.twig", [
            'playlist' => $playlist,
            'form' => $form->createView()
        ]);
    }
   
    // affiche le formulaire de modification
    #[Route('/admin/playlists/edit/{id}', name: 'admin.playlists.edit')]
    public function edit($id, Request $request, EntityManagerInterface $entityManager): Response{
        $playlist = $this->playlistRepository->find($id);
        $form = $this->createForm(PlaylistType::class, $playlist);
        $form->handleRequest($request);
        
        if($form->isSubmitted() && $form->isValid()){
            $entityManager->flush();
            return $this->redirectToRoute('admin.playlists');
        }
        
        return $this->render("admin/admin.playlist.form.html.twig", [
            'playlist' => $playlist,
            'form' => $form->createView()
        ]);
    }
    
    // supprime une playlist si aucune formation rattachée 
    #[Route('/admin/playlists/suppr/{id}', name: 'admin.playlists.suppr')]
    public function suppr($id, EntityManagerInterface $entityManager): Response{
        $playlist = $this->playlistRepository->find($id);
        
        // vérifier si des formations sont rattachées 
        if($playlist->getFormations()->count() > 0){
            $this->addFlash('error', 'Impossible de supprimer cette playlist car des formations y sont rattachées.');
            return $this->redirectToRoute('admin.playlists');
        }
        
        $entityManager->remove($playlist);
        $entityManager->flush();
        return $this->redirectToRoute('admin.playlists');
    }
    
}
