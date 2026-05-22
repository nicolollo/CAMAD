<?php $this->layout('home', ['title' => 'Elenco Passeggeri']) ?>

<h1>Elenco Passeggeri Registrati</h1>
<ul>
    <?php foreach ($passeggeri as $p): ?>
        <li>
            <a href="<?=$base_path?>/passeggeri/<?=$p['idPasseggero']?>">
                <?=$p['nome']?> <?=$p['cognome']?>
            </a>
        </li>
    <?php endforeach; ?>
</ul>