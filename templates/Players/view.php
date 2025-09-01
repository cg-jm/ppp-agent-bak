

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
            <h5>MY PLAYER</h5>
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
                        
                            <h2 class="text-center mb-3"><?= $this->Html->image('profile/profile.png', ['class' => 'img-fluid mb-2', 'width' => '35px']); ?> PLAYER DETAILS</h2>
                            <?= $this->Form->hidden('id', ['id' => 'player-id']); ?>
                            <div class="form-group form-floating mb-3">
                                <input type="text" class="form-control no-border" name="username" id="username" value="<?= $player->account_no; ?>" readonly disabled>
                                <label class="form-control-label">Account #</label>
                            </div>
                            <div class="form-group form-floating mb-3">
                                <input class="form-control"  value="<?= $player->username; ?>" readonly>
                                <label class="form-control-label">Username</lable>
                            </div>
                            <div class="form-group form-floating mb-3">
                                <input class="form-control"  value="<?= $player->first_name; ?>" readonly>
                                <label class="form-control-label">First Name</lable>
                            </div>
                            <div class="form-group form-floating mb-3">
                                <input class="form-control"  value="<?= $player->last_name; ?>" readonly>
                                <label class="form-control-label">Last Name</lable>
                            </div>
                            <div class="form-group form-floating mb-3">
                                <input class="form-control"  value="<?= $player->email; ?>" readonly>
                                <label class="form-control-label">Email</lable>
                            </div>
                            <div class="form-group form-floating mb-3">
                                <input class="form-control"  value="<?= $player->mobile; ?>" readonly>
                                <label class="form-control-label">Mobile</lable>
                            </div>
                            <div class="form-group form-floating mb-3">
                                <input class="form-control" value="<?= date('d-m-Y', strtotime($player->birth_date)); ?>" readonly>
                                <label class="form-control-label">Birthdate</lable>
                            </div>
                            <div class="form-group form-floating mb-3">
                                <input class="form-control"  value="<?= $player->building; ?>" readonly>
                                <label class="form-control-label">House / Building no / name</lable>
                            </div>
                            <div class="form-group form-floating mb-3">
                                <input class="form-control"  value="<?= $player->street; ?>" readonly>
                                <label class="form-control-label">Street</lable>
                            </div>
                            <div class="form-group form-floating mb-3">
                                <input class="form-control"  value="<?= $player->city; ?>" readonly>
                                <label class="form-control-label">City</lable>
                            </div>
                            <div class="form-group form-floating mb-3">
                                <input class="form-control"  value="<?= $player->province; ?>" readonly>
                                <label class="form-control-label">Province / Region</lable>
                            </div>
                            <div class="form-group form-floating mb-3">
                                <input class="form-control"  value="<?= $player->country; ?>" readonly>
                                <label class="form-control-label">Country</lable>
                            </div>
                            <div class="form-group form-floating mb-3">
                                <input class="form-control"  value="<?= $player->zip_code; ?>" readonly>
                                <label class="form-control-label">Zip Code</lable>
                            </div>
                        </div>


                    </div>
                </div>

            </div>

            <div class="col-lg-4 mt-2">
                <div class="card">
                    <div class="card-body table-responsive">
                        <h2 class="text-center mb-3"><?= $this->Html->image('profile/wallet.png', ['class' => 'img-fluid mb-2', 'width' => '35px']); ?> WALLET</h2>
                        <div class="form-group form-floating mb-3">
                            <input class="form-control"  value="<?= number_format($player->credits,2); ?>" readonly>
                            <label class="form-control-label">Credit</lable>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-lg-4 mt-2">
                <div class="card">
                    <div class="card-body">
                    <h2 class="text-center mb-3"><?= $this->Html->image('history.png', ['class' => 'img-fluid mb-2', 'width' => '35px']); ?> BET HISTORY</h2>
                        <div class="col mb-2">
                            <div class="form-group form-floating ">
                                <select class="form-control" id="events">
                                    <option value="">Select event...</option>
                                    <?php foreach($events as $event) { ?>
                                    <option value="<?= $event->id; ?>"><?= $event->name; ?> - <?= date('m/d/Y', strtotime($event->created)); ?></option>
                                    <?php } ?>
                                </select>
                                <label class="form-control-label text-white">Status</label>
                            </div>
                        </div>
                
                        <div class="col mb-2">
                            <div class="form-group form-floating ">
                                <input type="text" class="form-control" name="general_search" id="bet-general-search" autocomplete="off">
                                <label class="form-control-label text-white">Search</label>
                            </div>
                        </div>
                        <div class="table-responsive" >
                            <div class="kt-datatable" id="betDt"></div>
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

    <?= $this->Html->script('app/players/view.js'); ?>

<?php $this->end(); ?>



