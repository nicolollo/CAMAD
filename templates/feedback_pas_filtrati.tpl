<?php $this->layout('home', ['title' => 'Reputazione Passeggeri']) ?>

<div class="container">
    <h1>Filtro Affidabilità Passeggeri (Viaggio #<?=$idViaggio?>)</h1>
    <p>Passeggeri con un punteggio medio recensioni superiore a <strong><?=$soglia?></strong> stelle nella tabella feedbackpas.</p>

    <?php if (!empty($passeggeri)): ?>
        <ul>
            <?php foreach ($passeggeri as $p): ?>
                <li>
                    <strong><?=$this->e($p['nome'])?> <?=$this->e($p['cognome'])?></strong> 
                    <span>Media Storica: <?=number_format($p['votoMedio'], 2)?> ★</span>
                </li>
            <?php endforeach; ?>
        </ul>
    <?php else: ?>
        <p>Nessun passeggero soddisfa questo criterio di ricerca.</p>
    <?php endif; ?>
</div>