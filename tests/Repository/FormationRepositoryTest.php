<?php
namespace App\Tests\Repository;

use App\Entity\Formation;
use App\Repository\FormationRepository;
use Symfony\Bundle\FrameworkBundle\Test\KernelTestCase;

/**
 * Description de FormationRepositoryTest
 */
class FormationRepositoryTest extends KernelTestCase{
    
    public function recupRepository(): FormationRepository{
        self::bootKernel();
        $repository = self::getContainer()->get(FormationRepository::class);
        return $repository;
    }
    
    public function testNbFormations(){
        $repository = $this->recupRepository();
        $nbFormations = $repository->count([]);
        $this->assertEquals(2, $nbFormations);
    }
    
    public function testFindAllOrderBy(){
        $repository = $this->recupRepository();
        $formations = $repository->findAllOrderBy('title', 'ASC');
        $this->assertEquals("C# : ListBox en couleur", $formations[0]->getTitle());
    }
    
    public function testFindByContainValue(){
        $repository = $this->recupRepository();
        $formations = $repository->findByContainValue('title', 'Eclipse');
        $this->assertEquals(1, count($formations));
        $this->assertEquals("Eclipse n°8 : Déploiement", $formations[0]->getTitle());
    }
    
    public function testFindAllLasted(){
        $repository = $this->recupRepository();
        $formations = $repository->findAllLasted(1);
        $this->assertEquals(1, count($formations));
        $this->assertEquals("Eclipse n°8 : Déploiement", $formations[0]->getTitle());
    }
    
    public function testFindAllForOnePlaylist(){
        $repository = $this->recupRepository();
        $formations = $repository->findAllForOnePlaylist(1);
        $this->assertEquals(1, count($formations));
        $this->assertEquals("Eclipse n°8 : Déploiement", $formations[0]->getTitle());
    }
}
