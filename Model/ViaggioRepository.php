<?php
namespace Model;

use Util\Connection;

class ViaggioRepository {
    // Query A: Ricerca viaggi disponibili
    public static function cercaDisponibili($partenza, $destinazione, $data) {
        $pdo = Connection::getInstance();
        $risposta = $pdo->prepare("
            SELECT a.cognome, a.nome, a.modello, a.targa, v.ora, v.contributoEconomico 
            FROM viaggio v
            JOIN autista a ON v.idAutista = a.idAutista
            WHERE v.cittaPartenza = :partenza 
              AND v.cittaDestinazione = :destinazione 
              AND v.data = :data 
              AND v.prenotazioniAperte = 1
            ORDER BY v.ora ASC
        ");
        $risposta->execute([
            'partenza' => $partenza,
            'destinazione' => $destinazione,
            'data' => $data
        ]);
        return $risposta->fetchAll();
    }
}