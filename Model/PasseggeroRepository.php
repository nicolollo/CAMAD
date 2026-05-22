<?php
namespace Model;

use Util\Connection;

class PasseggeroRepository {

    public static function listAll() {
        $pdo = Connection::getInstance();
        $risposta = $pdo->query("SELECT * FROM passeggero");
        return $risposta->fetchAll();
    }

    public static function getPasseggero(int $id) {
        $pdo = Connection::getInstance();
        $risposta = $pdo->prepare('SELECT * FROM passeggero WHERE idPasseggero = :id');
        $risposta->execute(['id' => $id]);
        return $risposta->fetch();
    }
}