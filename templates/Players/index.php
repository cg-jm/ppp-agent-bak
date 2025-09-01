

<?php $this->assign('title', 'Loading'); ?>


<!-- Header -->
<header class="header position-fixed">
    <div class="row">
        <div class="col">
            <a href="javascript:void(0)" target="_self" class="btn btn-44 menu-btn">
                <i class="bi bi-list"></i>
            </a>
        </div>
        <div class="col-auto align-self-center text-center">
            <h5>MY PLAYERS</h5>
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
            <div class="col-lg-10 offset-lg-1 col-md-6 offset-md-3">
                <div class="card">
                    <div class="card-body mt-3">
                        <div class="row ">
                            <div class="col-md-6 mb-2">
                                <div class="form-group form-floating ">
                                    <input type="date" class="form-control" name="date_from" placeholder="Date From" id="date-from" autocomplete="off">
                                    <label class="form-control-label text-white">Date From</label>
                                    </div>
                            </div>
                            <div class="col-md-6 mb-2">
                                <div class="form-group form-floating ">
                                    <input type="date" class="form-control" name="date_to" placeholder="Date To" id="date-to" autocomplete="off">
                                    <label class="form-control-label text-white">Date To</label>
                                </div>
                            </div>
                        </div>
                        
                        <div class="row">
                            <div class="col-md-6 mb-2">
                                <div class="form-group form-floating ">
                                    <select class="form-control" id="status">
                                        <option value="">Select status...</option>
                                        <option value="ACTIVE">ACTIVE</option>
                                        <option value="INACTIVE">INACTIVE</option>
                                    </select>
                                    <label class="form-control-label text-white">Status</label>
                                </div>
                            </div>
                  
                            <div class="col-md-6">
                                <div class="form-group form-floating ">
                                    <input type="text" class="form-control" name="general_search" placeholder="Search..." id="general-search" autocomplete="off">
                                    <label class="form-control-label text-white">Search</label>
                                </div>
                            </div>
                        </div>
                        <div class="row mt-2">
                            <div class="col-lg-12">
                                <button class="btn btn-danger mt-3" id="batchUpdatePlayerBtn" disabled><i class="fa fa-user-edit"></i> &nbsp; UPDATE SELECTED PLAYER</button>
                            </div> 
                        </div> 
                        <div class="row mt-3">
                            <div class="col-lg-12">
                                <p id="selectedText" class="align-middle text-center"></p>
                            </div>
                        </div>
                        <div class="table-responsive mt-3" >
                            <div class="kt-datatable" id="ajaxDt"></div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

   

    <div class="modal fade" id="updateModal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="exampleModalLabel">Player Details</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <form id="updatePlayerForm">
                    <div class="modal-body">
                    
                        <div class="form-group form-floating mb-3">
                            <input type="text" class="form-control" id="m-username" readonly>
                            <label class="form-control-label text-white">Username</label>
                        </div>
                        <div class="form-group form-floating mb-3">
                            <input  type="number" class="form-control" name="daily_bet_limit" id="m-daily-bet-limit">
                            <label class="form-control-label text-white">Fight Waiger Limit</label>
                        </div>
                        <!-- <div class="form-group form-floating mb-3">
                            <input  type="number" class="form-control" name="weekly_bet_limit" id="m-weekly-bet-limit">
                            <label class="form-control-label text-white">Weekly Bet Limit</label>
                        </div> -->
                        <div class="form-group form-floating mb-3">
                            <input  type="number" class="form-control" name="daily_win_limit" id="m-daily-win-limit">
                            <label class="form-control-label text-white">Daily Win Limit</label>
                        </div>
                        <div class="form-group form-floating mb-3">
                            <input  type="number" class="form-control" name="weekly_win_limit" id="m-weekly-win-limit">
                            <label class="form-control-label text-white">Weekly Win Limit</label>
                        </div>
                        <div class="form-group form-floating mb-3">
                            <input  type="number" class="form-control" name="daily_loss_limit" id="m-daily-loss-limit">
                            <label class="form-control-label text-white">Daily Loss Limit</label>
                        </div>
                        <div class="form-group form-floating mb-3">
                            <input  type="number" class="form-control" name="weekly_loss_limit" id="m-weekly-loss-limit">
                            <label class="form-control-label text-white">Weekly Loss Limit</label>
                        </div>
                        <div class="form-group form-floating mb-3">
                            <select class="form-control" id="m-status">
                                <option value="ACTIVE">ACTIVE</option>
                                <option value="INACTIVE">INACTIVE</option>
                            </select>
                            <label class="form-control-label text-white">Status</label>
                        </div>
                        <div id="total-load" class="text-center text-danger"></div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                        <button type="submit" class="btn btn-primary" id="updatePlayerBtn">Submit</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <div class="modal fade" id="batchUpdateModal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="exampleModalLabel">Update Details</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <form id="batchUpdatePlayerForm">
                    <div class="modal-body">
                        <div class="form-group form-floating mb-3">
                            <input type="text" class="form-control" id="update-selected-players" readonly>
                            <label class="form-control-label text-white">No. of Selected Players</label>
                        </div>
                        <input class="form-check-input" type="checkbox" id="select-daily-limit" checked="">
                        <div class="form-group form-floating mb-3">
                            <input  type="number" class="form-control" name="daily_bet_limit" id="b-daily-bet-limit" value="0">
                            <label class="form-control-label text-white">Fight Wiager Limit</label>
                        </div>
                        <!-- <input class="form-check-input" type="checkbox" id="select-weekly-limit" checked="">
                        <div class="form-group form-floating mb-3">
                            <input  type="number" class="form-control" name="weekly_bet_limit" id="b-weekly-bet-limit" value="0">
                            <label class="form-control-label text-white">Weekly Bet Limit</label>
                        </div> -->
                        <input class="form-check-input" type="checkbox" id="select-d-win-limit" checked="">
                        <div class="form-group form-floating mb-3">
                            <input  type="number" class="form-control" name="daily_win_limit" id="b-daily-win-limit"  value="0">
                            <label class="form-control-label text-white">Daily Win Limit</label>
                        </div>
                        <input class="form-check-input" type="checkbox" id="select-w-win-limit" checked="">
                        <div class="form-group form-floating mb-3">
                            <input  type="number" class="form-control" name="weekly_win_limit" id="b-weekly-win-limit" value="0">
                            <label class="form-control-label text-white">Weekly Win Limit</label>
                        </div>
                        <input class="form-check-input" type="checkbox" id="select-d-loss-limit" checked="">
                        <div class="form-group form-floating mb-3">
                            <input  type="number" class="form-control" name="daily_loss_limit" id="b-daily-loss-limit" value="0">
                            <label class="form-control-label text-white">Daily Loss Limit</label>
                        </div>
                        <input class="form-check-input" type="checkbox" id="select-w-loss-limit" checked="">
                        <div class="form-group form-floating mb-3">
                            <input  type="number" class="form-control" name="weekly_loss_limit" id="b-weekly-loss-limit" value="0">
                            <label class="form-control-label text-white">Weekly Loss Limit</label>
                        </div>
                        <input class="form-check-input" type="checkbox" id="select-status" checked="">
                        <div class="form-group form-floating mb-3">
                            <select class="form-control" id="b-status">
                                <option value="ACTIVE">ACTIVE</option>
                                <option value="INACTIVE">INACTIVE</option>
                            </select>
                            <label class="form-control-label text-white">Status</label>
                        </div>
                        <div id="total-load" class="text-center text-danger"></div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                        <button type="submit" class="btn btn-primary" id="updateBatchPlayerBtn">Submit</button>
                    </div>
                </form>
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
        'plugins/metro/general/js-cookie/src/js.cookie.js',
        'plugins/metro/general/perfect-scrollbar/dist/perfect-scrollbar.js',
        'plugins/metro/general/sticky-js/dist/sticky.min.js',
        'plugins/metro/general/block-ui/jquery.blockUI.js',
        'plugins/metro/scripts.bundle.js'
        ]);?>

    <?= $this->Html->script('app/players/index.js'); ?>

<?php $this->end(); ?>



