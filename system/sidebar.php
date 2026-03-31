<!--begin::Sidebar-->
<aside class="app-sidebar bg-body-secondary shadow" data-bs-theme="dark"> <!--begin::Sidebar Brand-->
            <div class="sidebar-brand"> <!--begin::Brand Link--> <a href="./index.html" class="brand-link"> <!--begin::Brand Image--> <img src="../images/op-logo-small.png" alt="Onwards Philippines Logo" class="brand-image opacity-75 shadow"> <!--end::Brand Image--> <!--begin::Brand Text--> <span class="brand-text fw-light">Onward Philippines</span> <!--end::Brand Text--> </a> <!--end::Brand Link--> </div> <!--end::Sidebar Brand--> <!--begin::Sidebar Wrapper-->
            <div class="sidebar-wrapper">
                <nav class="mt-2"> <!--begin::Sidebar Menu-->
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
                                   <?php /*<li class="nav-item"> <a href="./newmembership.php" class="nav-link"> <i class="nav-icon bi-person-hearts"></i>
                                        <p>New Membership Data</p>
                                    </a> </li>
                                    */ ?>
                                    <?php
                                     if($_SESSION['userLevel']<=3){ ?>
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
                                <li class="nav-item menu-open"> <a href="employeetable.php" class="nav-link"> <i class="nav-icon bi bi-people-fill"></i>
                                        <p>Employees</p>
                                </a> </li>
                                <li class="nav-item menu-open"> <a href="coordinatortable.php" class="nav-link"> <i class="nav-icon bi bi-file-person"></i>
                                        <p>Coordinators</p>
                                </a> </li>
                            </ul>
                        </li>
                        <li class="nav-item menu-open"> <a href="#" class="nav-link"> <i class="nav-icon bi bi-receipt"></i>
                                <p>
                                    Invoice And Reports
                                    <i class="nav-arrow bi bi-chevron-right"></i>
                                </p>
                            </a>
                            <ul class="nav nav-treeview">
                               <?php /* <li class="nav-item menu-open"> <a href="addpayment.php" class="nav-link"> <i class="nav-icon bi bi-cash-coin"></i>
                                        <p>Add Payment</p>
                                </a> </li> */?>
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
                                <li class="nav-item menu-open"> <a href="downloads.php" class="nav-link"> <i class="nav-icon bi bi-cloud-download"></i>
                                        <p>Download Excel</p>
                                </a> </li>
                            </ul>
                        </li>
                        <li class="nav-item menu-open"> <a href="./logout.php" class="nav-link"> <i class="nav-icon bi bi-box-arrow-right"></i>
                                <p>
                                    logout
                                  
                                </p>
                            </a>
                        </li>
                    </ul> <!--end::Sidebar Menu-->
                </nav>
            </div> <!--end::Sidebar Wrapper-->
        </aside> <!--end::Sidebar-->
        