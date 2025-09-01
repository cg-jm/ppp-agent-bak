

<?php $this->assign('title', 'Loading'); ?>

<!-- Header -->
<header class="header position-fixed">
    <div class="row">
        <div class="col">
            <a href="javascript:void(0)" target="_self" class="btn btn-light btn-44 menu-btn">
                <i class="bi bi-list"></i>
            </a>
        </div>
        <div class="col-auto align-self-center text-center">
            <h5>MY AGENTS</h5>
        </div>
        <div class="col">
        </div>
    </div>
</header>
<!-- Header ends -->

<!-- main page content -->
<div class="main-container container">

  

    <div class="section mt-3 mb-3">
        <div class="row">
        <div class="col-lg-6 offset-lg-3 col-md-6 offset-md-3">
                <div class="card">
                    <div class="card-body">

                        
                        <div id="creditCardContainer" class="mt-2">
                        
                            <h2 class="text-center">Activate Agent</h2>
                            <?= $this->Flash->render(); ?>
                        
                            <?= $this->Form->create($agent, [ 'id' => 'activateForm' ]); ?> 
                            <?= $this->Form->hidden('id', ['id' => 'id']); ?>
                                <div class="form-group ">
                                    <div class="input-wrapper">
                                        <label>First Name <span class="text-danger">*</span></label>
                                        <input type="text" class="form-control" name="first_name" id="first-name" value="<?= $agent->first_name; ?>" readonly disabled>
                                        <i class="clear-input">
                                            <ion-icon name="close-circle"></ion-icon>
                                        </i>
                                    </div>
                                </div>
                                <div class="form-group ">
                                    <div class="input-wrapper">
                                        <label>Last Name <span class="text-danger">*</span></label>
                                        <input type="text" class="form-control" name="last_name" id="last-name" value="<?= $agent->last_name; ?>" readonly disabled>
                                        <i class="clear-input">
                                            <ion-icon name="close-circle"></ion-icon>
                                        </i>
                                    </div>
                                </div>
                                
                                <div class="form-group ">
                                    <div class="input-wrapper">
                                        <label>Username <span class="text-danger">*</span></label>
                                        <input type="text" class="form-control" name="username" id="username" value="<?= $agent->username; ?>" readonly disabled>
                                    </div>
                                </div>

                                <?php
                                    $disabled = '';
                                    $downlineRate = $upline->commission_rate / 2;
                                    $comTypeOption = '';
                                    if($upline->commission_rate_type == 'FIXED')
                                    {
                                        $disabled = 'disabled';
                                        $comTypeOption = 'd-none';
                                    }
                                    $options = [ 'FLEXIBLE' => 'FLEXIBLE', 'FIXED' => 'FIXED' ];
                                ?>
                                <div class="alert alert-danger mb-2 <?= $comTypeOption; ?>" role="alert">
                                    Please review <b>COMMISSION RATE</b> & <b>DAGASTAR WITHDRAWAL</b> for it will be final and can not be modified once saved.
                                </div>

                                <div class="form-group <?= $comTypeOption; ?>">
                                    <div class="input-wrapper">
                                        <label>Commission Rate <span class="text-danger">* ( From 0.1% to <?= $upline->commission_rate; ?>%)</span></label>
                                        <input type="number" class="form-control" name="com_rate" id="com-rate" value="<?= $downlineRate; ?>" <?= $disabled; ?> max=<?= $upline->commission_rate; ?> min=0.1>
                                    </div>
                                </div>

                                <div class="form-group">
                                    <div class="input-wrapper">
                                        <label>Allow DAGASTAR Withdrawal <span class="text-danger">*</span></label>
                                        <?php $options = ['YES' => 'YES', 'NO' => 'NO']; ?>
                                        <?= $this->Form->control('allow_emonix_withdrawal', ['class' => 'form-control', 'options' => $options, 'label' => false, 'empty' => 'Select option...']); ?>
                                    </div>
                                </div>

                                <div class="form-group ">
                                    <div class="input-wrapper">
                                        <label>Status <span class="text-danger">*</span></label>
                                        <input type="text" class="form-control" name="status" id="status" value="ACTIVE" readonly disabled>
                                    </div>
                                </div>

                               
                                <div class="form-group">
                                    <button class="btn btn-danger btn-block shadowed" id="activateBtn">
                                        <span class="spinner-border spinner-border-sm mr-05 d-none" id="btn-spinner" role="status" aria-hidden="true"></span>&nbsp;
                                        ACTIVATE 
                                    </button>
                                </div>
                            <?= $this->Form->end(); ?>
                        </div>


                    </div>
                </div>

            </div>

            

        </div>
    </div>

 


</div>
<!-- * App Capsule -->



<?php $this->start('css'); ?>
    <?= $this->Html->css('ktdatatable.css'); ?>
<?php $this->end(); ?>

<?php $this->start('scriptBottom'); ?>
   
    <?= $this->Html->script([
        'plugins/metro/general/perfect-scrollbar/dist/perfect-scrollbar.js',
        'plugins/metro/general/block-ui/jquery.blockUI.js',
        'plugins/metro/scripts.bundle.js'
        ]);?>

    <?= $this->Html->script('app/agents/activate.js'); ?>

<?php $this->end(); ?>



