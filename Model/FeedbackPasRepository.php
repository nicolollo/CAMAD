<?php
namespace Model;

use Util\Connection;

class FeedbackPasRepository {

    // Elenca tutti i feedback lasciati ai passeggeri
    public static function listAll() {
        $pdo = Connection::getInstance();
        $risposta = $pdo->query("SELECT * FROM feedbackpas");
        return $risposta->fetchAll();
    }

    // Inserisce un nuovo feedback per un passeggero (Action del Form)
    public static function add(array $data) {
        $pdo = Connection::getInstance();
        $risposta = $pdo->prepare('INSERT INTO feedbackpas (voto, recensione, idPasseggero, idAutista) VALUES (:voto, :recensione, :idPasseggero, :idAutista)');
        $risposta->execute([
            'voto' => $data['voto'],
            'recensione' => $data['recensione'],
            'idPasseggero' => $data['idPasseggero'],
            'idAutista' => $data['idAutista']
        ]);
    }

    // Query C del tema d'esame: Filtra i passeggeri staccando la media da feedbackpas
    public static function getPasseggeriFiltrati(int $idViaggio, float $sogliaVoto) {
        $pdo = Connection::getInstance();
        $risposta = $pdo->prepare("
            SELECT p.idPasseggero, p.cognome, p.nome, AVG(f.voto) AS votoMedio
            FROM richiesta r
            JOIN passeggero p ON r.idPasseggero = p.idPasseggero
            JOIN feedbackpas f ON p.idPasseggero = f.idPasseggero
            WHERE r.idViaggio = :idViaggio
            GROUP BY p.idPasseggero, p.cognome, p.nome
            HAVING AVG(f.voto) > :soglia
        ");
        $risposta->execute([
            'idViaggio' => $idViaggio,
            'soglia' => $sogliaVoto
        ]);
        return $risposta->fetchAll();
    }
}