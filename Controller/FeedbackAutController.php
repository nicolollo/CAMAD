<?php
namespace Controller;

use Model\FeedbackAutRepository;
use Model\AutistaRepository;
use Psr\Container\ContainerInterface;
use Slim\Psr7\Request;
use Slim\Psr7\Response;

class FeedbackAutController {
    private $container;

    public function __construct(ContainerInterface $container) {
        $this->container = $container;
    }

    // Mostra la pagina con tutti i feedback degli autisti
    public static function listAll(Request $request, Response $response, array $args): Response {
        $feedbacks = FeedbackAutRepository::listAll();
        $engine = $this->container->get('template');
        $response->getBody()->write($engine->render('feedback_aut_lista', [
            'feedbacks' => $feedbacks
        ]));
        return $response;
    }

    // Mostra il form per votare un autista
    public function form(Request $request, Response $response, array $args): Response {
        $idAutista = (int)$args['idAutista'];
        $autista = AutistaRepository::getAutista($idAutista);

        $engine = $this->container->get('template');
        $response->getBody()->write($engine->render('feedback_aut_form', [
            'autista' => $autista
        ]));
        return $response;
    }
}