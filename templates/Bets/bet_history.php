<?php
    function number_format_precise($number, $decimal)
    {
        $number = explode('.', $number);
        $formattedNumber = $number[0];
        if(count($number) == 2 && $decimal > 0)
        {
            $formattedNumber = number_format($number[0]).'.'.substr($number[1], 0, $decimal);
        }
        return $formattedNumber;
    }

?>

<?php if(count($bets) == 0) { ?>
<h4 class="text-center">No Bets</h4>
<?php }  else { ?>
<div class="table-responsive mt-1" >
    <table class="table" id="betHistoryDT">
        <thead>
            <tr>
                <td></td><td></td> <td></td>
            </tr>
        </thead>
        <tbody>
        <?php foreach($bets as $bet) { ?>
        <?php
            $color = 'secondary';
            $icon = '';
            $sideColor = '';
            $resultColor = '';
    
            switch ($bet['fight']['winner']) {
                case 'MERON':
                    $color = 'danger';
                    break;
                case 'WALA':
                    $color = 'primary';
                    break;
                case 'DRAW':
                    $color = 'success';
                    break;
                case 'CANCEL':
                    $color = 'secondary';
                    break;
            }

            switch ($bet['side']) {
                case 'MERON':
                    $sideColor = 'danger';
                    break;
                case 'WALA':
                    $sideColor = 'primary';
                    break;
            }

            $odd = '';
            if($bet['result'] == 'WIN')
            {
                $resultColor = 'text-success';
                $icon = '<i class="text-success bi bi-check-circle-fill"></i>';

                if($bet['side'] == 'MERON')
                {
                    $odd = (float)$bet['fight']['meron_odds'] + 1 ;
                }
                if($bet['side'] == 'WALA')
                {
                    $odd = (float)$bet['fight']['wala_odds'] + 1;
                }

                $odd = substr((string)$odd,0,6);
                
                $oddsArr = explode('.', $odd);
                if(count($oddsArr) == 2)
                {
                    $oddsArr[1] = substr($oddsArr[1], 0, 2);

                    if(strlen($oddsArr[1]) == 0 )
                    {
                        $oddsArr[1] = $oddsArr[1].'00';
                    }

                    if(strlen($oddsArr[1]) == 1 )
                    {
                        $oddsArr[1] = $oddsArr[1].'0';
                    }
                }
                $odd = $oddsArr[0].'.'.$oddsArr[1];
            }

            if($bet['result'] == 'LOSE')
            {
                $resultColor = 'text-danger';
                $icon = '<i class="text-danger bi bi-x-circle-fill"></i>';
            }
            $resultColor = '';
        ?>
        <tr>
            <td class="pl-1 pr-1 text-center align-middle">
                <span class="badge badge-<?= $color; ?> badge-result"><?= $bet['fight']['no']; ?></span>
            </td>
            <td class="pl-1 pr-1 text-center">
                <p ><b><span class="text-<?= $sideColor; ?> ls-02 btn btn-light btn-sm" ><?= $bet['side']; ?></span></b></p>
                <p class="<?= $resultColor; ?>"><b><?= $icon; ?> <?= $bet['result']; ?> <?= $odd; ?></b></p>
            </td>
            <td class="pl-1 pr-1 text-end">
                <p class="-ls-02 font-15"><b><?= number_format($bet['amount'],2); ?></b></p>
                <p class="- ls-02   font-15"><b><?= number_format($bet['pay_out'],2); ?> </b></p>
            </td>
        </tr>
        <?php } ?>
        </tbody>
    </table>
</div>
<?php } ?>

<script>
	$('#betHistoryDT').DataTable( {
        retrieve: true,
        "order": [[ 0, "desc" ]],
        "drawCallback": function() {
            $(this.api().table().header()).hide();
        }
	} );
</script>