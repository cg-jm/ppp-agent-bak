<?php $this->assign('title', 'Registration'); ?>
<!-- App Header -->
<div class="appHeader">
    <div class="left">
        <a href="/players/login" class="headerButton goBack">
            <ion-icon name="chevron-back-outline"></ion-icon>
        </a>
    </div>
    <div class="pageTitle">Register</div>
    <div class="right">
    </div>
</div>
<!-- * App Header -->

    <!-- App Capsule -->
    <div id="appCapsule">

       
          
            <div class="section mt-5 mb-5">
                <div class="row">
                    <div class="col-lg-6 offset-lg-3 col-md-6 offset-md-3">
                        <div class="card">
                            <div class="card-body">
                                <h4 class="text-center">Fill the form to join us</h4>
                                <div class="alert alert-primary mb-1" role="alert">
                                    To protect your account, please provide your real name. It is important when doing cash-in and cash-out request.
                                </div>
                                <?= $this->Flash->render() ?>
                                <?php if($isBlacklisted) { ?>
                                    <div class="alert alert-danger text-center  mt-2 mb-2" role="alert">
                                        <i class="fas fa-exclamation-triangle"></i> Not allowed in the <?= $country; ?>.
                                    </div>
                                <?php } ?>
                                <?= $this->Form->create(null, ['id' => 'registerForm']); ?>
                                <div class="form-group">
                                    <div class="input-wrapper">
                                        <input type="text" class="form-control" name="referral_id" id="referral-id" placeholder="Agent ID" value="<?= $refId; ?>" autocomplete="off" readonly>
                                        <i class="clear-input">
                                            <ion-icon name="close-circle"></ion-icon>
                                        </i>
                                    </div>
                                </div>
                                <div class="form-group">
                                    <div class="input-wrapper">
                                        <input type="text" class="form-control" name="username" id="username" placeholder="Username" autocomplete="off">
                                        <i class="clear-input">
                                            <ion-icon name="close-circle"></ion-icon>
                                        </i>
                                    </div>
                                </div>

                                <div class="form-group">
                                    <div class="input-wrapper">
                                        <input type="text" class="form-control" name="first_name" id="first-name" placeholder="First Name" autocomplete="off">
                                        <i class="clear-input">
                                            <ion-icon name="close-circle"></ion-icon>
                                        </i>
                                    </div>
                                </div>

                                <div class="form-group">
                                    <div class="input-wrapper">
                                        <input type="text" class="form-control" name="last_name" id="last-name" placeholder="Last Name" autocomplete="off">
                                        <i class="clear-input">
                                            <ion-icon name="close-circle"></ion-icon>
                                        </i>
                                    </div>
                                </div>

                                <div class="form-group">
                                    <div class="input-wrapper">
                                        <input type="email" class="form-control" name="email" id="email" placeholder="Email">
                                        <i class="clear-input">
                                            <ion-icon name="close-circle"></ion-icon>
                                        </i>
                                    </div>
                                </div>

                            
                                <div class="form-group">
                                    <div class="input-wrapper">
                                        <input type="password" class="form-control" name="password" id="password" placeholder="Password" autocomplete="off">
                                        <i class="clear-input">
                                            <ion-icon name="close-circle"></ion-icon>
                                        </i>
                                    </div>
                                </div>

                                <div class="form-group">
                                    <div class="input-wrapper">
                                        <input type="password" class="form-control" name="confirm_password" id="confirm-password"
                                            placeholder="Confirm Password" autocomplete="off">
                                        <i class="clear-input">
                                            <ion-icon name="close-circle"></ion-icon>
                                        </i>
                                    </div>
                                </div>

                               

                                <div class=" mt-1 text-left" id="legal-age-container">
                                    <div class="custom-control custom-checkbox" >
                                        <input type="checkbox" class="custom-control-input" name="legal_age" id="legal_age">
                                        <label class="custom-control-label" for="legal_age">I'm over 21 years old</label>
                                    </div>
                                </div>

                                <div class=" mt-1 text-left" id="agree-container">
                                    <div class="custom-control custom-checkbox" >
                                        <input type="checkbox" class="custom-control-input" name="agree" id="agree">
                                        <label class="custom-control-label" for="agree">I Agree to the <a href="/pages/terms-of-use">Terms Of Use</a></label>
                                    </div>

                                </div>

                            
                                <?php if($isBlacklisted == 0) { ?>
                                <div class="section full mt-2">
                                    <button type="submit" class="btn btn-danger btn-block btn-lg shadowed g-recaptcha" id="registerBtn" data-sitekey="6Lfg3uUaAAAAAA_s0W2FV3bXbTiy0tH-kGEVey2d" data-callback='onSubmit' data-action='submit'>
                                        <span class="spinner-border spinner-border-sm mr-05 d-none" role="status" aria-hidden="true" id="regSpinner"></span>
                                        REGISTER
                                    </button>
                                </div>
                                <?php } ?>

                                <?= $this->Form->end(); ?>

                                <div class="section full mt-4 mb-3 text-center">
                                    Already have an account? <a href="/login">Login here</a>
                                </div>

                            </div>
                        </div>
                    </div>
                </div>
            </div>
     



    </div>

    


    <!-- * App Capsule -->
<?php $this->start('script'); ?>
    <script src="https://www.google.com/recaptcha/api.js"></script>
<?php $this->end(); ?>

<?php $this->start('scriptBottom'); ?>
   

    <?= $this->Html->script('app/players/register.js'); ?>
    


<?php $this->end(); ?>