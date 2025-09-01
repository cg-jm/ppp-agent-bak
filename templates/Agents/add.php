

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
                        
                            <h2 class="text-center">New Agent</h2>
                        
                            <?= $this->Form->create(null, [ 'id' => 'addForm' ]); ?> 
                                <div class="form-group ">
                                    <div class="input-wrapper">
                                        <label>First Name <span class="text-danger">*</span></label>
                                        <input type="text" class="form-control" name="first_name" id="first-name" >
                                        <i class="clear-input">
                                            <ion-icon name="close-circle"></ion-icon>
                                        </i>
                                    </div>
                                </div>
                                <div class="form-group ">
                                    <div class="input-wrapper">
                                        <label>Last Name <span class="text-danger">*</span></label>
                                        <input type="text" class="form-control" name="last_name" id="last-name" >
                                        <i class="clear-input">
                                            <ion-icon name="close-circle"></ion-icon>
                                        </i>
                                    </div>
                                </div>

                                <div class="form-group ">
                                    <div class="input-wrapper">
                                        <label>Username <span class="text-danger">*</span></label>
                                        <input type="text" class="form-control" name="username" id="username" >
                                    </div>
                                </div>

                                <div class="form-group ">
                                    <div class="input-wrapper">
                                        <label>Email <span class="text-danger">*</span></label>
                                        <input type="email" class="form-control" name="email" id="email" >
                                        <i class="clear-input">
                                            <ion-icon name="close-circle"></ion-icon>
                                        </i>
                                    </div>
                                </div>
                                <div class="form-group ">
                                    <div class="input-wrapper">
                                        <label>Mobile</label>
                                        <input type="text" class="form-control" name="mobile" id="mobile" >
                                        <i class="clear-input">
                                            <ion-icon name="close-circle"></ion-icon>
                                        </i>
                                    </div>
                                </div>

                                <div class="form-group">
                                    <div class="input-wrapper">
                                        <label>Initial Load</label>
                                        <input type="number" class="form-control" name="initial_load" id="initial-load" autocomplete="off">
                                    </div>
                                </div>

                                <div class="form-group">
                                    <div class="input-wrapper">
                                        <label>Maximum Load Treshold</label>
                                        <input type="text" class="form-control" name="max_load_threshold" id="max-load-threshold" autocomplete="off">
                                    </div>
                                </div>

                                <?php
                                    $disabled = '';
                                    $downlineRate = $agent->commission_rate / 2;
                                    $comTypeOption = '';
                                    if($agent->commission_rate_type == 'FIXED')
                                    {
                                        $disabled = 'disabled';
                                        $comTypeOption = 'd-none';
                                    }
                                    $options = [ 'FLEXIBLE' => 'FLEXIBLE', 'FIXED' => 'FIXED' ];
                                ?>
                                <div class="alert alert-danger mb-3 mt-5 <?= $comTypeOption; ?>" role="alert">
                                    Please review <b>COMMISSION RATE</b> & <b>DAGASTAR WITHDRAWAL</b> for it will be final and can not be modified once saved.
                                </div>

                                <div class="form-group <?= $comTypeOption; ?>">
                                    <div class="input-wrapper">
                                        <label>Commission Rate <span class="text-danger">* ( From 0.1% to <?= $agent->commission_rate; ?>%)</span></label>
                                        <input type="number" class="form-control" name="com_rate" id="com-rate" value="<?= $downlineRate; ?>" <?= $disabled; ?> max=<?= $agent->commission_rate; ?> min=0.1>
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
                                        <label>House # / Building # / Building name</label>
                                        <input type="text" class="form-control" name="building" id="building" >
                                        <i class="clear-input">
                                            <ion-icon name="close-circle"></ion-icon>
                                        </i>
                                    </div>
                                </div>


                                <div class="form-group ">
                                    <div class="input-wrapper">
                                        <label>Street</label>
                                        <input type="text" class="form-control" name="street" id="street" >
                                        <i class="clear-input">
                                            <ion-icon name="close-circle"></ion-icon>
                                        </i>
                                    </div>
                                </div>

                                <div class="form-group ">
                                    <div class="input-wrapper">
                                        <label>City</label>
                                        <input type="text" class="form-control" name="city" id="city" >
                                        <i class="clear-input">
                                            <ion-icon name="close-circle"></ion-icon>
                                        </i>
                                    </div>
                                </div>

                                <div class="form-group ">
                                    <div class="input-wrapper">
                                        <label>State / Province / Region</label>
                                        <input type="text" class="form-control" name="province" id="province" >
                                        <i class="clear-input">
                                            <ion-icon name="close-circle"></ion-icon>
                                        </i>
                                    </div>
                                </div>

                                <div class="form-group ">
                                    <div class="input-wrapper">
                                        <label>Country</label>
                                        <input type="text" class="form-control" name="country" id="country" >
                                        <i class="clear-input">
                                            <ion-icon name="close-circle"></ion-icon>
                                        </i>
                                    </div>
                                </div>

                                <div class="form-group ">
                                    <div class="input-wrapper">
                                        <label>Zip Code</label>
                                        <input type="text" class="form-control" name="zip_code" id="zip-code" >
                                        <i class="clear-input">
                                            <ion-icon name="close-circle"></ion-icon>
                                        </i>
                                    </div>
                                </div>

                                
                       
                                <h3 class="mt-4">Contacts <small class="text-danger">( Will be visible to Player's Console )</small></h3>
                                <div class="divider mb-3 mt-1"></div>
                                <div class="form-group ">
                                    <div class="input-wrapper">
                                        <label>Contact Email</label>
                                        <input type="text" class="form-control" name="contact_email" id="contact-email" >
                                    </div>
                                </div>

                                <div class="form-group ">
                                    <div class="input-wrapper">
                                        <label>Contact # </label>
                                        <input type="text" class="form-control" name="contact_no" id="contact-no" >
                                    </div>
                                </div>

                                <div class="form-group ">
                                    <div class="input-wrapper">
                                        <label>Contact FB URL</label>
                                        <input type="text" class="form-control" name="contact_fb_url" id="contact-fb-url" >
                                    </div>
                                </div>

                        
                                <div class="form-group">
                                    <button class="btn btn-danger btn-block shadowed" id="addBtn">
                                        <span class="spinner-border spinner-border-sm mr-05 d-none" id="btn-spinner" role="status" aria-hidden="true"></span>&nbsp;
                                        SUBMIT 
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
        // '../bower_components/metro/general/js-cookie/src/js.cookie.js',
        'plugins/metro/general/perfect-scrollbar/dist/perfect-scrollbar.js',
        // '../bower_components/metro/general/sticky-js/dist/sticky.min.js',
        'plugins/metro/general/block-ui/jquery.blockUI.js',
        'plugins/metro/scripts.bundle.js'
        ]);?>

    <?= $this->Html->script('app/agents/add.js'); ?>

<?php $this->end(); ?>



