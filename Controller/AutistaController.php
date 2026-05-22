<?php
namespace Controller;

use Model\AutistaRepository;
use Psr\Container\ContainerInterface;
use Slim\Psr7\Request;
use Slim\Psr7\Response;

class AutistaController
{
    private $container;

    public function __construct(ContainerInterface $container)
    {
        $this->container = $container;
    }

    public function listAll(Request $request, Response $response, array $args): Response
    {
        $autisti = AutistaRepository::listAll();
        $engine = $this->container->get('template');
        $response->getBody()->write($engine->render('autisti_elenco', [
            'autisti' => $autisti
        ]));
        return $response;
    }

    public function showAutista(Request $request, Response $response, array $args): Response
    {
        $engine = $this->container->get('template');
        $autista = AutistaRepository::getAutista((int)$args['id']);
        
        $response->getBody()->write($engine->render('autista_dettaglio', [
            'autista' => $autista
        ]));
        return $response;
    }
}