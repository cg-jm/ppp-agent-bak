<?php
/**
 * CakePHP(tm) : Rapid Development Framework (https://cakephp.org)
 * Copyright (c) Cake Software Foundation, Inc. (https://cakefoundation.org)
 *
 * Licensed under The MIT License
 * For full copyright and license information, please see the LICENSE.txt
 * Redistributions of files must retain the above copyright notice.
 *
 * @copyright     Copyright (c) Cake Software Foundation, Inc. (https://cakefoundation.org)
 * @link          https://cakephp.org CakePHP(tm) Project
 * @since         0.10.0
 * @license       https://opensource.org/licenses/mit-license.php MIT License
 * @var \App\View\AppView $this
 */


use Cake\Core\Configure;

$siteName = Configure::read('API.SITE_NAME');
if( empty($siteName) )
{
    $siteName = Configure::read('APP.SITE_NAME');
}

$pusherDomain = Configure::read('APP.PUSHER_DOMAIN');
$pusherKey = Configure::read('APP.PUSHER_KEY');
$pusherCluster = Configure::read('APP.PUSHER_CLUSTER');

$cakeDescription = $siteName ? $siteName : 'COCKPIT GAMING' ;

?>
<!DOCTYPE html>
<html class="">
<head>
    <?= $this->Html->charset() ?>
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <meta name="description" content="ONEBET is operated and managed by VIVENDI INTERMEDIA, S.A. is incorporated under the laws of Costa Rica. The Company is licensed and regulated by the Government of Costa Rica for the purposes of operating and offering internet gambling services including, but not limited to, casino, poker, sports betting and other gaming services.">
    <title>
        <?= $cakeDescription ?>:
        <?= $this->fetch('title') ?>
    </title>
    <?php
        echo $this->Html->meta('android-icon-36x36.png', '/img/favicon/android-icon-36x36.png', ['type' => 'icon']);
        echo $this->Html->meta('apple-icon-57x57.png', '/img/favicon/apple-icon-57x57.png', ['type' => 'icon', 'sizes' => '57x57']);
        echo $this->Html->meta('apple-icon-72x72.png', '/img/favicon/android-icon-72x72.png', ['type' => 'icon', 'sizes' => '72x72']);
        echo $this->Html->meta('apple-icon-76x76.png', '/img/favicon/apple-icon-76x76.png', ['type' => 'icon', 'sizes' => '76x76']);
        echo $this->Html->meta('apple-icon-114x114.png', '/img/favicon/apple-icon-114x114.png', ['type' => 'icon', 'sizes' => '114x114']);
        echo $this->Html->meta('apple-icon-120x120.png', '/img/favicon/apple-icon-120x120.png', ['type' => 'icon', 'sizes' => '120x120']);
        echo $this->Html->meta('apple-icon-144x144.png', '/img/favicon/apple-icon-144x144.png', ['type' => 'icon', 'sizes' => '144x144']);
        echo $this->Html->meta('apple-icon-152x152.png', '/img/favicon/apple-icon-152x152.png', ['type' => 'icon', 'sizes' => '152x152']); 
    ?>
    <meta name="theme-color" content="#3e3e3e">
   
    
    <link href="https://fonts.googleapis.com/css?family=Raleway:400,700" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/normalize.css@8.0.1/normalize.css">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/flag-icon-css/3.5.0/css/flag-icon.min.css" rel="stylesheet" type="text/css" />
    <link href="/cdn.jsdelivr.net/npm/bootstrap-icons@1.5.0/font/bootstrap-icons.css" rel="stylesheet" />
    <link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
    <link href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-select/1.6.2/css/bootstrap-select.min.css" rel="stylesheet" type="text/css" />
    <script type="module" src="https://unpkg.com/ionicons@5.2.3/dist/ionicons/ionicons.esm.js"></script>
    <script nomodule="" src="https://unpkg.com/ionicons@5.2.3/dist/ionicons/ionicons.js"></script>

    <!-- Google fonts-->

    <link rel="preconnect" href="https://fonts.googleapis.com/">
    <link href="https://fonts.googleapis.com/css2?family=Nunito:wght@400;600;700&amp;display=swap" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Open+Sans:wght@300;400;600;700&amp;display=swap" rel="stylesheet">
    

    <?php // $this->Html->script('../font/ionicons%405.0.0/dist/ionicons.js') ?>

    <script src="https://js.pusher.com/5.1/pusher.min.js"></script>
    <?= $this->Html->css('../font/fontawesome/css/all.min.css') ?>
    <?= $this->Html->css('../assets/vendor/swiperjs-6.6.2/swiper-bundle.min.css') ?>
    <?= $this->Html->css('../assets/css/style.css') ?>
    <?= $this->Html->css('../js/plugins/toastr/toastr.css') ?>
    <?= $this->Html->css('../assets/css/custom.css?v=1') ?>


    <?= $this->fetch('meta') ?>
    <?= $this->fetch('css') ?>
    <?= $this->fetch('script') ?>

 
    <script>

        // Enable pusher logging - don't include this in production
        //Pusher.logToConsole = true;
        var pusherDomain = "<?= $pusherDomain; ?>";
        var pusherKey = "<?= $pusherKey; ?>";
        var pusherCluster = "<?= $pusherCluster; ?>";
        var pusher = new Pusher(pusherKey, {
                        cluster: pusherCluster,
                        forceTLS: true
                    });

    </script>
</head>
<body class="body-scroll theme-cs" >
    <!-- loader section -->
    <div class="container-fluid loader-wrap">
        <div class="row h-100">
            <div class="col-10 col-md-6 col-lg-5 col-xl-3 mx-auto text-center align-self-center">
                <div class="loader-cube-wrap loader-cube-animate mx-auto">
                    <img src="/img/walking-cock.gif" alt="Logo">
                </div>
                <p class="mt-4">It's time for some fun<br><strong>Please wait...</strong></p>
            </div>
        </div>
    </div>
    <!-- loader section ends -->
    

    <?= $this->Form->create(null, ['class' => 'd-none']); ?>
    <input type="hidden" id="player-id" value="<?= $this->request->getAttribute('identity')->get('id'); ?>">
    <input type="hidden" id="hidden-name" value="<?= $this->request->getAttribute('identity')->get('first_name').' '.$this->request->getAttribute('identity')->get('last_name'); ?>">
    <input type="hidden" id="hidden-email" value="<?= $this->request->getAttribute('identity')->get('email'); ?>">
    <?= $this->Form->end(); ?>
    
    <?= $this->element('sidebar'); ?>

    <!-- Begin page -->
    <main class="h-100">
    
    <?= $this->fetch('content') ?>


    </main>
    <!-- Page ends-->
      

    <?= $this->Html->script('../assets/js/jquery-3.3.1.min.js') ?>
    <?= $this->Html->script('../assets/js/popper.min.js') ?>
    <?= $this->Html->script('../assets/vendor/bootstrap-5/js/bootstrap.bundle.min.js') ?>

    <?= $this->Html->script('../assets/js/jquery.cookie.js') ?>
    
    <?= $this->Html->script('../assets/js/main.js') ?>
    <?= $this->Html->script('../assets/js/color-scheme.js') ?>

    <?= $this->Html->script('../assets/vendor/progressbar-js/progressbar.min.js') ?>
    <?= $this->Html->script('../assets/vendor/swiperjs-6.6.2/swiper-bundle.min.js') ?>
    <?= $this->Html->script('../assets/js/app.js') ?>

    <?= $this->Html->script('lib/jquery.validate.min.js'); ?>
    <?= $this->Html->script('plugins/metro/general/moment/min/moment.min.js'); ?>
    <?= $this->Html->script('plugins/metro/general/moment/min/moment-timezone-with-data.js'); ?>
    
    
    <script src="https://translate.google.com/translate_a/element.js?cb=googleTranslateElementInit" type="text/javascript"></script>
    <script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-select/1.6.2/js/bootstrap-select.min.js" type="text/javascript"></script>
    <?= $this->Html->script('plugins/toastr/toastr.min.js') ?>
    <?= $this->Html->script('app.js') ?>
    <?= $this->Html->script('lib/simple.money.format.js') ?>

   
    <?= $this->fetch('scriptBottom'); ?>
   



</body>
</html>
