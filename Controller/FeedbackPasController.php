<?php
namespace Controller;

use Model\FeedbackPasRepository;
use Model\PasseggeroRepository;
use Psr\Container\ContainerInterface;
use Slim\Psr7\Request;
use Slim\Psr7\Response;

class FeedbackPasController {
    private $container;

    public function __construct(ContainerInterface $container) {
        $this->container = $container;
    }
    public function form(Request $request, Response $response, array $args): Response {
        $idPasseggero = (int)$args['idPasseggero'];
        
        // Recuperiamo i dati del passeggero per mostrare Nome e Cognome nel form
        $passeggero = PasseggeroRepository::getPasseggero($idPasseggero);

        $engine = $this->container->get('template');
        $response->getBody()->write($engine->render('feedback_pas_form', [
            'passeggero' => $passeggero
        ]));
        return $response;
    }
    public function mostraTutti(Request $request, Response $response, array $args): Response {
   
    $tuttiIFeedback = FeedbackPasRepository::listAll();

    $engine = $this->container->get('template');
    $response->getBody()->write($engine->render('feedback_pas_tutti', [
        'feedbacks' => $tuttiIFeedback
    ]));
    return $response;
}
    // Riceve i dati del form e li scrive nel DB
    
    public function salva(Request $request, Response $response, array $args): Response {
        // Recuperiamo i dati inviati in POST dal form HTML
        $parsedBody = $request->getParsedBody();

        // Prepariamo i dati per la Repository
        $data = [
            'voto'         => (int)$parsedBody['voto'],
            'recensione'   => $parsedBody['recensione'],
            'idPasseggero' => (int)$parsedBody['idPasseggero'],
            'idAutista'    => (int)$parsedBody['idAutista'] // In produzione preso dalla sessione dell'utente loggato
        ];

        // Chiamata al Model (Repository) per eseguire la INSERT INTO
        FeedbackPasRepository::add($data);

        // Reindirizziamo l'autista alla home o a una pagina di successo
        return $response->withHeader('Location', $this->container->get('template')->getData()['base_path'] . '/')->withStatus(302);
    }

    // Risolve la Query C: Mostra l'elenco filtrato in base alla media dei feedback passeggero
    public function passeggeriFiltrati(Request $request, Response $response, array $args): Response {
        $idViaggio = (int)$args['id'];
        $params = $request->getQueryParams();
        $sogliaVoto = isset($params['soglia']) ? (float)$params['soglia'] : 0.0;

        $passeggeri = FeedbackPasRepository::getPasseggeriFiltrati($idViaggio, $sogliaVoto);

        $engine = $this->container->get('template');
        $response->getBody()->write($engine->render('feedback_pas_filtrati', [
            'passeggeri' => $passeggeri,
            'idViaggio' => $idViaggio,
            'soglia' => $sogliaVoto
        ]));
        return $response;
    }
}