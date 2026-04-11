<?php
namespace App\Tests\Controller;

use Symfony\Bundle\FrameworkBundle\Test\WebTestCase;

/**
 * Description de PlaylistsControllerTest
 */
class PlaylistsControllerTest extends WebTestCase{
    
    public function testAccesPagePlaylists(){
        $client = static::createClient();
        $client->request('GET', '/playlists');
        $this->assertResponseStatusCodeSame(200);
    }
    
    public function testTriNomPlaylist(){
        $client = static::createClient();
        $client->request('GET', '/playlists/tri/name/ASC');
        $this->assertResponseStatusCodeSame(200);
        $this->assertSelectorTextContains('h5.text-info', 'Eclipse et Java');
    }
    
    public function testFiltreNomPlaylists(){
        $client = static::createClient();
        $client->request('POST', '/playlists/recherche/name', ['recherche' => 'Eclipse']);
        $this->assertResponseStatusCodeSame(200);
        $this->assertSelectorTextContains('h5.text-info', 'Eclipse et Java');
    }
    
    public function testLienPlaylist(){
        $client = static::createClient();
        $client->request('GET', '/playlists');
        $client->clickLink('Voir détail');
        $this->assertResponseStatusCodeSame(200);
        $this->assertSelectorTextContains('h4', 'Eclipse et Java');
    }
}
