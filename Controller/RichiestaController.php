<?php
namespace Controller;

use Model\RichiestaRepository;
use Psr\Container\ContainerInterface;
use Slim\Psr7\Request;
use Slim\Psr7\Response;

class RichiestaController
{
    private $container;

    public function __construct(ContainerInterface $container)
    {
        $this->container = $container;
    }

    public function promemoriaEmail(Request $request, Response $response, array $args): Response
    {
        $idRichiesta = (int)$args['id'];
        $datiEmail = RichiestaRepository::getDatiPromemoriaEmail($idRichiesta);

        $engine = $this->container->get('template');
        $response->getBody()->write($engine->render('promemoria_email', [
            'datiEmail' => $datiEmail
        ]));
        
        return $response;
    }
}