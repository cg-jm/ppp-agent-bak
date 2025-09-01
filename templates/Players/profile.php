<?php $this->assign('title', 'Profile Settings'); ?>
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
            <h5>PERSONAL PROFILE</h5>
        </div>
        <div class="col">
        </div>
    </div>
</header>
<!-- Header ends -->

<!-- main page content -->
<div class="main-container container">

    <!-- <div class="row">
        <div class="col-lg-6 offset-lg-3 col-md-6 offset-md-3"> -->
   
        <div class="row mb-3">
            <div class="col-lg-6 offset-lg-3 col-md-6 offset-md-3">
                <div class="card">
                    <div class="card-header">
                        <h6><i class="bi bi-wallet2"></i> &nbsp; WALLET</h6>
                    </div>
                    <div class="card-body">
                        <div class="form-group form-floating mb-3">
                            <input type="text" class="form-control"  value="<?= number_format($player->credits,2); ?>" readonly disabled>
                            <label class="form-control-label text-white">Chips</label>
                        </div>
                        <div class="form-group form-floating">
                            <select class="form-control" name="currency_display" id="currency-display">
                                <option value="">Select currency</option>
                                <?php foreach($currencies as $currency) { ?>
                                    <?php if( $player->currency_display == $currency->code) { ?>
                                        <option value="<?= $currency->code; ?>" selected><?= $currency->code; ?></option>
                                    <?php } else { ?>
                                        <option value="<?= $currency->code; ?>"><?= $currency->code; ?></option>
                                    <?php } ?>
                                <?php } ?>
                            </select>
                            <label class="form-control-label text-white">Reference Currency</label>
                        </div>
                    </div>
                </div>
            </div>
        </div>
                <?php 
                    $mobile = $player->mobile ? $player->mobile : '';
                    $dialCode = $player->dial_code ? $player->dial_code : '';
                    $countryCode = $player->country_code ? $player->country_code : '';
                    $mobile = substr($mobile, strlen($dialCode));
                ?>
                
        <div class="row mb-3">
            <div class="col-lg-6 offset-lg-3 col-md-6 offset-md-3">
                <div class="card">
                    <div class="card-header">
                        <h6><i class="bi bi-person-bounding-box"></i> &nbsp; PROFILE</h6>
                    </div>
                    <div class="card-body">
                        <?= $this->Form->create(null, ['id' => 'profileForm']); ?>
                        
                        <div class="form-group form-floating mb-3">
                            <!-- <label>Username</label> -->
                            <input type="text" class="form-control" name="username" id="username" value="<?= h($player->username); ?>" readonly disabled>
                            <label class="form-control-label text-white">Username</label>
                        </div>
                        <div class="form-group form-floating mb-3">
                            <input type="text" class="form-control" name="first_name" id="first-name" value="<?= h($player->first_name); ?>" >
                            <label class="form-control-label text-white">First Name </label>
                        </div>
                        <div class="form-group form-floating mb-3">
                            <input type="text" class="form-control" name="last_name" id="last-name" value="<?= h($player->last_name); ?>" >
                            <label class="form-control-label text-white">Last Name </label>
                        </div>
                        

                        <div class="form-group form-floating mb-3">
                            <input type="text" class="form-control" name="building" id="building" value="<?= h($player->building); ?>">
                            <label class="form-control-label text-white">House / Building no / name</label>
                        </div>


                        <div class="form-group form-floating mb-3">
                            <input type="text" class="form-control" name="street" id="street" value="<?= h($player->street); ?>">
                            <label class="form-control-label text-white">Street</label>
                        </div>

                        <div class="form-group form-floating mb-3">
                            <input type="text" class="form-control" name="city" id="city" value="<?= h($player->city); ?>">
                            <label class="form-control-label text-white">City </label>  
                        </div>

                        <div class="form-group form-floating mb-3">
                            <input type="text" class="form-control" name="province" id="province" value="<?= h($player->province); ?>">
                            <label class="form-control-label text-white">Province / Region </label>  
                        </div>

                        <div class="form-group form-floating mb-3"><select class="form-control" name="country" id="country">
                                <option value="">Select country</option>
                                <?php foreach($countries as $country) { ?>
                                    <?php if( $country->id == $country_id) { ?>
                                        <option value="<?= $country->id; ?>" selected><?= $country->country_name; ?></option>
                                    <?php } else { ?>
                                        <option value="<?= $country->id; ?>"><?= $country->country_name; ?></option>
                                    <?php } ?>
                                <?php } ?>
                            </select>
                            <label class="form-control-label text-white">Country </label>  
                        </div>

                        <div class="form-group form-floating mb-3">
                            <input type="text" class="form-control" name="zip_code" id="zip-code" value="<?= h($player->zip_code); ?>">
                            <label class="form-control-label text-white">Zip Code </label>  
                        </div>

                        <div class="d-grid">
                            <button type="submit" class="btn btn-danger btn-block shadowed" id="save-profile-btn">
                                <span class="spinner-border spinner-border-sm mr-05 d-none" id="profileSpinner" role="status" aria-hidden="true"></span>&nbsp;
                                Update
                            </button>
                        </div>

                        <?= $this->Form->end(); ?>
                    </div>
                </div>
            </div>
                
        </div>
               

             
        <div class="row mb-3">
            <div class="col-lg-6 offset-lg-3 col-md-6 offset-md-3" id="email-card">
                <div class="card">
                    <div class="card-header">
                        <h6><i class="bi bi-envelope"></i> &nbsp; UPDATE EMAIL</h6>
                    </div>
                    <div class="card-body">
                        <?= $this->Form->create(null, ['id' => 'emailForm']); ?>
                        <?= $this->Flash->render() ?>
                        <div class="form-group form-floating mb-3">
                            <input type="email" class="form-control" name="email" id="email" value="<?= h($player->email); ?>">
                            <label class="form-control-label text-white">Email <span class="text-danger">*</span></label>     
                        </div>
                        <?php 
                            $verifyCode = $player->email_verified == 'YES' ? 'd-none' : ''; 
                            $verifyBtnLabel = $player->email_verified == 'YES' ? 'Update' : 'Verify'; 
                        ?>
                        <div class="form-group form-floating mb-3 <?= $verifyCode; ?> verify-email">
                            <input type="text" class="form-control" name="email_code" id="email-code" >
                            <label class="form-control-label text-white">Verification Code <span class="text-danger">*</span></label>      
                        </div>
                        
                        <div class="d-grid">
                            <button type="submit" class="btn btn-danger btn-block shadowed" id="save-email-btn">
                                <span class="spinner-border spinner-border-sm mr-05 d-none" id="emailSpinner" role="status" aria-hidden="true"></span>&nbsp;
                                <span id="email-btn-label"><?= $verifyBtnLabel; ?></span>
                            </button>
                        </div>
                        <div class="d-grid <?= $verifyCode; ?> verify-email mt-2">
                            <button type="button" class="btn btn-default shadowed" id="resendCodeBtn" disabled>Request New Code <span id="resend-count" class="chip chip-primary ml-2 p-1">0</span></button>
                        </div>

                        <?= $this->Form->end(); ?>

                    </div>
                </div>    
            </div>
        </div>
              

          
        <div class="row mb-3 pb-10">
            <div class="col-lg-6 offset-lg-3 col-md-6 offset-md-3">
                <div class="card">
                    <div class="card-header">
                        <h6><i class="bi bi-key"></i> &nbsp; CHANGE PASSWORD</h6>
                    </div>
                    <div class="card-body">  
                        <?= $this->Form->create(null, ['id' => 'passwordForm']); ?>
                        <input type="hidden" class="form-control" name="mobile" id="hidden-mobile" value="<?= h($player->mobile); ?>">
                        <div class="form-group form-floating mb-3">
                            <input type="password" class="form-control" name="password" id="password" >
                            <label class="form-control-label text-white">Current Password <span class="text-danger">*</span></label> 
                        </div>

                        <div class="form-group form-floating mb-3">
                            <input type="password" class="form-control" name="new_password" id="new-password" >
                            <label class="form-control-label text-white">New Password <span class="text-danger">*</span></label> 
                        </div>

                        <div class="form-group form-floating mb-3">
                            <input type="password" class="form-control" name="confirm_password" id="confirm-password" >
                            <label class="form-control-label text-white">Confirm Password <span class="text-danger">*</span></label> 
                        </div>

                    

                        <div class="d-grid">
                            <button type="submit" class="btn btn-danger btn-block shadowed" id="save-password-btn">
                            <span class="spinner-border spinner-border-sm mr-05 d-none" id="passBtn" role="status" aria-hidden="true"></span>&nbsp;
                            Update
                            </button>
                        </div>

                        <?= $this->Form->end(); ?>
                    </div>
                </div>
            </div>
        </div>
             
            <!-- </div>
        </div> -->

          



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
    <?= $this->Html->script('app/players/profile.js') ?>
<?php $this->end(); ?>