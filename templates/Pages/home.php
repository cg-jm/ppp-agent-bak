<?php $this->assign('title', 'Home'); ?>
<?php use Cake\I18n\FrozenTime; ?>
<!-- Header -->
<header class="header position-fixed">
    <div class="row">
        <div class="col">
            <a href="javascript:void(0)" target="_self" class="btn btn-44 menu-btn">
                <i class="bi bi-list"></i>
            </a>
        </div>
        <div class="col-auto align-self-center text-center">
            <h5>HOME</h5>
        </div>
        <div class="col">
            <!-- <a href="notifications.html" target="_self" class="btn btn-light btn-44">
                <i class="bi bi-bell"></i>
                <span class="count-indicator"></span>
            </a> -->
        </div>
    </div>
</header>
<!-- Header ends -->


<!-- main page content -->
<div class="main-container container">

    <!-- welcome user -->
    <div class="row mb-4 mt-4">
        <!-- <div class="col-auto">
            <div class="avatar avatar-50 shadow rounded-10">
                <img src="assets/img/user1.jpg" alt="">
            </div>
        </div> -->
        <div class="col align-self-center ps-0 text-center">
            <h4 class="text-color-theme"><span class="fw-normal">Hi</span>, <?= $this->request->getAttribute('identity')->get('username'); ?></h4>
            <p class="text-muted" id="greet"></p>
        </div>
    </div>
    <div class="row mt-1">
        <div class="col-lg-6 offset-lg-3">
            <?= $this->Flash->render() ?>
        </div>
    </div>


    <!-- Transactions -->
    <div class="row ">
        <div class="col-lg-6 offset-lg-3 col-md-6 mb-1">
            <h4 class="title">Event Schedules</h4>
        </div>
    </div>
    <div class="row mb-3 ">
        <?php foreach($events as $key => $event) { ?>
        <div class="col-lg-6 offset-lg-3">
            <div class="card shadow-sm mb-4">
                <div class="card-body">
                    <div class="row">
                        <?php 
                        //echo $event->name;
                            $txtColor = 'alert-warning text-warning'; 
                            $statusIcon = 'bi bi-calendar3'; 
                            $disabled = 'disabled'; 
                            $eventLink = 'javascript:void(0);';
                            $image = 'EVENT-NEXT.gif';
                            $btnColor = 'badge-default'; 
                            if( $event->status == 'LIVE')
                            {
                                $disabled = '';
                                $btnColor = 'badge-danger'; 
                                $txtColor = 'alert-success text-success'; 
                                $statusIcon = 'bi bi-calendar3'; 
                                $eventLink = '/pages/game-console/'.$event->id; 
                                $btnLabel = 'PLAY NOW';
                                $image = 'EVENT-ENTER.gif';
                            }
                        ?>
                        <div class="col-auto">
                            <div class="avatar avatar-40 <?= $txtColor  ?>  rounded-circle">
                                <i class="<?= $statusIcon  ?> size-20"></i>
                            </div>
                        </div>
                        <div class="col align-self-center ps-0">
                            <p class="mb-0"><?= $event->name; ?></p>
                            <p class="text-muted size-14"><?= date('M d, Y', strtotime($event->date)); ?> <?= date('h:i A', strtotime($event->time)); ?> GMT-6</p>
                            <div class="d-grid">
                                <?php if( $event->status == 'LIVE') { ?>
                                    <span class="<?= $disabled; ?>">Live <?= $event->no_fights; ?></span>
                                <?php } else { ?>
                                    <span class="<?= $disabled; ?>">Soon <?= $event->no_fights; ?></span>
                                <?php } ?>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <?php } ?>
    </div>


<?php $this->start('scriptBottom'); ?>
    <script>
        var dd = new Date();
        var hh = dd.getHours();
        if(hh >= 0 && hh < 11){
            $('#greet').text("Good morning!");
        } 
        if(hh >= 12 && hh < 17){
            $('#greet').text("Good afternoon!");
        }   
        if(hh >= 18 && hh < 23){
            $('#greet').text("Good evening!");
        }                   
    </script>
<?php $this->end(); ?>








