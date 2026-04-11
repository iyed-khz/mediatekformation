<?php
namespace App\Tests\Controller;

use Symfony\Bundle\FrameworkBundle\Test\WebTestCase;

/**
 * Description de AccueilControllerTest
 */
class AccueilControllerTest extends WebTestCase{
    
    public function testAccesPageAccueil(){
        $client = static::createClient();
        $client->request('GET', '/');
        $this->assertResponseStatusCodeSame(200);
    }
}
