<?php

use DI\Container as Container;
use Psr\Http\Message\ResponseInterface as Response;
use Psr\Http\Message\ServerRequestInterface as Request;
use Slim\Factory\AppFactory;
use League\Plates\Engine;

// Import dei Controller Carpooling
use Controller\ViaggioController;
use Controller\RichiestaController;
use Controller\AutistaController;
use Controller\PasseggeroController;
use Controller\FeedbackAutController; // Controller Autisti Separato
use Controller\FeedbackPasController; // Controller Passeggeri Separato

require '../vendor/autoload.php';
require_once '../conf/config.php';

$container = new Container();
AppFactory::setContainer($container);
$app = AppFactory::create();

$app->setBasePath(BASE_PATH);

$container->set('template', function (){
    $engine = new Engine('../templates', 'tpl');
    $engine->addData(['base_path' => BASE_PATH]);
    return $engine;
});

$container->set('images', IMAGES);

// Custom Error Handler
$customErrorHandler = function (Request $request, Throwable $exception) use ($app) {
    $response = $app->getResponseFactory()->createResponse();
    $engine = $app->getContainer()->get('template');
    
    if ($exception instanceof \Slim\Exception\HttpNotFoundException) {
        $response->getBody()->write($engine->render('404', ['error' => $exception->getMessage()]));
    } else {
        $response->getBody()->write("Errore nella pagina: " . $exception->getMessage());
    }
    return $response;
};

$errorMiddleware = $app->addErrorMiddleware(true, true, true);
if (MY_ERROR_HANDLER) {
    $errorMiddleware->setDefaultErrorHandler($customErrorHandler);
}

//  ROTTE  

$app->get('/', function (Request $request, Response $response, $args) {
    $response->getBody()->write("Homepage");
    return $response;
});

// autista
$app->get('/autisti', AutistaController::class . ':listAll');
$app->get('/autisti/{id:[0-9]+}', AutistaController::class . ':showAutista');

// passeggero
$app->get('/passeggeri', PasseggeroController::class . ':listAll');
$app->get('/passeggeri/{id:[0-9]+}', PasseggeroController::class . ':showPasseggero');

//  Viaggi
$app->get('/viaggi/cerca', ViaggioController::class . ':cercaViaggi');

//  Email Promemoria Prenotazione Accettata 
$app->get('/prenotazione/{id:[0-9]+}/promemoria', RichiestaController::class . ':promemoriaEmail');


// feedback autista
$app->get('/feedback-autista/vota/{idAutista:[0-9]+}', FeedbackAutController::class . ':form');
$app->get('/feedback-autista/tutti', FeedbackAutController::class . ':listAll');

// feedback passeggero
$app->get('/viaggio/{id:[0-9]+}/passeggeri-valutati', FeedbackPasController::class . ':passeggeriFiltrati');
$app->get('/feedback-passeggero/vota/{idPasseggero:[0-9]+}', FeedbackPasController::class . ':form');
$app->post('/feedback-passeggero/salva', FeedbackPasController::class . ':salva');
$app->get('/amministrazione/feedback-passeggeri', FeedbackPasController::class . ':mostraTutti');


$app->run();