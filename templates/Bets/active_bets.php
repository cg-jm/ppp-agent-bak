
<?php if(count($activeBets) == 0) { ?>
<h4 class="text-center">No Active Bets</h4>
<?php }  else { ?>
    <ul class="list-group list-group-flush w-100 bubble-sheet log-information">

    <?php foreach($activeBets as $activeBet) { ?>
    <?php
        $color = 'secondary';
        $icon = 'checkmark-outline';
        switch ($activeBet['side']) {
            case 'MERON':
                $color = 'danger';
                break;
            case 'WALA':
                $color = 'primary';
                break;
            case 'DRAW':
                $color = 'warning';
                break;
            case 'CANCEL':
                $color = 'secondary';
                $icon = 'close-outline';
                break;
        }

    ?>
      
        <li class="list-group-item">
            <div class="avatar avatar-15 border-<?= $color; ?> rounded-circle"></div>
            <div class="text-<?= $color; ?> badge badge-status badge-white badge-sm w-100">
                <div class="float-start"> # <?= $activeBet['id']; ?> | <?= $activeBet['side']; ?></div>
                <div class="float-end"><i class="fas fa-coins"></i> <?= number_format($activeBet['amount'],2); ?></div>
            </div>
        </li>
    <?php } ?>
    
    </ul>

<?php } ?>