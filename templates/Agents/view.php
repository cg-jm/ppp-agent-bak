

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
            <div class="col-lg-4 mt-2">
                <div class="card">
                    <div class="card-body">

                        
                        <div id="creditCardContainer" >
                        
                            <h2 class="text-center mb-3"><?= $this->Html->image('profile/profile.png', ['class' => 'img-fluid mb-2', 'width' => '35px']); ?> AGENT DETAILS</h2>
                                <div class="form-group form-floating mb-3">
                                    <input class="form-control" name="username" id="username"  value="<?= h($agent->username); ?>" readonly>
                                    <label class="form-control-label">Username</lable>
                                </div>
                                <div class="form-group form-floating mb-3 mt-3">
                                    <input class="form-control" name="first_name" id="first-name" value="<?= h($agent->first_name); ?>" readonly>
                                    <label class="form-control-label">First Name </lable>
                                </div>
                                <div class="form-group form-floating mb-3">
                                    <input class="form-control" name="last_name" id="last-name" value="<?= h($agent->last_name); ?>" readonly>
                                    <label class="form-control-label">Last Name <span class="text-danger">*</span></lable>
                                </div>
                                <div class="form-group form-floating mb-3">
                                    <input class="form-control" name="building" id="building"  value="<?= h($agent->building); ?>" readonly>
                                    <label class="form-control-label">House # / Building # / Building name</lable>
                                </div>
                                <div class="form-group form-floating mb-3">
                                    <input class="form-control" name="street" id="street"  value="<?= h($agent->streeth); ?>" readonly>
                                    <label class="form-control-label">Street</lable>
                                </div>
                                <div class="form-group form-floating mb-3">
                                    <input class="form-control" name="city" id="city"  value="<?= h($agent->city); ?>" readonly>
                                    <label class="form-control-label">City</lable>
                                </div>
                                <div class="form-group form-floating mb-3">
                                    <input class="form-control" name="province" id="province"  value="<?= h($agent->province); ?>" readonly>
                                    <label class="form-control-label">State / Province / Region</lable>
                                </div>

                                <div class="form-group form-floating mb-3">
                                    <input class="form-control" name="country" id="country"  value="<?= h($agent->country); ?>" readonly>
                                    <label class="form-control-label">Country</lable>
                                </div>

                                <div class="form-group form-floating mb-3">
                                    <input class="form-control" name="zip_code" id="zip-code"  value="<?= h($agent->zip_code); ?>" readonly>
                                    <label class="form-control-label">Zip Code</lable>
                                </div>
                                <div class="form-group form-floating mb-3">
                                    <input class="form-control"  value="<?= h($agent->status); ?>" readonly>
                                    <label class="form-control-label" >Status <span class="text-danger">*</span></lable>
                                </div>

                            
                                <div class="form-group form-floating mb-3">
                                    <input type="email" class="form-control" name="email" id="email"  value="<?= h($agent->email); ?>" readonly>
                                    <label class="form-control-label">Email</lable>
                                </div>
                                <div class="form-group form-floating mb-3">
                                    <input class="form-control" name="mobile" id="mobile"  value="<?= h($agent->mobile); ?>" readonly>
                                    <label class="form-control-label">Mobile</lable>
                                </div>

                                <div class="form-group form-floating mb-3">
                                    <input type="number" class="form-control" name="max_load_threshold" id="max-load-threshold" autocomplete="off" value="<?= h($agent->max_load_threshold); ?>" readonly>
                                    <label class="form-control-label">Maximum Load Treshold</lable>
                                </div>
                                <h2 class="text-center"><?= $this->Html->image('profile/contact-book.png', ['class' => 'img-fluid mb-2', 'width' => '35px']); ?> CONTACTS</h2>
                                <p class="text-center text-danger mb-3">( Will be visible to Player's Console )</p>
                                <div class="divider mb-3 mt-1"></div>
                                <div class="form-group form-floating mb-3">
                                    <input type="email" class="form-control" name="contact_email" id="contact-email"  value="<?= h($agent->contact_email); ?>" readonly>
                                    <label class="form-control-label">Contact Email</lable>
                                </div>

                                <div class="form-group form-floating mb-3">
                                    <input type="text" class="form-control" name="contact_no" id="contact-no"  value="<?= h($agent->contact_no); ?>" readonly>
                                    <label class="form-control-label">Contact #</lable>
                                </div>

                                <div class="form-group form-floating mb-3">
                                    <input type="text" class="form-control" name="contact_fb_url" id="contact-fb-url"  value="<?= h($agent->contact_fb_url); ?>" readonly>
                                    <label class="form-control-label">Contact FB URL</lable>
                                </div>
                        </div>


                    </div>
                </div>

            </div>

            <div class="col-lg-4 mt-2">
                <div class="card">
                    <div class="card-body">
                        <h2 class="text-center mb-3"><?= $this->Html->image('profile/wallet.png', ['class' => 'img-fluid mb-2', 'width' => '35px']); ?> WALLET</h2>
                        <div class="form-group form-floating mb-3 mt-3">
                            <input class="form-control" value="<?= h($agent->commission_credit); ?>" readonly>
                            <label class="form-control-label">Commission</lable>
                        </div> 

                        <h2 class="text-center mt-4">Settings</h2>

                        <?php if($agent->level == 2) { ?>
                        <div class="form-group form-floating mb-3 mt-3">
                            <input class="form-control" name="com_rate" id="com-rate-type"  value="<?= h($agent->commission_rate_type); ?>" readonly>
                            <label class="form-control-label">Rate Type</lable>
                        </div>
                        <?php } ?>
                        <div class="form-group form-floating mb-3">
                            <input class="form-control" name="com_rate" id="com-rate"  value="<?= h($agent->commission_rate); ?>" readonly>
                            <label class="form-control-label">Rate</lable>
                        </div> 
                    </div>
                </div>
            </div>

            <div class="col-lg-4 mt-2">
                <div class="card">
                    <div class="card-body">
                        <h2 class="text-center mb-3"><?= $this->Html->image('profile/players.png', ['class' => 'img-fluid mb-2', 'width' => '35px']); ?> PLAYERS</h2>
                        <input class="d-none" type="hidden" id="agent-id"  value="<?= h($agent->id); ?>" readonly>
                        <div class="row mt-3">
                            <div class="mb-2">
                                <div class="form-group form-floating ">
                                    <input type="date" class="form-control" name="date_from" placeholder="Date From" id="date-from" autocomplete="off">
                                    <label class="form-control-label text-white">Date From</label>
                                    </div>
                            </div>
                            <div class="mb-2">
                                <div class="form-group form-floating ">
                                    <input type="date" class="form-control" name="date_to" placeholder="Date To" id="date-to" autocomplete="off">
                                    <label class="form-control-label text-white">Date To</label>
                                </div>
                            </div>
                            <div class="mb-2">
                                <div class="form-group form-floating ">
                                    <input type="text" class="form-control" name="general_search" placeholder="Search..." id="general-search" autocomplete="off">
                                    <label class="form-control-label text-white">Search</label>
                                </div>
                            </div>
                        </div>
                        <div class="table-responsive" >
                            <div class="kt-datatable" id="ajaxDt"></div>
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

    <?= $this->Html->script('app/agents/view.js'); ?>

<?php $this->end(); ?>



