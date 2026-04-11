<?php
namespace App\Tests\Repository;

use App\Repository\PlaylistRepository;
use Symfony\Bundle\FrameworkBundle\Test\KernelTestCase;

/**
 * Description de PlaylistRepositoryTest
 */
class PlaylistRepositoryTest extends KernelTestCase{
    
    public function recupRepository(): PlaylistRepository{
        self::bootKernel();
        $repository = self::getContainer()->get(PlaylistRepository::class);
        return $repository;
    }
    
    public function testFindAllOrderByName(){
        $repository = $this->recupRepository();
        $playlists = $repository->findAllOrderByName('ASC');
        $this->assertEquals("Eclipse et Java", $playlists[0]->getName());
    }
    
    public function testFindByContainValue(){
        $repository = $this->recupRepository();
        $playlists = $repository->findByContainValue('name', 'Visual');
        $this->assertEquals(1, count($playlists));
        $this->assertEquals("Visual Studio 2019 et C#", $playlists[0]->getName());
    }
    
    public function testFindAllOrderByNbFormations(){
        $repository = $this->recupRepository();
        $playlists = $repository->findAllOrderByNbFormations('ASC');
        $this->assertEquals(2, count($playlists));
    }
}