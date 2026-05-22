<?php
namespace Controller;

use Model\PasseggeroRepository;
use Psr\Container\ContainerInterface;
use Slim\Psr7\Request;
use Slim\Psr7\Response;

class PasseggeroController
{
    private $container;

    public function __construct(ContainerInterface $container)
    {
        $this->container = $container;
    }

    public function listAll(Request $request, Response $response, array $args): Response
    {
        $passeggeri = PasseggeroRepository::listAll();
        $engine = $this->container->get('template');
        $response->getBody()->write($engine->render('passeggeri_elenco', [
            'passeggeri' => $passeggeri
        ]));
        return $response;
    }

    public function showPasseggero(Request $request, Response $response, array $args): Response
    {
        $engine = $this->container->get('template');
        $passeggero = PasseggeroRepository::getPasseggero((int)$args['id']);
        
        $response->getBody()->write($engine->render('passeggero_dettaglio', [
            'passeggero' => $passeggero
        ]));
        return $response;
    }
}