<?php
namespace Controller;

use Model\ViaggioRepository;
use Psr\Container\ContainerInterface;
use Slim\Psr7\Request;
use Slim\Psr7\Response;

class ViaggioController
{
    private $container;

    public function __construct(ContainerInterface $container)
    {
        $this->container = $container;
    }

    public function cercaViaggi(Request $request, Response $response, array $args): Response
    {
        $params = $request->getQueryParams();
        $partenza = $params['partenza'] ?? '';
        $destinazione = $params['destinazione'] ?? '';
        $data = $params['data'] ?? '';

        $viaggi = [];
        if ($partenza && $destinazione && $data) {
            $viaggi = ViaggioRepository::cercaDisponibili($partenza, $destinazione, $data);
        }

        $engine = $this->container->get('template');
        $response->getBody()->write($engine->render('viaggi_elenco', [
            'viaggi' => $viaggi,
            'partenza' => $partenza,
            'destinazione' => $destinazione,
            'data' => $data
        ]));
        
        return $response;
    }
}