<?php
namespace App\Controller\Admin;

use App\Repository\FormationRepository; 
use App\Repository\CategorieRepository;
use App\Repository\PlaylistRepository;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\Routing\Annotation\Route;
use App\Form\FormationType;
use App\Entity\Formation;
use Doctrine\ORM\EntityManagerInterface;

/**
 * Controller pour la gestion des formations en admin 
 *
 * @author warda
 */
class AdminFormationsController extends AbstractController {
    
    /**
     * @var FormationRepository
     */
    private $formationRepository;
    
    /**
     * @var CategorieRepository
     */
    private $categorieRepository; 
    
    /**
     * @var PlaylistRepository
     */
    private $playlistRepository;
    
    public function __construct(FormationRepository $formationRepository,
            CategorieRepository $categorieRepository,
            PlaylistRepository $playlistRepository) {
        $this->formationRepository = $formationRepository;
        $this->categorieRepository = $categorieRepository;
        $this->playlistRepository = $playlistRepository;
    }
            
    // affiche la liste des formations 
    #[Route('/admin/formations', name: 'admin.formations')]
    public function index(): Response{
        $formations = $this->formationRepository->findAll();
        $categories = $this->categorieRepository->findAll();
        return $this->render("admin/admin.formations.html.twig", [
            'formations' => $formations,
            'categories' => $categories,
        ]);
    }
        
    // tri des formations
    #[Route('/admin/formations/tri/{champ}/{ordre}/{table}', name: 'admin.formations.sort')]
    public function sort($champ, $ordre, $table=""): Response{
        $formations = $this->formationRepository->findAllOrderBy($champ, $ordre, $table);
        $categories = $this->categorieRepository->findAll();
        return $this->render("admin/admin.formations.html.twig", [
            'formations' => $formations,
            'categories' => $categories
        ]);
    }
        
    // filtre des formations
    #[Route('/admin/formations/recherche/{champ}/{table}', name: 'admin.formations.findallcontain')]
    public function findAllContain($champ, Request $request, $table=""): Response{
        $valeur = $request->get("recherche");
        $formations = $this->formationRepository->findByContainValue($champ, $valeur, $table);
        $categories = $this->categorieRepository->findAll();
        return $this->render("admin/admin.formations.html.twig", [
            'formations' => $formations,
            'categories' => $categories,
            'valeur' => $valeur, 
            'table' => $table
        ]);
    }
      
    // affiche le formulaire d'ajout
    #[Route('/admin/formations/ajout', name: 'admin.formations.ajout')]
    public function ajout(Request $request, EntityManagerInterface $entityManager): Response{
        $formation = new Formation();
        $form = $this->createForm(FormationType::class, $formation);
        $form->handleRequest($request);
        
        if($form->isSubmitted() && $form->isValid()){
            $entityManager->persist($formation);
            $entityManager->flush();
            return $this->redirectToRoute('admin.formations');
        }
        
        return $this->render("admin/admin.formation.form.html.twig", [
            'formation' => $formation,
            'form' => $form->createView()
        ]);
    }
    
    // affiche le formulaire de modification
    #[Route('/admin/formations/edit/{id}', name: 'admin.formations.edit')]
    public function edit($id, Request $request, EntityManagerInterface $entityManager): Response{
        $formation = $this->formationRepository->find($id);
        $form = $this->createForm(FormationType::class, $formation);
        $form->handleRequest($request);
        
        if($form->isSubmitted() && $form->isValid()){
            $entityManager->flush();
            return $this->redirectToRoute('admin.formations');
        }
        
        return $this->render("admin/admin.formation.form.html.twig", [
            'formation' => $formation,
            'form' => $form->createView()
        ]);
    }
    
    // supprime une formation
    #[Route('/admin/formations/suppr/{id}', name: 'admin.formations.suppr')]
    public function suppr($id, EntityManagerInterface $entityManager): Response{
        $formation = $this->formationRepository->find($id);
        $entityManager->remove($formation);
        $entityManager->flush();
        return $this->redirectToRoute('admin.formations');
    }
}