<?php
$sidebarLogoutToken = Auth::logoutToken();
$sidebarUser = Auth::currentUser();
$sidebarUserLevel = (float) ($sidebarUser['userLevel'] ?? 99);
?>
<aside class="app-sidebar bg-body-secondary shadow" data-bs-theme="dark">
            <div class="sidebar-brand">
                <a href="./index.php" class="brand-link">
                    <img src="../images/op-logo-small.png" alt="Onwards Philippines Logo" class="brand-image opacity-75 shadow" loading="lazy" decoding="async" width="36" height="36">
                    <span class="brand-text fw-light">Onward Philippines</span>
                </a>
            </div>
            <div class="sidebar-wrapper">
                <nav class="mt-2">
                    <ul class="nav sidebar-menu flex-column" data-lte-toggle="treeview" role="menu" data-accordion="false">
                        <li class="nav-item menu-open"> <a href="#" class="nav-link active"> <i class="nav-icon bi bi-speedometer"></i>
                                <p>
                                    Dashboard
                                    <i class="nav-arrow bi bi-chevron-right"></i>
                                </p>
                            </a>
                            <ul class="nav nav-treeview">
                                <li class="nav-item"> <a href="./index.php" class="nav-link active"> <i class="nav-icon bi bi-house"></i>
                                        <p>Home</p>
                                    </a> </li>
                               
                            </ul>
                        </li>
                      
                        <li class="nav-item menu-open"> <a href="#" class="nav-link"> <i class="nav-icon bi bi-pencil-square"></i>
                                <p>
                                    Forms
                                    <i class="nav-arrow bi bi-chevron-right"></i>
                                </p>
                            </a>
                            <ul class="nav nav-treeview">
                                <li class="nav-item menu-open "> <a href="./newmember.php" class="nav-link"> <i class="nav-icon bi-person-add"></i>
                                        <p>New Member</p>
                                    </a> </li>
                                    <?php if ($sidebarUserLevel <= 3.0) { ?>
                                <li class="nav-item menu-open"> <a href="./newemployee.php" class="nav-link"> <i class="nav-icon bi-file-person"></i>
                                        <p>New Coordinator</p>
                                    </a> </li> <?php } ?>
                            </ul>
                        </li>
                        <li class="nav-item menu-open"> <a href="#" class="nav-link"> <i class="nav-icon bi bi-person-lines-fill"></i>
                                <p>
                                   Company Roster
                                    <i class="nav-arrow bi bi-chevron-right"></i>
                                </p>
                            </a>
                            <ul class="nav nav-treeview">
                                <li class="nav-item menu-open"> <a href="membertable.php" class="nav-link"> <i class="nav-icon bi bi-person-lines-fill"></i>
                                        <p>Members</p>
                                </a> </li>
                                <?php if ($sidebarUserLevel === 1.0) { ?>
                                <li class="nav-item menu-open"> <a href="employeetable.php" class="nav-link"> <i class="nav-icon bi bi-people-fill"></i>
                                        <p>Employees</p>
                                </a> </li>
                                <li class="nav-item menu-open"> <a href="coordinatortable.php" class="nav-link"> <i class="nav-icon bi bi-file-person"></i>
                                        <p>Coordinators</p>
                                </a> </li>
                                <?php } ?>
                            </ul>
                        </li>
                        <li class="nav-item menu-open"> <a href="#" class="nav-link"> <i class="nav-icon bi bi-receipt"></i>
                                <p>
                                    Invoice And Reports
                                    <i class="nav-arrow bi bi-chevron-right"></i>
                                </p>
                            </a>
                            <ul class="nav nav-treeview">
                                <li class="nav-item menu-open"> <a href="paymentdue.php" class="nav-link"> <i class="nav-icon bi bi-calendar-check"></i>
                                        <p>Payment Schedule</p>
                                </a> </li>
                                <li class="nav-item menu-open"> <a href="unpaidaccounts.php" class="nav-link"> <i class="nav-icon bi bi-wallet-fill"></i>
                                        <p>Unpaid Accounts</p>
                                </a> </li> 
                               <li class="nav-item menu-open"> <a href="paymentlist.php" class="nav-link"> <i class="nav-icon bi bi-wallet-fill"></i>
                                        <p>Paid Payments</p>
                                </a> </li> 
                                <li class="nav-item menu-open"> <a href="agentlist.php" class="nav-link"> <i class="nav-icon bi bi-cash-stack"></i>
                                        <p>Agent Payment List</p>
                                </a> </li>
                                </li> 
                                <li class="nav-item menu-open"> <a href="salesreport.php" class="nav-link"> <i class="nav-icon bi bi-cash-coin"></i>
                                        <p>Sales Report</p>
                                </a> </li>
                                <?php if ($sidebarUserLevel === 1.0) { ?>
                                <li class="nav-item menu-open"> <a href="systemlog.php" class="nav-link"> <i class="nav-icon bi bi-journal-text"></i>
                                        <p>System Log</p>
                                </a> </li>
                                <?php } ?>
                                <li class="nav-item menu-open"> <a href="downloads.php" class="nav-link"> <i class="nav-icon bi bi-cloud-download"></i>
                                        <p>Download Excel</p>
                                </a> </li>
                            </ul>
                        </li>
                        <li class="nav-item menu-open">
                            <form method="post" action="./logout.php" class="sidebar-logout-form">
                                <input type="hidden" name="logout_token" value="<?php echo htmlspecialchars($sidebarLogoutToken); ?>">
                                <button type="submit" class="nav-link sidebar-logout-button">
                                    <i class="nav-icon bi bi-box-arrow-right"></i>
                                    <p>logout</p>
                                </button>
                            </form>
                        </li>
                    </ul>
                </nav>
            </div>
        </aside>
        
