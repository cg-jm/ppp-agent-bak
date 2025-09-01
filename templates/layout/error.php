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

$siteName = Configure::read('APP.SITE_NAME');

$pusherDomain = Configure::read('APP.PUSHER_DOMAIN');
$pusherKey = Configure::read('APP.PUSHER_KEY');
$pusherCluster = Configure::read('APP.PUSHER_CLUSTER');

$cakeDescription = $siteName ? $siteName : 'COCKPIT GAMING' ;

?>
<!DOCTYPE html>
<html class="h-100">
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
   
    <script src="https://js.pusher.com/5.1/pusher.min.js"></script>

  
    
    <?= $this->Html->css('../assets/css/style.css') ?>
    <?= $this->Html->css('../assets/css/custom.css') ?>


    <?= $this->fetch('meta') ?>
    <?= $this->fetch('css') ?>
    <?= $this->fetch('script') ?>

   
</head>
<body class="body-scroll d-flex flex-column theme-cs" data-page="signin">
    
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
    <main class="container-fluid h-100 blank">
        <div class="row overflow-auto">

            <div class="text-center text-white"  style="margin-top:100px;">
                <?= $this->fetch('content') ?>
                <?= $this->Html->link(__('Back'), 'javascript:history.back()', ['class' => 'btn btn-danger']) ?>
            </div>

        </div>
    </main>

    <?= $this->Html->script('../assets/js/jquery-3.3.1.min.js') ?>
    <?= $this->Html->script('../assets/js/popper.min.js') ?>
    <?= $this->Html->script('../assets/vendor/bootstrap-5/js/bootstrap.bundle.min.js') ?>

    <?= $this->Html->script('../assets/js/jquery.cookie.js') ?>
    
    <?= $this->Html->script('../assets/js/main.js') ?>
    <?= $this->Html->script('../assets/js/color-scheme.js') ?>

    <?= $this->fetch('scriptBottom'); ?>
</body>
</html>

   
