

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
            <div class="col-md-6">
                <div class="card">
                    <div class="card-body">

                        
                        <div id="creditCardContainer" class="mt-2">
                        
                            <h2 class="text-center mb-3"><?= $this->Html->image('profile/profile.png', ['class' => 'img-fluid mb-2', 'width' => '35px']); ?> UPDATE AGENT</h2>
                            <?= $this->Form->create($agent, [ 'id' => 'editForm' ]); ?> 
                            <?= $this->Form->hidden('id', ['id' => 'id']); ?>
                                <div class="form-group form-floating mb-3">
                                    <input class="form-control" name="username" id="username"  value="<?= h($agent->username); ?>" readonly>
                                    <label class="form-control-label">Username</lable>
                                </div>
                                <div class="form-group form-floating mb-3">
                                    <input class="form-control" name="first_name" id="first-name" value="<?= h($agent->first_name); ?>" >
                                    <label class="form-control-label">First Name </lable>
                                </div>
                                <div class="form-group form-floating mb-3">
                                    <input class="form-control" name="last_name" id="last-name" value="<?= h($agent->last_name); ?>" >
                                    <label class="form-control-label">Last Name </lable>
                                </div>
                                <div class="form-group form-floating mb-3">
                                    <input class="form-control" name="building" id="building"  value="<?= h($agent->building); ?>" >
                                    <label class="form-control-label">House # / Building # / Building name</lable>
                                </div>
                                <div class="form-group form-floating mb-3">
                                    <input class="form-control" name="street" id="street"  value="<?= h($agent->street); ?>" >
                                    <label class="form-control-label">Street</lable>
                                </div>
                                <div class="form-group form-floating mb-3">
                                    <input class="form-control" name="city" id="city"  value="<?= h($agent->city); ?>" >
                                    <label class="form-control-label">City</lable>
                                </div>
                                <div class="form-group form-floating mb-3">
                                    <input class="form-control" name="province" id="province"  value="<?= h($agent->province); ?>" >
                                    <label class="form-control-label">State / Province / Region</lable>
                                </div>

                                <div class="form-group form-floating mb-3">
                                    <input class="form-control" name="country" id="country"  value="<?= h($agent->country); ?>" >
                                    <label class="form-control-label">Country</lable>
                                </div>

                                <div class="form-group form-floating mb-3">
                                    <input class="form-control" name="zip_code" id="zip-code"  value="<?= h($agent->zip_code); ?>" >
                                    <label class="form-control-label">Zip Code</lable>
                                </div>

                                

                                <div class="form-group form-floating mb-3">
                                    <select class="form-control" id="status" name="status">
                                        <?php 
                                            $s1 = '';
                                            $s2 = '';
                                            if($agent->status == "ACTIVE") {
                                                $s1 = 'selected';
                                            }
                                            if($agent->status == "INACTIVE") {
                                                $s2 = 'selected';
                                            }
                                        ?>
                                        <option value="ACTIVE" <?= $s1; ?>>ACTIVE</option>
                                        <option value="INACTIVE" <?= $s2; ?>>INACTIVE</option>
                                    </select>
                                    <label class="form-control-label" >Status <span class="text-danger">*</span></lable>
                                </div>

                            
                                <div class="form-group form-floating mb-3">
                                    <input type="email" class="form-control" name="email" id="email"  value="<?= h($agent->email); ?>" readonly>
                                    <label class="form-control-label">Email</lable>
                                </div>
                                <div class="form-group form-floating mb-3">
                                    <input class="form-control" name="mobile" id="mobile"  value="<?= h($agent->mobile); ?>" >
                                    <label class="form-control-label">Mobile</lable>
                                </div>

                                <div class="form-group form-floating mb-3">
                                    <input type="number" class="form-control" name="max_load_threshold" id="max-load-threshold" autocomplete="off" value="<?= h($agent->max_load_threshold); ?>" >
                                    <label class="form-control-label">Maximum Load Treshold</lable>
                                </div>

                                <h2 class="text-center mt-2"><?= $this->Html->image('profile/contact-book.png', ['class' => 'img-fluid mb-2', 'width' => '35px']); ?> CONTACT DETAILS</h2>
                                <h3 class="text-center"><small class="text-danger">( Will be visible to Player's Console )</small></h3>
                                <div class="divider mb-3 mt-1"></div>
                                <div class="form-group form-floating mb-3">
                                    <input type="email" class="form-control" name="contact_email" id="contact-email"  value="<?= h($agent->contact_email); ?>" >
                                    <label class="form-control-label">Contact Email</lable>
                                </div>

                                <div class="form-group form-floating mb-3">
                                    <input type="text" class="form-control" name="contact_no" id="contact-no"  value="<?= h($agent->contact_no); ?>" >
                                    <label class="form-control-label">Contact #</lable>
                                </div>

                                <div class="form-group form-floating mb-3">
                                    <input type="text" class="form-control" name="contact_fb_url" id="contact-fb-url"  value="<?= h($agent->contact_fb_url); ?>" >
                                    <label class="form-control-label">Contact FB URL</lable>
                                </div>

                               
                                <div class="form-group d-grid">
                                    <button class="btn btn-danger shadowed" id="submitBtn">
                                        <span class="spinner-border spinner-border-sm mr-05 d-none" id="btn-spinner" role="status" aria-hidden="true"></span>&nbsp;
                                        SUBMIT 
                                    </button>
                                </div>
                            <?= $this->Form->end(); ?>
                        </div>


                    </div>
                </div>

            </div>

            <div class="col-md-6">
                <div class="card">
                    <div class="card-body">
                        <h2 class="text-center mb-3"><?= $this->Html->image('profile/rate.png', ['class' => 'img-fluid mb-2', 'width' => '35px']); ?> RATE</h2>
                        
                        <?= $this->Form->create(null, [ 'id' => 'comRateForm' ]); ?> 
                      
                        <?php if($agent->level == 2) { ?>
                        <div class="form-group form-floating mb-3">
                            <input class="form-control" name="com_rate" id="com-rate-type"  value="<?= h($agent->commission_rate_type); ?>" readonly>
                            <label class="form-control-label">Rate Type</lable>
                        </div>
                        <?php } ?>
                        <div class="form-group form-floating mb-3">
                            <input class="form-control" name="com_rate" id="com-rate"  value="<?= h($agent->commission_rate); ?>" readonly>
                            <label class="form-control-label">Rate</lable>
                        </div> 
                        <?= $this->Form->end(); ?>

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

    <?= $this->Html->script('app/agents/edit.js'); ?>

<?php $this->end(); ?>



