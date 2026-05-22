<?php
/**
 * @var $feedbacks  // Array contenente tutti i feedback dei passeggeri estratti dal DB
 * @var $base_path  // Percorso base dell'applicazione
 */
?>
<?php $this->layout('home', ['title' => 'Elenco Feedback Passeggeri']) ?>

<h1>Elenco Feedback Passeggeri</h1>

<?php if (!empty($feedbacks)): ?>
    <ul>
        <?php foreach ($feedbacks as $f): ?>
            <li>
                <strong>Passeggero #<?=$this->e($f['idPasseggero'])?></strong> 
                valutato da Autista #<?=$this->e($f['idAutista'])?> 
                - Voto: <strong><?=$this->e($f['voto'])?>/5 ★</strong>
                <p><em>"<?=$this->e($f['recensione'])?>"</em></p>
            </li>
        <?php endforeach; ?>
    </ul>
<?php else: ?>
    <p>Nessun feedback presente nel database.</p>
<?php endif; ?>

<hr>
<a href="<?=$base_path?>/">Torna alla Home</a>