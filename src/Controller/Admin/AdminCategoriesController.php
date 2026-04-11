<?php
namespace App\Controller\Admin;

use App\Repository\CategorieRepository;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\Routing\Annotation\Route;
use App\Form\CategorieType;
use App\Entity\Categorie;
use Doctrine\ORM\EntityManagerInterface;

/**
 * Controller pour la gestion des catégories en admin
 * 
 * @author warda
 */
class AdminCategoriesController extends AbstractController {
    
    /**
     * @var CategorieRepository
     */
    private $categorieRepository;
    
    public function __construct(CategorieRepository $categorieRepository) {
        $this->categorieRepository = $categorieRepository;
    }
    
    // affiche la page avec formulaire et liste
    #[Route('/admin/categories', name: 'admin.categories')]
    public function index(Request $request, EntityManagerInterface $entityManager): Response{
        $categorie = new Categorie();
        $form = $this->createForm(CategorieType::class, $categorie);
        $form->handleRequest($request);
        
        if($form->isSubmitted() && $form->isValid()){
            // vérifier si le nom existe déjà
            $nomExiste = $this->categorieRepository->findOneBy(['name' => $categorie->getName()]);
            if($nomExiste){
                $this->addFlash('error', 'Cette catégorie existe déjà.');
            } else {
                $entityManager->persist($categorie);
                $entityManager->flush();
                $this->addFlash('success', 'Catégorie ajoutée avec succès.');
                return $this->redirectToRoute('admin.categories');
            }
        }
        
        $categories = $this->categorieRepository->findAll();
        return $this->render("admin/admin.categories.html.twig", [
            'categories' => $categories,
            'form' => $form->createView()
        ]);
        
    }
    
    // supprime une catégorie si aucune formation rattachée 
    #[Route('/admin/categories/suppr/{id}', name: 'admin.categories.suppr')]
    public function suppr($id, EntityManagerInterface $entityManager): Response{
        $categorie = $this->categorieRepository->find($id);
        
        // vérifier si des formations sont rattachées
        if($categorie->getFormations()->count() > 0){
            $this->addFlash('error', 'Impossible de supprimer cette catégorie car des formations y sont rattachées.');
            return $this->redirectToRoute('admin.categories');
        }
        
        $entityManager->remove($categorie);
        $entityManager->flush();
        $this->addFlash('success', 'Catégorie supprimée avec succès.');
        return $this->redirectToRoute('admin.categories');
    }
    
}
