<?php $this->layout('home', ['title' => 'Dettaglio Passeggero']) ?>

<h1>Profilo Passeggero: <?=$passeggero['nome']?> <?=$passeggero['cognome']?></h1>

<div class="card">
    <div class="card-header">
        <div class="card-title h5">Documento: <?=$passeggero['nDocumento']?></div>
    </div>
    <div class="card-body">
        <p>Email: <?=$passeggero['email']?></p>
        <p>Telefono: <?=$passeggero['nTelefono']?></p>
    </div>
    <div class="card-footer">
        <a href="<?=$base_path?>/passeggeri">Torna all'elenco passeggeri</a>
    </div>
</div>