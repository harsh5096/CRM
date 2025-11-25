<div id="layoutSidenav_nav">
    <nav class="sb-sidenav accordion sb-sidenav-dark" id="sidenavAccordion">
        <div class="sb-sidenav-menu">
            <div class="nav">
                <div class="sb-sidenav-menu-heading pb-2">Core</div>
                <a class="nav-link" href="staff-dashboard.php">
                    <div class="sb-nav-link-icon"><i class="fas fa-tachometer-alt"></i></div>
                    Dashboard
                </a>
                <a class="nav-link" href="orders-create.php">
                    <div class="sb-nav-link-icon"><i class="fas fa-box"></i></div>
                    Create Order
                </a>
                <a class="nav-link" href="orders.php">
                    <div class="sb-nav-link-icon"><i class="fas fa-list"></i></div>
                    Order List
                </a>
                    <!-- Vendor Orders -->

                    <a class="nav-link <?= $page == 'low-stock-vendor-orders.php' ? 'active' : ''; ?>" href="low-stock-vendor-orders.php">
    <div class="sb-nav-link-icon"><i class="fas fa-plus-circle"></i></div> <!-- icon for create/order -->
    Vendor Create Order
</a>

<a class="nav-link <?= $page == 'orders-vendor.php' ? 'active' : ''; ?>" href="orders-vendor.php">
    <div class="sb-nav-link-icon"><i class="fas fa-clipboard-list"></i></div> <!-- icon for order list -->
    Vendor Orders
</a>


                <div class="sb-sidenav-menu-heading pt-2 pb-2">Warehouse</div>
              
                <div class="nav-item">
                    <a class="nav-link collapsed" href="#" data-bs-toggle="collapse"
                       data-bs-target="#collapseLayouts" aria-expanded="false" aria-controls="collapseLayouts">
                        <div class="sb-nav-link-icon"><i class="fas fa-list-alt"></i></div>
                        Categories
                        <div class="sb-sidenav-collapse-arrow"><i class="fas fa-angle-down"></i></div>
                    </a>
                    <div class="collapse" id="collapseLayouts" data-bs-parent="#sidenavAccordion">
                        <nav class="sb-sidenav-menu-nested nav">
                            <a class="nav-link" href="categories-create.php">Create Categories</a>
                            <a class="nav-link" href="categories.php">Show Categories</a>
                        </nav>
                    </div>
                </div>
                <div class="nav-item">
                    <a class="nav-link collapsed" href="#" data-bs-toggle="collapse"
                       data-bs-target="#collapsePages" aria-expanded="false" aria-controls="collapsePages">
                        <div class="sb-nav-link-icon"><i class="fas fa-box"></i></div>
                        Products
                        <div class="sb-sidenav-collapse-arrow"><i class="fas fa-angle-down"></i></div>
                    </a>
                    <div class="collapse" id="collapsePages" data-bs-parent="#sidenavAccordion">
                        <nav class="sb-sidenav-menu-nested nav">
                            <a class="nav-link" href="products-create.php">
                                <!-- <div class="sb-nav-link-icon"><i class="fas fa-plus-circle"></i></div> -->
                                Create Product
                            </a>
                            <a class="nav-link" href="products.php">
                                <!-- <div class="sb-nav-link-icon"><i class="fas fa-box-open"></i></div> -->
                                View Product
                            </a>
                        </nav>
                    </div>
                </div>

                <div class="sb-sidenav-menu-heading  pt-2 pb-2">Manage Users</div>
                <div class="nav-item">
                    <a class="nav-link collapsed d-flex justify-content-between align-items-center" href="#"
                       data-bs-toggle="collapse" data-bs-target="#customerCollapse" aria-expanded="false"
                       aria-controls="customerCollapse">
                        <div class="d-flex align-items-center">
                            <div class="sb-nav-link-icon"><i class="fas fa-users"></i></div>
                            <span class="ms-2">Customer</span>
                        </div>
                        <i class="fas fa-angle-down"></i>
                    </a>
                    <div class="collapse" id="customerCollapse" data-bs-parent="#sidenavAccordion">
                        <nav class="sb-sidenav-menu-nested nav">
                            <a class="nav-link" href="customers-create.php">Create Customer</a>
                            <a class="nav-link" href="customers.php">view Customer</a>
                        </nav>
                    </div>
                     <a class="nav-link <?= ($page == 'vendors-create.php') || ($page == 'vendors.php') ? 'collapse active' : 'collapsed'; ?>" href="#" data-bs-toggle="collapse"
                    data-bs-target="#collapseVendor" aria-expanded="false" aria-controls="collapseVendor">
                    <div class="sb-nav-link-icon"><i class="fas fa-columns"></i></div>
                    Vendors
                    <div class="sb-sidenav-collapse-arrow"><i class="fas fa-angle-down"></i></div>
                </a>
                <div class="collapse
                    <?= ($page == 'vendors-create.php') || ($page == 'vendors.php') ? 'show' : ''; ?>" id="collapseVendor" aria-labelledby="headingOne" data-bs-parent="#sidenavAccordion">
                    <nav class="sb-sidenav-menu-nested nav">
                        <a class="nav-link <?= $page == 'vendors-create.php' ? 'active' : ''; ?>" href="vendors-create.php">Add Vendor</a>
                        <a class="nav-link <?= $page == 'vendors.php' ? 'active' : ''; ?>" href="vendors.php">View Vendors</a>
                    </nav>
                </div>
                </div>
                <div class="nav-item">
                    <a class="nav-link collapsed d-flex justify-content-between align-items-center" href="#"
                       data-bs-toggle="collapse" data-bs-target="#staffCollapse" aria-expanded="false"
                       aria-controls="staffCollapse">
                        <div class="d-flex align-items-center">
                            <div class="sb-nav-link-icon"><i class="fas fa-user-tie"></i></div>
                            <span class="ms-2">Staff</span>
                        </div>
                        <i class="fas fa-angle-down"></i>
                    </a>
                    <div class="collapse" id="staffCollapse" data-bs-parent="#sidenavAccordion">
                        <nav class="sb-sidenav-menu-nested nav">
                            <a class="nav-link" href="staffs-create.php">Create Staff</a>
                            <a class="nav-link" href="staffs.php">View Staff</a>
                        </nav>
                    </div>
                </div>
            </div>
        </div>
    </nav>
</div>