<?php $this->layout('home', ['title' => 'Dettaglio Autista']) ?>

<h1>Profilo Autista: <?=$autista['nome']?> <?=$autista['cognome']?></h1>

<div class="card">
    <div class="card-image">
        <img src="<?=$base_path?>/images/<?=$autista['foto']?>" alt="Foto di <?=$autista['nome']?>">
    </div>
    <div class="card-header">
        <div class="card-title h5">Auto: <?=$autista['modello']?></div>
        <div class="card-subtitle text-gray">Targa: <?=$autista['targa']?></div>
    </div>
    <div class="card-body">
        <p>Email: <?=$autista['email']?></p>
        <p>Telefono: <?=$autista['nTelefono']?></p>
        <p>Scadenza Patente: <?=$autista['dataScadenza']?></p>
    </div>
    <div class="card-footer">
        <a href="<?=$base_path?>/autisti">Torna all'elenco autisti</a>
    </div>
</div>