<?php $this->assign('title', 'Terms Of Use'); ?>

<!-- Header -->
<header class="header position-fixed">
    <div class="row">
        <div class="col">
            <?php if($this->request->getAttribute('identity')) { ?>
                <a href="javascript:void(0)" target="_self" class="btn btn-44 menu-btn">
                    <i class="bi bi-list"></i>
                </a>
            <?php } else { ?>
                <a href="/pages/home" target="_self" class="btn btn-light btn-44 goBack">
                    <i class="bi bi-arrow-left"></i>
                </a>
            <?php } ?>
        </div>
        <div class="col-auto align-self-center text-center">
            <h5>TERMS OF USE</h5>
        </div>
        <div class="col">
        </div>
    </div>
</header>
<!-- Header ends -->

<!-- main page content -->
<div class="main-container container">
    <div class="section mt-5 mb-5">
        <div class="row">
            <div class="col-lg-6 offset-lg-3 col-md-6 offset-md-3">
                <div class="card">
                    <div class="card-body">
                        <?= $policies->value; ?>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

    
