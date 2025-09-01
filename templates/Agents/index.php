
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
            <div class="col-lg-10 offset-lg-1 col-md-6 offset-md-3">
                <div class="card">
                    <div class="card-body mt-3">
                        <?= $this->Flash->render(); ?>
                        <?php if($agent->commission_rate == null){ ?>
                            <div class="alert alert-warning text-white text-center mt-3">Your commission rate is not yet set, please contact your agent.</div>
                        <?php } ?>
                        <div class="row">
                            <div class="col-lg-8 mb-3">
                                <button class="btn btn-danger float-right mt-3" id="genReport"><i class="fa fa-paper-plane"></i> &nbsp; GENERATE REPORT &nbsp;<span class="spinner-border spinner-border-sm mr-05 d-none" id="btnSpinner" role="status" aria-hidden="true"></span></button>
                                <?php if($this->request->getAttribute('identity')->get('role') != 'CSR' && $agent->commission_rate != null) { ?>
                                    <button class="btn btn-danger float-right mt-3" id="newAgentBtn"><i class="fa fa-plus"></i> &nbsp; ADD AGENT </button>
                                <?php } ?>

                               
                            </div> 
                        </div>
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
                  
                            <div class="col-md-6 mb-2">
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

<div class="modal fade" id="newAgentModal" tabindex="-1" role="dialog" aria-labelledby="createAgentabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-scrollable" role="document">
            <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="createAgentabel">Create Agent</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form id="newAgentForm">
                <div class="modal-body">
                    <div class="form-group form-floating mb-3">
                        <input type="number" class="form-control" name="agent_no" id="m-no-agents" step="1" min="1" max="<?= $batchMaxAgent; ?>" placeholder="No. of Agent">
                        <label class="form-control-label">No. of Agent</label>
                    </div>
                
                    <div class="form-group form-floating mb-3">
                        <input type="text" class="form-control" name="weekly_max_load" id="weekly-max-load" placeholder="Weekly Max Load">
                        <label class="form-control-label text-white">Weekly Max Load</label>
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
                    <div class="alert alert-danger mb-3 <?= $comTypeOption; ?>" role="alert">
                        Please review <b>COMMISSION RATE</b> for it will be final and can not be modified once saved.
                    </div>

                    <div class="form-group <?= $comTypeOption; ?> form-floating mb-3">
                        <input type="number" class="form-control" name="com_rate" id="com-rate" value="<?= $downlineRate; ?>" <?= $disabled; ?> step="0.1" min="0.1" max="<?= $agent->commission_rate; ?>" >
                        <label class="form-control-label text-white" for="com-rate">Commission Rate <span class="text-danger">* ( From 0.1% to <?= $agent->commission_rate; ?>%)</span></label>
                    </div>
                    <div class="form-group form-floating mb-3">
                        <select class="form-control" id="m-new-status">
                            <option value="ACTIVE">ACTIVE</option>
                            <option value="INACTIVE">INACTIVE</option>
                        </select>
                        <label class="form-control-label text-white">Status</label>
                    </div>
                    <div id="total-load" class="text-center text-danger"></div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                    <button type="submit" class="btn btn-primary" id="createAgentBtn">Submit</button>
                </div>
            </form>
            </div>
        </div>
    </div>


    <div class="modal fade" id="agentListModal" tabindex="-1" role="dialog" aria-labelledby="agentListLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-scrollable" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="agentListLabel">Newly Created Agents</h5>
                    <button type="button" class="close" data-bs-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body">
                    <textarea id="listContainer" rows="5" class="form-control" readonly></textarea>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                    <button type="submit" class="btn btn-primary" id="copyBtn"><ion-icon name="copy-outline"></ion-icon>Copy</button>
                </div>
            </div>
        </div>
    </div>



<?php $this->start('css'); ?>
    <?= $this->Html->css('ktdatatable.css'); ?>
<?php $this->end(); ?>

<?php $this->start('scriptBottom'); ?>
   
    <?= $this->Html->script([
        'plugins/metro/general/perfect-scrollbar/dist/perfect-scrollbar.js',
        'plugins/metro/general/block-ui/jquery.blockUI.js',
        'plugins/metro/scripts.bundle.js'
        ]);?>

    <?= $this->Html->script('app/agents/index.js'); ?>

<?php $this->end(); ?>



