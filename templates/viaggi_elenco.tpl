<?php
/**
 * @var $viaggi          // Array contenente i record dei viaggi trovati
 * @var $partenza        // Stringa della città di partenza cercata
 * @var $destinazione    // Stringa della città di destinazione cercata
 * @var $data            // Data inserita nel form
 * @var $base_path       // Sottocartella dell'applicazione (es. /carpooling)
 */
?>
<?php $this->layout('home', ['title' => 'Cerca Viaggi']) ?>

<div class="container">
    <h1>Cerca un Passaggio</h1>
    
    <form method="GET" action="<?=$base_path?>/viaggi/cerca" class="search-form">
        <input type="text" name="partenza" placeholder="Città Partenza" value="<?=htmlspecialchars($partenza)?>" required>
        <input type="text" name="destinazione" placeholder="Città Arrivo" value="<?=htmlspecialchars($destinazione)?>" required>
        <input type="date" name="data" value="<?=htmlspecialchars($data)?>" required>
        <button type="submit">Cerca</button>
    </form>

    <hr>

    <?php if (!empty($viaggi)): ?>
        <h2>Viaggi disponibili per la tratta selezionata</h2>
        <table class="table-carpooling">
            <thead>
                <tr>
                    <th>Conducente</th>
                    <th>Orario Partenza</th>
                    <th>Veicolo</th>
                    <th>Contributo</th>
                    <th>Dettagli</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($viaggi as $v): ?>
                <tr>
                    <td><?=$this->e($v['nome'])?> <?=$this->e($v['cognome'])?></td>
                    <td><?=$this->e($v['ora'])?></td>
                    <td><?=$this->e($v['modello'])?> (<?=$this->e($v['targa'])?>)</td>
                    <td><strong><?=$this->e($v['contributoEconomico'])?> €</strong></td>
                    <td>
                        <a href="<?=$base_path?>/viaggio/<?=$v['idViaggio']?>" class="btn">Visualizza</a>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    <?php else: ?>
        <p class="alert">Nessun viaggio trovato. Prova a cambiare i parametri di ricerca o la data.</p>
    <?php endif; ?>
</div>