<?php $this->layout('home', ['title' => 'Valuta Autista']) ?>

<div class="container">
    <h1>Lascia una recensione all'Autista: <?=$this->e($autista['nome'])?> <?=$this->e($autista['cognome'])?></h1>
    
    <form method="POST" action="<?=$base_path?>/feedback-autista/nuovo">
        <input type="hidden" name="idAutista" value="<?=$autista['idAutista']?>">
        <input type="hidden" name="idPasseggero" value="1"> 

        <label for="voto">Voto Conducente:</label>
        <select name="voto" id="voto" required>
            <option value="5">5 Stelle (Eccellente)</option>
            <option value="4">4 Stelle (Buono)</option>
            <option value="3">3 Stelle (Medio)</option>
            <option value="2">2 Stelle (Scarso)</option>
            <option value="1">1 Stella (Pessimo)</option>
        </select>

        <label for="recensione">Recensione (Max 60 caratteri):</label>
        <input type="text" name="recensione" id="recensione" maxlength="60" required>

        <button type="submit">Invia Feedback Autista</button>
    </form>
</div>