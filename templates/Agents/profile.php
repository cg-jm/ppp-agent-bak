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

                <div class="section pt-3 mb-5">
                    <div class="row">
                        <div class="col-lg-6 offset-lg-3 col-md-6 offset-md-3">
                            <div class="card">
                                <div class="card-body">
                                    <h2 class="text-center mb-3"><?= $this->Html->image('password.png', ['class' => 'img-fluid mb-2', 'width' => '35px']); ?> CHANGE PASSWORD</h2>
                                    <?= $this->Form->create(null, ['id' => 'passwordForm']); ?>
                                    <input type="hidden" class="form-control" name="mobile" id="hidden-mobile" value="<?= h($agent->mobile); ?>">
                                    
                                    <div class="form-group form-floating mb-3">
                                        <input type="password" class="form-control" name="password" id="password" autocomplete="off" value="">
                                        <label class="form-control-label">Current Password <span class="text-danger">*</span></lable>
                                    </div>

                                    <div class="form-group form-floating mb-3">
                                        <input type="password" class="form-control" name="new_password" id="new-password" autocomplete="off" value="">
                                        <label class="form-control-label">New Password <span class="text-danger">*</span></lable>
                                    </div>

                                    <div class="form-group form-floating mb-3">
                                        <input type="password" class="form-control" name="confirm_password" id="confirm-password" autocomplete="off" value="">
                                        <label class="form-control-label">Confirm Password <span class="text-danger">*</span></lable>
                                    </div>

                                    <div class="section d-grid mt-2">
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
    <?= $this->Html->script('app/agents/profile.js') ?>
<?php $this->end(); ?>