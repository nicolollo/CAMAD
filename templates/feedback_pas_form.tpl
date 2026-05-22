<?php
/**
 * @var $passeggero // Array con i dati del passeggero recuperati dal DB
 * @var $base_path  // Percorso base dell'applicazione
 */
?>
<?php $this->layout('home', ['title' => 'Valuta Passeggero']) ?>

<div class="container">
    <h1>Lascia un feedback per il Passeggero</h1>
    <p>Esprimi il tuo giudizio sul passeggero: <strong><?=$this->e($passeggero['nome'])?> <?=$this->e($passeggero['cognome'])?></strong></p>
    
    <form method="POST" action="<?=$base_path?>/feedback-passeggero/salva" class="form-feedback">
        
        <input type="hidden" name="idPasseggero" value="<?=$passeggero['idPasseggero']?>">
        <input type="hidden" name="idAutista" value="1"> 

        <div class="form-group" style="margin-bottom: 15px;">
            <label for="voto">Voto al Passeggero (da 1 a 5):</label>
            <select name="voto" id="voto" required class="form-control">
                <option value="5">5 ★★★★★ (Ottimo passeggero, educato e puntuale)</option>
                <option value="4">4 ★★★★☆ (Buon comportamento)</option>
                <option value="3">3 ★★★☆☆ (Nella norma)</option>
                <option value="2">2 ★★☆☆☆ (Poco puntuale / Rumoroso)</option>
                <option value="1">1 ★☆☆☆☆ (Maleducato o non si è presentato)</option>
            </select>
        </div>

        <div class="form-group" style="margin-bottom: 15px;">
            <label for="recensione">Recensione scritta:</label>
            <input type="text" name="recensione" id="recensione" maxlength="60" placeholder="Scrivi un breve commento (Max 60 caratteri)..." required class="form-control">
            <small style="color: gray;">Il commento non può superare i 60 caratteri.</small>
        </div>

        <button type="submit" class="btn btn-primary">Registra Feedback</button>
        <a href="<?=$base_path?>/" class="btn-cancel">Annulla</a>
    </form>
</div>