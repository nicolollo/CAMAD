<?php
namespace Model;

use Util\Connection;

class RichiestaRepository {
    // Query B: Recupera dati per l'email di promemoria
    public static function getDatiPromemoriaEmail(int $idRichiesta) {
        $pdo = Connection::getInstance();
        $risposta = $pdo->prepare("
            SELECT p.email AS emailPasseggero, p.nome AS nomePasseggero, 
                   v.cittaPartenza, v.cittaDestinazione, v.data, v.ora,
                   a.cognome AS cognomeAutista, a.nome AS nomeAutista, a.modello, a.targa
            FROM richiesta r
            JOIN passeggero p ON r.idPasseggero = p.idPasseggero
            JOIN viaggio v ON r.idViaggio = v.idViaggio
            JOIN autista a ON v.idAutista = a.idAutista
            WHERE r.idRichiesta = :idRichiesta AND r.accettata = 1
        ");
        $risposta->execute(['idRichiesta' => $idRichiesta]);
        return $risposta->fetch();
    }
}