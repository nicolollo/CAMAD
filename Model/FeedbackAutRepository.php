<?php
namespace Model;

use Util\Connection;

class FeedbackAutRepository {

    // Elenca tutti i feedback lasciati agli autisti
    public static function listAll() {
        $pdo = Connection::getInstance();
        $risposta = $pdo->query("SELECT * FROM feedbackaut");
        return $risposta->fetchAll();
    }

    // Inserisce un nuovo feedback per un autista (Action del Form)
    public static function add(array $data) {
        $pdo = Connection::getInstance();
        $risposta = $pdo->prepare('INSERT INTO feedbackaut (voto, recensione, idAutista, idPasseggero) VALUES (:voto, :recensione, :idAutista, :idPasseggero)');
        $risposta->execute([
            'voto' => $data['voto'],
            'recensione' => $data['recensione'],
            'idAutista' => $data['idAutista'],
            'idPasseggero' => $data['idPasseggero']
        ]);
    }

    // Recupera i feedback specifici ricevuti da un determinato autista
    public static function getByAutista(int $idAutista) {
        $pdo = Connection::getInstance();
        $risposta = $pdo->prepare('SELECT f.*, p.nome, p.cognome FROM feedbackaut f JOIN passeggero p ON f.idPasseggero = p.idPasseggero WHERE f.idAutista = :idAutista');
        $risposta->execute(['idAutista' => $idAutista]);
        return $risposta->fetchAll();
    }
}