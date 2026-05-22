<?php
/**
 * @var $datiEmail  // Risultato della JOIN tra richiesta, passeggero, viaggio e autista
 */
?>
<?php $this->layout('home', ['title' => 'Anteprima Promemoria']) ?>

<div class="email-preview">
    <h1>Anteprima Email di Conferma Viaggio</h1>
    <p class="help-text">Questo è il testo generato automaticamente dal sistema per essere inviato al passeggero:</p>

    <?php if ($datiEmail): ?>
        <div class="email-box" style="border: 1px dashed #333; padding: 20px; background-color: #fff8f0;">
            <p><strong>Da:</strong> assistenza@carpooling.it</p>
            <p><strong>A:</strong> <?=$this->e($datiEmail['emailPasseggero'])?></p>
            <p><strong>Oggetto:</strong> Il tuo viaggio è confermato! - Riepilogo Prenotazione</p>
            <hr>
            
            <p>Gentile <strong><?=$this->e($datiEmail['nomePasseggero'])?></strong>,</p>
            <p>Siamo felici di informarti che la tua richiesta di prenotazione è stata ufficialmente accettata.</p>
            
            <h3>Dettagli dell'itinerario:</h3>
            <ul>
                <li><strong>Tratta:</strong> <?=$this->e($datiEmail['cittaPartenza'])?> ➔ <?=$this->e($datiEmail['cittaDestinazione'])?></li>
                <li><strong>Giorno:</strong> <?=$this->e($datiEmail['data'])?></li>
                <li><strong>Orario di Partenza:</strong> <?=$this->e($datiEmail['ora'])?></li>
            </ul>

            <h3>Il tuo Autore/Conducente:</h3>
            <ul>
                <li><strong>Nome:</strong> <?=$this->e($datiEmail['nomeAutista'])?> <?=$this->e($datiEmail['cognomeAutista'])?></li>
                <li><strong>Vettura:</strong> <?=$this->e($datiEmail['modello'])?> (Targa: <?=$this->e($datiEmail['targa'])?>)</li>
            </ul>
            
            <p>Ricordati di presentarti al punto di ritrovo con qualche minuto di anticipo. Buon viaggio!</p>
        </div>
    <?php else: ?>
        <p class="error">Impossibile generare l'email. La prenotazione non esiste o non è stata ancora accettata dall'autista.</p>
    <?php endif; ?>
</div>