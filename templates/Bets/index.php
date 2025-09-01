<?php $this->assign('title', 'Bet History'); ?>

<?php $this->start('css'); ?>
    <?= $this->Html->css('ktdatatable.css'); ?>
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
            <h5>BET HISTORY</h5>
        </div>
        <div class="col">
        </div>
    </div>
</header>
<!-- Header ends -->

<!-- main page content -->
<div class="main-container container">
    <div class="row mt-3 mb-3">
        <div class="col">
            <div class="card ">
                <div class="card-header bg-mybet"> <h6><i class="bi bi-dice-6"></i> &nbsp; BET HISTORY </h6> </div>
                <div class="card-body">
                    <div class="row mb-3">
                        <div class="col-md-6 col-lg-4 mt-1">
                            <div class="form-group form-floating mb-3">
                                <select class="form-control" id="events">
                                    <option value="">Select event...</option>
                                    <?php foreach($events as $event) { ?>
                                    <option value="<?= $event->id; ?>"><?= $event->name; ?> - <?= date('m/d/Y', strtotime($event->created)); ?></option>
                                    <?php } ?>
                                </select>
                                <label class="form-control-label text-white">Status</label>
                            </div>
                        </div>
                        
                    
                        <div class="col-md-6 col-lg-8 m-t-37">
                            <div class="form-group form-floating mb-3">
                                <input type="text" class="form-control" name="general_search" placeholder="Search..." id="bet-general-search" autocomplete="off">
                                <label class="form-control-label text-white">Search </label> 
                            </div>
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

<?php $this->start('scriptBottom'); ?>
    <?= $this->Html->script([
        'plugins/metro/general/perfect-scrollbar/dist/perfect-scrollbar.js',
        'plugins/metro/general/block-ui/jquery.blockUI.js',
        'plugins/metro/scripts.bundle.js'
        ]);?>
    <?= $this->Html->script('app/bets/index.js') ?>
<?php $this->end(); ?>