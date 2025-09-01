<?php $this->assign('title', 'Transaction History'); ?>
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
            <h5>TRANSACTION HISTORY</h5>
        </div>
        <div class="col">
        </div>
    </div>
</header>
<!-- Header ends -->

<!-- main page content -->
<div class="main-container container">
    <div class="section mt-3 mb-3">
        <div class="card">
            <div class="card-header bg-mybet"> <h6 class="my-1"><i class="bi bi-file-earmark-text"></i> &nbsp; TRANSACTIONS </h6> </div>
            <div class="card-body">
                <div class="row">
                    <div class="col-md-6 mb-1">
                        <div class="form-group form-floating mb-3">
                            <input type="date" class="form-control" name="date_from" placeholder="Search..." id="date-from" autocomplete="off">
                            <label class="form-control-label text-white">Date From </label> 
                        </div>
                    </div>
                    <div class="col-md-6 mb-1">
                        <div class="form-group form-floating mb-3">
                            <input type="date" class="form-control" name="date_to" placeholder="Search..." id="date-to" autocomplete="off">
                            <label class="form-control-label text-white">Date To </label> 
                        </div>
                    </div>
                </div>
                <div class="row">
                    <div class="col-md-6 mb-1">
                        <div class="form-group form-floating ">
                            <select class="form-control" id="type">
                                <option value="">Select type...</option>
                                <option value="CREDIT">CREDIT</option>
                                <option value="DEBIT">DEBIT</option>
                            </select>
                            <label class="form-control-label text-white">Status</label>
                        </div>
                    </div>
                    <div class="col-md-6 mb-1">
                        <div class="form-group form-floating mb-3">
                            <input type="text" class="form-control" name="general_search" placeholder="Search..." id="general-search" autocomplete="off">
                            <label class="form-control-label text-white">Search </label> 
                        </div>
                    </div>
                </div>
                <div class="table-responsive" >
                    <div class="kt-datatable" id="transactionDt"></div>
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
    <?= $this->Html->script('app/transactions/index.js') ?>
<?php $this->end(); ?>