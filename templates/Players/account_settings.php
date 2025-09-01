 
<?php $this->assign('title', 'Account Settings'); ?>
<?php $this->start('css'); ?>
    <?= $this->Html->css('ktdatatable.css'); ?>
    <?= $this->Html->css('../js/plugins/intl-tel-input/css/intlTelInput.css'); ?>
<?php $this->end(); ?>
 
 <!-- Header -->
<header class="header position-fixed">
    <div class="row">
        <div class="col">
            <a href="javascript:void(0)" target="_self" class="btn btn-44 menu-btn">
                <i class="bi bi-list"></i>
            </a>
        </div>
        <div class="col-auto align-self-center text-center">
            <h5>Account Settings</h5>
        </div>
        <div class="col">
        </div>
    </div>
</header>
<!-- Header ends -->

<!-- main page content -->
<div class="main-container container">

        <div class="row">

            <div class="col-lg-4 offset-lg-4 col-md-6 offset-md-3">
                <?php 
                    $break24H = '';
                    $break6M = '';
                    $dailyLimit = '';
                    $weeklyLimit = '';
                    $monthlyLimit = '';

                    $depositLimit = 0.00;
                    foreach($playerSettings as $playerSetting)
                    {
                        switch ($playerSetting->name) {
                            case '24 HRS BREAK':
                                if($playerSetting->status == 'ENABLED')
                                {
                                    $break24H = 'CHECKED';
                                }
                                break;
                            case '6 MONTHS BREAK':
                                if($playerSetting->status == 'ENABLED')
                                {
                                    $break6M = 'CHECKED';
                                }
                                break;
                            case 'DAILY LIMIT':
                                if($playerSetting->status == 'ENABLED')
                                {
                                    $dailyLimit = 'CHECKED';
                                }
                                $depositLimit = $playerSetting->value;
                                break;
                            case 'WEEKLY LIMIT':
                                if($playerSetting->status == 'ENABLED')
                                {
                                    $weeklyLimit = 'CHECKED';
                                }
                                $depositLimit = $playerSetting->value;
                                break;
                            case 'MONTHLY LIMIT':
                                if($playerSetting->status == 'ENABLED')
                                {
                                    $monthlyLimit = 'CHECKED';
                                }
                                $depositLimit = $playerSetting->value;
                                break;
                            default:
                                $break24H = '';
                                $break6M = '';
                                $dailyLimit = '';
                                $weeklyLimit = '';
                                $monthlyLimit = '';
                        }
                    }
                
                ?>

                <div class="section mt-3 pb-1">
                    <div class="card">
                        <div class="card-body">
                            <div class="text-center font-16 mt-1 f-nulshock">Player Protection</div>
                            <p class="mt-1">Vivendi Intermedia S.A. fully supports responsible gaming and to ensure that you continue to enjoy safe and manageable play.</p>
                            <?= $this->Form->create(null, ['id' => 'accountSettings']); ?>
                            <div class="listview-title mt-1 f-nulshock">Take a break</div>
                            <ul class="listview simple-listview">
                                <li>
                                    <div>Take a break for 24 hours</div>
                                    <div class="custom-control custom-switch">
                                        <input type="checkbox" class="custom-control-input break-switch" id="24hrs-switch" data-name="24 HRS BREAK" <?= $break24H; ?> >
                                        <label class="custom-control-label" for="24hrs-switch"></label>
                                    </div>
                                </li>
                                <li>
                                    <div>Take a break for 6 months</div>
                                    <div class="custom-control custom-switch">
                                        <input type="checkbox" class="custom-control-input break-switch" id="6months-switch" data-name="6 MONTHS BREAK" <?= $break6M; ?> >
                                        <label class="custom-control-label" for="6months-switch"></label>
                                    </div>
                                </li>
                            </ul>

                            <div class="listview-title mt-3 f-nulshock">Deposit Limits</div>
                            <ul class="listview simple-listview">
                                <li>
                                    <div class="form-group mt-2">
                                        <input type="number" class="form-control" id="amount-limit" step="1" placeholder="Deposit Limit Amount" value="<?= $depositLimit; ?>">
                                    </div>
                                </li>
                                <li>
                                    <div>Daily</div>
                                    <div class="custom-control custom-switch">
                                        <input type="checkbox" class="custom-control-input switch-limit" id="daily-switch" data-name="DAILY LIMIT" <?= $dailyLimit; ?> >
                                        <!-- <input type="number" class="custom-control-label" id="daily" step="1"> -->
                                        <label class="custom-control-label" for="daily-switch"></label>
                                    </div>
                                </li>
                                <li>
                                    <div>Weekly</div>
                                    <div class="custom-control custom-switch">
                                        <input type="checkbox" class="custom-control-input switch-limit" id="weekly-switch" data-name="WEEKLY LIMIT" <?= $weeklyLimit; ?> >
                                        <!-- <input type="number" class="custom-control-label" id="weekly" step="1"> -->
                                        <label class="custom-control-label" for="weekly-switch"></label>
                                    </div>
                                </li>
                                <li>
                                    <div>Monthly</div>
                                    <div class="custom-control custom-switch">
                                        <input type="checkbox" class="custom-control-input switch-limit" id="monthly-switch" data-name="MONTHLY LIMIT" <?= $monthlyLimit; ?> >
                                        <!-- <input type="number" class="custom-control-label" id="monthly" step="1"> -->
                                        <label class="custom-control-label" for="monthly-switch"></label>
                                    </div>
                                </li>
                            </ul>
                        
                            <?= $this->Form->end(); ?>
                        </div>
                    </div>
                    
                </div>
            </div>
        </div>

          
        

        <div class="modal fade dialogbox" id="settingConfirm" data-backdrop="static" tabindex="-1" role="dialog" aria-hidden="true" style="display: none;">
            <div class="modal-dialog" role="document">
                <div class="modal-content" id="modal-content">
                    <div class="modal-body pr-0" >
                        <div class="row m-0">
                            <div class="col-4">
                                <div class="modal-icon">
                                    <ion-icon name="alert-circle-outline"></ion-icon>
                                </div>
                            </div>
                            <div class="col-6 m-t-37" id="settingMessage"></div>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <div class="btn-inline">
                            <button id="cancelBtn" class="btn" data-bs-dismiss="modal">CANCEL</button>
                            <button id="confirmBtn" class="btn" data-bs-dismiss="modal">OK</button>
                        </div>
                    </div>
                </div>
            </div>
        </div>


    </div>
    <!-- * App Capsule -->



<?php $this->start('scriptBottom'); ?>
    <?= $this->Html->script('plugins/intl-tel-input/js/utils.js'); ?>
    <?= $this->Html->script('plugins/intl-tel-input/js/intlTelInput.min.js'); ?>
    <?= $this->Html->script([
        'plugins/metro/general/perfect-scrollbar/dist/perfect-scrollbar.js',
        'plugins/metro/general/block-ui/jquery.blockUI.js',
        'plugins/metro/scripts.bundle.js'
        ]);?>
    <?= $this->Html->script('app/players/account-settings.js') ?>
<?php $this->end(); ?>