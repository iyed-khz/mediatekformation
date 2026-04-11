<?php
namespace App\Tests\Controller;

use Symfony\Bundle\FrameworkBundle\Test\WebTestCase;

/**
 * Description de FormationsControllerTest
 */
class FormationsControllerTest extends WebTestCase{
    
    public function testAccesPageFormations(){
        $client = static::createClient();
        $client->request('GET', '/formations');
        $this->assertResponseStatusCodeSame(200);
    }
    
    public function testTriTitreFormations(){
        $client = static::createClient();
        $client->request('GET', '/formations/tri/title/ASC');
        $this->assertResponseStatusCodeSame(200);
        $this->assertSelectorTextContains('td', 'C# : ListBox en couleur');
    }
    
    public function testFiltreFormations(){
        $client = static::createClient();
        $client->request('POST', '/formations/recherche/title', ['recherche' => 'Eclipse']);
        $this->assertResponseStatusCodeSame(200);
        $this->assertSelectorTextContains('td', 'Eclipse n°8 : Déploiement');
    }
    
    public function testLienFormation(){
        $client = static::createClient();
        $client->request('GET', '/formations/formation/1');
        $this->assertResponseStatusCodeSame(200);
        $this->assertSelectorTextContains('h4', 'Eclipse n°8 : Déploiement');
    }
}