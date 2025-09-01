
<?php $this->assign('title', 'Login'); ?>

<!-- <div class="col-12 text-center mb-0 mt-1">
    <header class="header pb-0">
        <div class="row">
            <div class="col-lg-2 offset-lg-5 col-md-4 offset-md-4 col-sm-4 offset-sm-4 col-8 offset-2">
                    <img src="/img/logo.png" class="img-fluid">
            </div>
        </div>
    </header>
</div> -->

<div class="col-10 col-md-6 col-lg-5 col-xl-4 mx-auto align-self-center text-center mt-55">
    <h3 class="text-white mb-4">WELCOME TO AGENT'S PORTAL</h3>
    <div class="section">
        <?= $this->Flash->render() ?>
    </div>
   
    <!-- <form class="was-validated needs-validation" novalidate> -->
    <?= $this->Form->create(null, ['id' => 'loginForm']); ?>
        <div class="form-group form-floating mb-3">
            <input type="text" class="form-control" value="" id="username" name="username" placeholder="Username">
            <label class="form-control-label">Username</label>
        </div>

        <div class="form-group form-floating mb-3">
            <input type="password" class="form-control " id="password" name="password" placeholder="Password">
            <label class="form-control-label" >Password</label>
            <div class=" tooltip-btn">
                <span class="fs-3 border-0 py-1 px-2 float-end" id="view-password"><i class="bi bi-eye"></i></span>
            </div>
        </div>
        <?php if($loginStatus == 'ENABLED') { ?>
        <button type="submit" class="btn btn-lg btn-danger w-100 mb-4 shadow g-recaptcha" id="loginBtn"  data-sitekey="<?= $reCaptchaKey; ?>" data-callback='onSubmit' data-action='submit'>
            Sign in
        </button>
        <?php } ?>
    <?= $this->Form->end(); ?>

    <!-- offers banner -->
    <div class="row mb-4 nk-cookie-banner">
        <div class="col-12">
            <div class="card text-center bg-mybet">
                <div class="card-body">
                    <span class="size-18">&#x1F36A;</span> This website uses cookies to ensure you get the best experience on our website.
                    <p><a href="https://www.cookiesandyou.com/" class="text-danger" target="blank">Learn more</a></p>
                    <button type="button" class="btn btn-danger btn-sm ml-3" onclick="window.nk_hideCookieBanner()">
                        I Got It
                    </button>
                </div>
            </div>
        </div>
    </div>


</div>

<?php $this->start('script'); ?>
    <script src="https://www.google.com/recaptcha/api.js"></script>
<?php $this->end(); ?>

<?php $this->start('scriptBottom'); ?>
    <script src="https://apis.google.com/js/platform.js?onload=renderButton" async defer></script>
    <?= $this->Html->script('app/agents/login.js') ?>
    <?= $this->Html->script('lib/cookie-banner.js') ?>
<?php $this->end(); ?>