<!-- Sidebar main menu -->
<div class="sidebar-wrap  sidebar-pushcontent" style="margin-top:85px">
    <!-- Add overlay or fullmenu instead overlay -->
    <div class="closemenu text-muted">Close Menu</div>
    <div class="sidebar ">
        <!-- user information -->
        

<?php

    $account = '';
    $page = '';
    $players = '';
    $controller = $this->request->getParam('controller');
    //$action = $this->request->getParam('action');

    if($controller == 'Pages')
    {
        $page = 'active';
    }

    if($controller == 'Agents')
    {
        $account = 'active';
    }

    if($controller == 'Players')
    {
        $players = 'active';
    }

?>

        <!-- user emnu navigation -->
        <div class="row">
            <div class="col-12">
                <ul class="nav nav-pills">
                    <li class="nav-item">
                        <a class="nav-link <?= $page; ?>" aria-current="page" href="/pages/home">
                            <div class="avatar avatar-40 rounded icon"><i class="bi bi-house-door"></i></div>
                            <div class="col">Home</div>
                            <div class="arrow"><i class="bi bi-chevron-right"></i></div>
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link <?= $account; ?>" href="/agents/profile" tabindex="-1">
                            <div class="avatar avatar-40 rounded icon"><i class="bi bi-person-bounding-box"></i></div>
                            <div class="col">Account</div>
                            <div class="arrow"><i class="bi bi-chevron-right"></i></div>
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link <?= $players; ?>" href="/players" tabindex="-1">
                            <div class="avatar avatar-40 rounded icon"><i class="bi bi-people"></i></div>
                            <div class="col">Players</div>
                            <div class="arrow"><i class="bi bi-chevron-right"></i></div>
                        </a>
                    </li>


                    <li class="nav-item">
                        <a class="nav-link" href="/logout" tabindex="-1">
                            <div class="avatar avatar-40 rounded icon"><i class="bi bi-box-arrow-left"></i></div>
                            <div class="col">Logout</div>
                            <div class="arrow"><i class="bi bi-chevron-right"></i></div>
                        </a>
                    </li>
                </ul>
            </div>
        </div>
    </div>
</div>
<!-- Sidebar main menu ends -->