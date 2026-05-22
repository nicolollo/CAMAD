<?php $this->layout('home', ['title' => 'Elenco Autisti']) ?>

<h1>Elenco Autisti Registrati</h1>
<ul>
    <?php foreach ($autisti as $a): ?>
        <li>
            <a href="<?=$base_path?>/autisti/<?=$a['idAutista']?>">
                <?=$a['nome']?> <?=$a['cognome']?> (Patente: <?=$a['nPatente']?>)
            </a>
        </li>
    <?php endforeach; ?>
</ul>