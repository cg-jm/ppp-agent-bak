<!-- Header -->
<header class="header position-fixed">
    <div class="row">
        <div class="col">
            <a href="/login" target="_self" class="btn btn-light btn-44 menu-btn">
                <i class="bi bi-list"></i>
            </a>
        </div>
        <div class="col-auto align-self-center text-center">
            <h5>RESET PASSWORD</h5>
        </div>
        <div class="col">
        </div>
    </div>
</header>
<!-- Header ends -->

<!-- main page content -->
<div class="main-container container">

    <div class="login-form">
        <div class="section mt-3 mb-5">
            <?= $this->Form->create(null, ['id' => 'forgotPasswordForm']); ?>
                <?= $this->Flash->render(); ?>
                <div class="form-group boxed">
                    <div class="input-wrapper">
                        <input type="text" class="form-control" name="username" id="username" placeholder="Your username">
                        <i class="clear-input">
                            <ion-icon name="close-circle"></ion-icon>
                        </i>
                    </div>
                </div>
                <div class="form-group boxed">
                    <div class="input-wrapper">
                        <input type="email" class="form-control" name="email" id="email" placeholder="Email" >
                        <i class="clear-input">
                            <ion-icon name="close-circle"></ion-icon>
                        </i>
                    </div>
                </div>

                <div class="form-group mt-3">
                    <button type="submit" class="btn btn-danger btn-block btn-lg shadowed" id="forgotBtn">Reset</button>
                </div>

            </form>
        </div>
    </div>



</div>
<!-- * App Capsule -->

<?php $this->start('scriptBottom'); ?>
    <?= $this->Html->script('app/agents/forgot-password.js'); ?>
<?php $this->end(); ?>