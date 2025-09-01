
<?php $this->assign('title', 'FAQ'); ?>
<!-- Header -->
<header class="header position-fixed">
    <div class="row">
        <div class="col">
            <a href="javascript:void(0)" target="_self" class="btn btn-44 menu-btn">
                <i class="bi bi-list"></i>
            </a>
        </div>
        <div class="col-auto align-self-center text-center">
            <div class="logo-small">
                <h5>FAQ</h5>
            </div>
        </div>
        <div class="col">
        </div>
    </div>
</header>
<!-- Header ends -->

<!-- main page content -->
<div class="main-container container">

        <div class="section text-center mt-2 mb-2">
            <img src="/img/logo.png" alt="image" class="imaged w200">
        </div>

        <div class="section full">
            <!-- <div class="section-title">Welcome to Frequently Asked Questions</div> -->
            <div class="wide-block pt-2 pb-2">
                Welcome to the frequently asked questions page. You can find the answer to your question here.
            </div>
        </div>

        <?php 
        
        $groupName = '';
        foreach($faqs as $faq) { 
            $isDiffGroup = 0;
            $tmpQroupName = $faq->group_name;
            if($groupName != $faq->group_name) {
                $groupName = $faq->group_name;
                $isDiffGroup = 1;
        ?>

        <?php   if(count($faqs) != 1 && $isDiffGroup) { ?>
                    </div>
                </div>
        <?php   }  ?>
        
            <div class="section full mt-2">
                <div class="section-title"><?= $faq->group_name; ?></div>
                    <div class="accordion  " id="p<?= $faq->group_order; ?>">
        <?php
        
            }
        ?>
                    <div class="item">
                        <div class="accordion-header">
                            <button class="btn collapsed" type="button" data-toggle="collapse" data-target="#c<?= $faq->id; ?>">
                                <?= $faq->question; ?>
                            </button>
                        </div>
                        <div id="c<?= $faq->id; ?>" class="accordion-body collapse" data-parent="#p<?= $faq->group_order; ?>">
                            <div class="accordion-content">
                            <?= $faq->answer; ?>
                            </div>
                        </div>
                    </div>

    <?php   if(count($faqs) == 1 ) { ?>
                </div>
            </div>
    <?php   } 
    
        } 
    ?>



        



    </div>
    <!-- * App Capsule -->

