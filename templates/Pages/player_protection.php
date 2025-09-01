<?php $this->assign('title', 'Player Protection'); ?>

<!-- Header -->
<header class="header position-fixed">
    <div class="row">
        <div class="col">
            <a href="/pages/home" target="_self" class="btn btn-light btn-44 goBack">
                <i class="bi bi-arrow-left"></i>
            </a>
        </div>
        <div class="col-auto align-self-center text-center">
            <h5>PLAYER PROTECTION</h5>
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

    
