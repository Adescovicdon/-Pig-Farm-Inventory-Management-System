<?php
include "z_db.php";
$username = $_SESSION['username'];
?>
<div class="app-menu navbar-menu">
    <!-- LOGO -->
    <div class="navbar-brand-box" style="padding-top: 20px;">
        <!-- Dark Logo-->

        <a href="index.html" class="logo logo-dark">
            <span class="logo-sm">
                <img src="images/pryme_logo.png" width="40%" alt="">
            </span>
            <span class="logo-lg">
                <img src="images/pryme_logo.png" width="40%" alt="">
            </span>
        </a>
        <!-- Light Logo-->
        <a href="index.html" class="logo logo-light">
            <span class="logo-sm">
                <img src="images/pryme_logo.png" width="40%" alt="">
            </span>
            <span class="logo-lg">
                <img src="images/pryme_logo.png" width="40%" alt="">
            </span>
        </a>
        <button type="button" class="btn btn-sm p-0 fs-20 header-item float-end btn-vertical-sm-hover" id="vertical-hover">
            <i class="ri-record-circle-line"></i>
        </button>
    </div>

    <div id="scrollbar">
        <div class="container-fluid">

            <div id="two-column-menu">
            </div>
            <ul class="navbar-nav" id="navbar-nav">
                <li class="menu-title"><span data-key="t-menu">Menu</span></li>


                <li class="nav-item">
                    <a href="dashboard" class="nav-link" data-key="t-analytics"> <i class="ri-dashboard-2-line"></i> <span data-key="t-dashboards"> Dashboard </span></a>
                </li>

                <li class="nav-item">
                    <a class="nav-link menu-link" href="#sidebarB" data-bs-toggle="collapse" role="button" aria-expanded="true" aria-controls="sidebarLanding">
                        <i>🐖</i> <span data-key="t-landing">Manage Pigs</span>
                    </a>
                    <div class="menu-dropdown collapse" id="sidebarB">
                        <ul class="nav nav-sm flex-column">
                            <li class="nav-item">
                                <a href="addpig" class="nav-link" data-key="t-one-page">Add New Pig</a>
                            </li>
                            <li class="nav-item">
                                <a href="pig" class="nav-link" data-key="t-nft-landing">Available Pig</a>
                            </li>
                        </ul>
                    </div>
                </li>

                <li class="nav-item">
                    <a class="nav-link menu-link" href="#sidebarLanding" data-bs-toggle="collapse" role="button" aria-expanded="true" aria-controls="sidebarLanding">
                        <i>🧬</i> <span data-key="t-landing">Manage Breeds</span>
                    </a>
                    <div class="menu-dropdown collapse" id="sidebarLanding">
                        <ul class="nav nav-sm flex-column">
                            <li class="nav-item">
                                <a href="addbreed" class="nav-link" data-key="t-one-page"> Add New Breed </a>
                            </li>
                            <li class="nav-item">
                                <a href="breed" class="nav-link" data-key="t-nft-landing">Breed List </a>
                            </li>
                        </ul>
                    </div>
                </li>


                <li class="nav-item">
                    <a class="nav-link menu-link" href="#sidebarPot" data-bs-toggle="collapse" role="button" aria-expanded="true" aria-controls="sidebarLanding">
                        <i>🐷</i> <span data-key="t-landing">Manage Gestation</span>
                    </a>
                    <div class="menu-dropdown collapse" id="sidebarPot">
                        <ul class="nav nav-sm flex-column">
                            <li class="nav-item">
                                <a href="add-gestation" class="nav-link" data-key="t-one-page"> Add New </a>
                            </li>
                            <li class="nav-item">
                                <a href="gestation" class="nav-link" data-key="t-nft-landing"> Gestation List </a>
                            </li>
                        </ul>
                    </div>
                </li>

                <li class="nav-item">
                    <a class="nav-link menu-link" href="#sidebarSl" data-bs-toggle="collapse" role="button" aria-expanded="true" aria-controls="sidebarLanding">
                        <i>🌾</i> <span data-key="t-landing">Manage Feeding</span>
                    </a>
                    <div class="menu-dropdown collapse" id="sidebarSl">
                        <ul class="nav nav-sm flex-column">
                            <!--<li class="nav-item">
                                <a href="purchased-feed" class="nav-link" data-key="t-nft-landing">Purchased Feed</a>
                            </li>
                            <li class="nav-item">
                                <a href="record-purchased-feed" class="nav-link" data-key="t-one-page"> Record Purchased Feed</a>
                            </li>-->
                            <li class="nav-item">
                                <a href="add-feed" class="nav-link" data-key="t-one-page">Add Feed</a>
                            </li>
                            <li class="nav-item">
                                <a href="feed" class="nav-link" data-key="t-nft-landing">Feed list</a>
                            </li>
                        </ul>
                    </div>
                </li>
               <li class="nav-item">
                    <a class="nav-link menu-link" href="#sidebarX" data-bs-toggle="collapse" role="button" aria-expanded="true" aria-controls="sidebarLanding">
                        <i>💉</i> <span data-key="t-landing">Manage Vaccines</span>
                    </a>
                    <div class="menu-dropdown collapse" id="sidebarX">
                        <ul class="nav nav-sm flex-column">
                            <li class="nav-item">
                                <a href="add-vaccination" class="nav-link" data-key="t-one-page"> Add New </a>
                            </li>
                            <li class="nav-item">
                                <a href="vaccination" class="nav-link" data-key="t-nft-landing">Vaccination Records</a>
                            </li>
                        </ul>
                    </div>
                </li>

                <li class="nav-item">
                    <a class="nav-link menu-link" href="#sidebarT" data-bs-toggle="collapse" role="button" aria-expanded="true" aria-controls="sidebarLanding">
                        <i>📉</i> <span data-key="t-landing">Manage Expenses</span>
                    </a>
                    <div class="menu-dropdown collapse" id="sidebarT">
                        <ul class="nav nav-sm flex-column">
                            <li class="nav-item">
                                <a href="expenses" class="nav-link" data-key="t-nft-landing"> All Expenses </a>
                            </li>
                            <li class="nav-item">
                                <a href="add-expenses" class="nav-link" data-key="t-one-page">Add Expenses</a>
                            </li>
                            <li class="nav-item">
                                <a href="add-income" class="nav-link" data-key="t-one-page">Income</a>
                            </li>
                            <li class="nav-item">
                                <a href="profit" class="nav-link" data-key="t-one-page">Profit and Loss</a>
                            </li>
                        </ul>
                        
                    </div>
                </li>
                
                <li class="nav-item">
                    <a class="nav-link menu-link" href="#sidebarW" data-bs-toggle="collapse" role="button" aria-expanded="true" aria-controls="sidebarLanding">
                        <i class="ri-rocket-line"></i> <span data-key="t-landing"> Record B/w Date</span>
                    </a>
                    <div class="menu-dropdown collapse" id="sidebarW">
                        <ul class="nav nav-sm flex-column">
                            <li class="nav-item">
                                <a href="incomebd" class="nav-link" data-key="t-one-page">Income</a>
                            </li>
                            <li class="nav-item">
                                <a href="expensesbd" class="nav-link" data-key="t-nft-landing">Expenses</a>
                            </li>
                            <li class="nav-item">
                                <a href="feedingbd" class="nav-link" data-key="t-nft-landing">Feeding</a>
                            </li>
                        </ul>
                    </div>
                </li>

                <!-- <li class="nav-item">
                    <a class="nav-link menu-link" href="#sidebarW" data-bs-toggle="collapse" role="button" aria-expanded="true" aria-controls="sidebarLanding">
                        <i class="ri-rocket-line"></i> <span data-key="t-landing"> Why Choose Us</span>
                    </a>
                    <div class="menu-dropdown collapse" id="sidebarW">
                        <ul class="nav nav-sm flex-column">
                            <li class="nav-item">
                                <a href="addwhy" class="nav-link" data-key="t-one-page"> Add New </a>
                            </li>
                            <li class="nav-item">
                                <a href="why" class="nav-link" data-key="t-nft-landing"> All lists </a>
                            </li>
                        </ul>
                    </div>
                </li>


                <li class="nav-item">
                    <a class="nav-link menu-link" href="#sidebarK" data-bs-toggle="collapse" role="button" aria-expanded="true" aria-controls="sidebarLanding">
                        <i class="ri-tools-fill"></i> <span data-key="t-landing"> Site Configuration </span>
                    </a>
                    <div class="menu-dropdown collapse" id="sidebarK">
                        <ul class="nav nav-sm flex-column">
                            <li class="nav-item">
                                <a href="settings" class="nav-link" data-key="t-one-page"> Site Settings </a>
                            </li>
                            <li class="nav-item">
                                <a href="sections" class="nav-link" data-key="t-nft-landing"> Section Titles </a>
                            </li>
                            <li class="nav-item">
                                <a href="logo" class="nav-link" data-key="t-nft-landing"> Update Logo </a>
                            </li>
                            <li class="nav-item">
                                <a href="contact" class="nav-link" data-key="t-nft-landing"> Update Contact </a>
                            </li>
                        </ul>
                    </div>
                </li>
-->








            </ul>
        </div>
        <!-- Sidebar -->
    </div>

    <div class="sidebar-background"></div>
</div>
<!-- Left Sidebar End -->
<!-- Vertical Overlay-->
<div class="vertical-overlay"></div>