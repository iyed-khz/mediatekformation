<?php
namespace App\Tests\Repository;

use App\Repository\CategorieRepository;
use Symfony\Bundle\FrameworkBundle\Test\KernelTestCase;

/**
 * Description de CategorieRepositoryTest
 */
class CategorieRepositoryTest extends KernelTestCase{
    
    public function recupRepository(): CategorieRepository{
        self::bootKernel();
        $repository = self::getContainer()->get(CategorieRepository::class);
        return $repository;
    }
    
    public function testFindAllForOnePlaylist(){
        $repository = $this->recupRepository();
        $categories = $repository->findAllForOnePlaylist(1);
        $this->assertEquals(1, count($categories));
        $this->assertEquals("Java", $categories[0]->getName());
    }
}
