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

$siteName = Configure::read('APP.API_SITE_NAME');
if( empty($siteName) )
{
    $siteName = Configure::read('APP.SITE_NAME');
}

$cakeDescription = $siteName ? $siteName : 'COCKPIT GAMING' ;
?>
<!DOCTYPE html>
<html class="h-100 dark-mode">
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
    <!-- manifest meta -->
    <meta name="apple-mobile-web-app-capable" content="yes">

    <link rel="preconnect" href="https://fonts.googleapis.com/">
    <link href="https://fonts.googleapis.com/css2?family=Nunito:wght@400;600;700&amp;display=swap" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Open+Sans:wght@300;400;600;700&amp;display=swap" rel="stylesheet">
    
    <link href="/cdn.jsdelivr.net/npm/bootstrap-icons@1.5.0/font/bootstrap-icons.css" rel="stylesheet" />
    <link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
    <link href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-select/1.6.2/css/bootstrap-select.min.css" rel="stylesheet" type="text/css" />
    <script type="module" src="https://unpkg.com/ionicons@5.2.3/dist/ionicons/ionicons.esm.js"></script>
    <script nomodule="" src="https://unpkg.com/ionicons@5.2.3/dist/ionicons/ionicons.js"></script>

    <?= $this->Html->css('../assets/css/style.css') ?>
    <?= $this->Html->css('../js/plugins/toastr/toastr.css') ?>
    <?= $this->Html->css('../assets/css/custom.css') ?>


    <?= $this->fetch('meta') ?>
    <?= $this->fetch('css') ?>
    <?= $this->fetch('script') ?>
   
</head>
<body class="body-scroll d-flex flex-column h-100 theme-cs" data-page="signin">
    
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
    
    <!-- Begin page content -->
    <main class="container-fluid h-100">
        <div class="row h-100 overflow-auto">

            <?= $this->fetch('content') ?>

        </div>
    </main>

    <?= $this->Html->script('../assets/js/jquery-3.3.1.min.js') ?>
    <?= $this->Html->script('../assets/js/popper.min.js') ?>
    <?= $this->Html->script('../assets/vendor/bootstrap-5/js/bootstrap.bundle.min.js') ?>

    <?= $this->Html->script('../assets/js/jquery.cookie.js') ?>
    
    <?= $this->Html->script('../assets/js/main.js') ?>
    <?= $this->Html->script('../assets/js/color-scheme.js') ?>

    <?php //$this->Html->script('../assets/js/app.js') ?>

    <?= $this->Html->script('plugins/owl-carousel/owl.carousel.min.js') ?>
    <script src="https://translate.google.com/translate_a/element.js?cb=googleTranslateElementInit" type="text/javascript"></script>
    <script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-select/1.6.2/js/bootstrap-select.min.js" type="text/javascript"></script>

    <?= $this->Html->script('lib/jquery.validate.min.js'); ?>
    <?= $this->Html->script('plugins/metro/general/moment/min/moment.min.js'); ?>
    <?= $this->Html->script('plugins/metro/general/moment/min/moment-timezone-with-data.js'); ?>
    <?= $this->Html->script('plugins/toastr/toastr.min.js') ?>
    <?= $this->Html->script('../assets/vendor/swiperjs-6.6.2/swiper-bundle.min.js') ?>
    <?= $this->Html->script('app.js') ?>
    
    
    <?= $this->fetch('scriptBottom'); ?>
</body>
</html>
