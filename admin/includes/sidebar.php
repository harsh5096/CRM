<!-- <?php
// $page = substr($_SERVER['SCRIPT_NAME'], strrpos($_SERVER['SCRIPT_NAME'], "/") + 1);
?> -->

<!-- <div id="layoutSidenav_nav">
    <nav class="sb-sidenav accordion bg-dark" id="sidenavAccordion">
        <div class="sb-sidenav-menu">
            <div class="nav">
                <div class="sb-sidenav-menu-heading text-white">Core</div>
                <a class="nav-link <?= $page == 'index.php' ? 'active' : ''; ?>" href="index.php" style="color: white; transition: background-color 0.3s;">
                    <div class="sb-nav-link-icon text-white"><i class="fas fa-tachometer-alt"></i></div>
                    Dashboard
                </a>

                <a class="nav-link <?= $page == 'orders-create.php' ? 'active' : ''; ?>" href="orders-create.php" style="color: white; transition: background-color 0.3s;">
                    <div class="sb-nav-link-icon text-white"><i class="fas fa-bell"></i></div>
                    Create Order
                </a>
                <a class="nav-link <?= $page == 'orders.php' ? 'active' : ''; ?>" href="orders.php" style="color: white; transition: background-color 0.3s;">
                    <div class="sb-nav-link-icon text-white"><i class="fas fa-list"></i></div>
                    Orders
                </a>

                <div class="sb-sidenav-menu-heading text-white">Interface</div>

                <a class="nav-link
                    <?= ($page == 'categories-create.php') || ($page == 'categories.php') ? 'collapse active' : 'collapsed'; ?>"
                    href="#"
                    data-bs-toggle="collapse" data-bs-target="#collapseCategory" aria-expanded="false" aria-controls="collapseCategory" style="color: white; transition: background-color 0.3s;">
                    <div class="sb-nav-link-icon text-white"><i class="fas fa-columns"></i></div>
                    Categories
                    <div class="sb-sidenav-collapse-arrow text-white"><i class="fas fa-angle-down"></i></div>
                </a>
                <div class="collapse 
                    <?= ($page == 'categories-create.php') || ($page == 'categories.php') ? 'show' : ''; ?>"
                    id="collapseCategory" aria-labelledby="headingOne" data-bs-parent="#sidenavAccordion">
                    <nav class="sb-sidenav-menu-nested nav">
                        <a class="nav-link <?= $page == 'categories-create.php' ? 'active' : ''; ?>" href="categories-create.php" style="color: white; transition: background-color 0.3s;">Create Category</a>
                        <a class="nav-link <?= $page == 'categories.php' ? 'active' : ''; ?>" href="categories.php" style="color: white; transition: background-color 0.3s;">View Categories</a>
                    </nav>
                </div>

                <a class="nav-link <?= ($page == 'products-create.php') || ($page == 'products.php') ? 'collapse active' : 'collapsed'; ?>" href="#"
                    data-bs-toggle="collapse" data-bs-target="#collapseProduct" aria-expanded="false" aria-controls="collapseProduct" style="color: white; transition: background-color 0.3s;">
                    <div class="sb-nav-link-icon text-white"><i class="fas fa-columns"></i></div>
                    Products
                    <div class="sb-sidenav-collapse-arrow text-white"><i class="fas fa-angle-down"></i></div>
                </a>
                <div class="collapse 
                    <?= ($page == 'products-create.php') || ($page == 'products.php') ? 'show' : ''; ?>"
                    id="collapseProduct" aria-labelledby="headingOne" data-bs-parent="#sidenavAccordion">
                    <nav class="sb-sidenav-menu-nested nav">
                        <a class="nav-link <?= $page == 'products-create.php' ? 'active' : ''; ?>" href="products-create.php" style="color: white; transition: background-color 0.3s;">Create Product</a>
                        <a class="nav-link <?= $page == 'products.php' ? 'active' : ''; ?>" href="products.php" style="color: white; transition: background-color 0.3s;">View Products</a>
                    </nav>
                </div>

                <div class="sb-sidenav-menu-heading text-white">Manage Users</div>

                <a class="nav-link <?= ($page == 'customers-create.php') || ($page == 'customers.php') ? 'collapse active' : 'collapsed'; ?>" href="#" data-bs-toggle="collapse"
                    data-bs-target="#collapseCustomer" aria-expanded="false" aria-controls="collapseCustomer" style="color: white; transition: background-color 0.3s;">
                    <div class="sb-nav-link-icon text-white"><i class="fas fa-columns"></i></div>
                    Customer
                    <div class="sb-sidenav-collapse-arrow text-white"><i class="fas fa-angle-down"></i></div>
                </a>
                <div class="collapse
                    <?= ($page == 'customers-create.php') || ($page == 'customers.php') ? 'show' : ''; ?>" id="collapseCustomer" aria-labelledby="headingOne" data-bs-parent="#sidenavAccordion">
                    <nav class="sb-sidenav-menu-nested nav">
                        <a class="nav-link <?= $page == 'customers-create.php' ? 'active' : ''; ?>" href="customers-create.php" style="color: white; transition: background-color 0.3s;">Add Customer</a>
                        <a class="nav-link <?= $page == 'customers.php' ? 'active' : ''; ?>" href="customers.php" style="color: white; transition: background-color 0.3s;">View Customers</a>
                    </nav>
                </div>

                <a class="nav-link <?= ($page == 'admins-create.php') || ($page == 'admins.php') || ($page == 'staffs-create.php') || ($page == 'staffs.php') ? 'collapse active' : 'collapsed'; ?>" href="#" data-bs-toggle="collapse"
                    data-bs-target="#collapseAdmins" aria-expanded="false" aria-controls="collapseAdmins" style="color: white; transition: background-color 0.3s;">
                    <div class="sb-nav-link-icon text-white"><i class="fas fa-columns"></i></div>
                    Admins/Staff
                    <div class="sb-sidenav-collapse-arrow text-white"><i class="fas fa-angle-down"></i></div>
                </a>
                <div class="collapse
                    <?= ($page == 'admins-create.php') || ($page == 'admins.php') || ($page == 'staffs-create.php') || ($page == 'staffs.php') ? 'show' : ''; ?>" id="collapseAdmins" aria-labelledby="headingOne" data-bs-parent="#sidenavAccordion">
                    <nav class="sb-sidenav-menu-nested nav">
                        <a class="nav-link <?= $page == 'admins-create.php' ? 'active' : ''; ?>" href="admins-create.php" style="color: white; transition: background-color 0.3s;">Add Admin</a>
                        <a class="nav-link <?= $page == 'admins.php' ? 'active' : ''; ?>" href="admins.php" style="color: white; transition: background-color 0.3s;">View Admin</a>
                        <a class="nav-link <?= $page == 'staffs-create.php' ? 'active' : ''; ?>" href="staffs-create.php" style="color: white; transition: background-color 0.3s;">Add Staff</a>
                        <a class="nav-link <?= $page == 'staffs.php' ? 'active' : ''; ?>" href="staffs.php" style="color: white; transition: background-color 0.3s;">View Staff</a>
                    </nav>
                </div>
            </div>
        </div>
        <div class="sb-sidenav-footer">
            <div class="small text-white">Logged in as:</div>
            <span class="text-white">POS Admin</span>
        </div>
    </nav>
</div>
 -->


 <!-- Set sidebar and navbar link active -->

<?php
$page = substr($_SERVER['SCRIPT_NAME'], strrpos($_SERVER['SCRIPT_NAME'], "/") + 1);
?>

<div id="layoutSidenav_nav">
    <nav class="sb-sidenav accordion sb-sidenav-dark" id="sidenavAccordion">
        <div class="sb-sidenav-menu">
            <div class="nav">
                <div class="sb-sidenav-menu-heading">Core</div>
                <a class="nav-link <?= $page == 'index.php' ? 'active' : ''; ?>" href="index.php">
                    <div class="sb-nav-link-icon"><i class="fas fa-tachometer-alt"></i></div>
                    Dashboard
                </a>

                <!-- Orders -->

                <a class="nav-link <?= $page == 'orders-create.php' ? 'active' : ''; ?>" href="orders-create.php">
                <div class="sb-nav-link-icon"><i class="fas fa-box"></i></div>
                    Create Order
                </a>
                <a class="nav-link <?= $page == 'orders.php' ? 'active' : ''; ?>" href="orders.php">
                    <div class="sb-nav-link-icon"><i class="fas fa-list"></i></div>
                    Orders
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

                <div class="sb-sidenav-menu-heading">Warehouse</div>

            

                <!-- Categories -->

                <a class="nav-link
                    <?= ($page == 'categories-create.php') || ($page == 'categories.php') ? 'collapse active' : 'collapsed'; ?>"
                    href="#"
                    data-bs-toggle="collapse" data-bs-target="#collapseCategory" aria-expanded="false" aria-controls="collapseCategory">
                    <div class="sb-nav-link-icon"><i class="fas fa-list-alt"></i></div>
                    Categories
                    <div class="sb-sidenav-collapse-arrow"><i class="fas fa-angle-down"></i></div>
                </a>
                <div class="collapse 
                    <?= ($page == 'categories-create.php') || ($page == 'categories.php') ? 'show' : ''; ?>"
                    id="collapseCategory" aria-labelledby="headingOne" data-bs-parent="#sidenavAccordion">
                    <nav class="sb-sidenav-menu-nested nav">
                        <a class="nav-link <?= $page == 'categories-create.php' ? 'active' : ''; ?>" href="categories-create.php">Create Category</a>
                        <a class="nav-link <?= $page == 'categories.php' ? 'active' : ''; ?>" href="categories.php">View Categories</a>
                    </nav>
                </div>

                <!-- Products -->

                <a class="nav-link <?= ($page == 'products-create.php') || ($page == 'products.php') ? 'collapse active' : 'collapsed'; ?>" href=" #"
                    data-bs-toggle="collapse" data-bs-target="#collapseProduct" aria-expanded="false" aria-controls="collapseProduct">
                    <div class="sb-nav-link-icon"><i class="fas fa-box"></i></div>
                    Products
                    <div class="sb-sidenav-collapse-arrow"><i class="fas fa-angle-down"></i></div>
                </a>
                <div class="collapse 
                    <?= ($page == 'products-create.php') || ($page == 'products.php') ? 'show' : ''; ?>"
                    id="collapseProduct" aria-labelledby="headingOne" data-bs-parent="#sidenavAccordion">
                    <nav class="sb-sidenav-menu-nested nav">
                        <a class="nav-link <?= $page == 'products-create.php' ? 'active' : ''; ?>" href="products-create.php">Create Product</a>
                        <a class="nav-link <?= $page == 'products.php' ? 'active' : ''; ?>" href="products.php">View Products</a>
                    </nav>
                </div>

                <a class="nav-link <?= $page == 'update-inventory.php' ? 'active' : ''; ?>" href="update-inventory.php">
                    <div class="sb-nav-link-icon"><i class="fas fa-truck"></i> <!-- Represents delivery/shipping -->
                    </i></div>
                    Receive Orders
    </a>

                <div class="sb-sidenav-menu-heading">Manage Users</div>

                <!-- Customer -->

                <a class="nav-link <?= ($page == 'customers-create.php') || ($page == 'customers.php') ? 'collapse active' : 'collapsed'; ?>" href="#" data-bs-toggle="collapse"
                    data-bs-target="#collapseCustomer" aria-expanded="false" aria-controls="collapseCustomer">
                    <div class="sb-nav-link-icon"><i class="fas fa-users"></i></div>
                    Customer
                    <div class="sb-sidenav-collapse-arrow"><i class="fas fa-angle-down"></i></div>
                </a>
                <div class="collapse
                    <?= ($page == 'customers-create.php') || ($page == 'customers.php') ? 'show' : ''; ?>" id="collapseCustomer" aria-labelledby="headingOne" data-bs-parent="#sidenavAccordion">
                    <nav class="sb-sidenav-menu-nested nav">
                        <a class="nav-link <?= $page == 'customers-create.php' ? 'active' : ''; ?>" href="customers-create.php">Add Customer</a>
                        <a class="nav-link <?= $page == 'customers.php' ? 'active' : ''; ?>" href="customers.php">View Customers</a>
                    </nav>
                </div>

                <!-- Vendors Section -->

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

                <!-- Admin / Staff -->

                <a class="nav-link <?= ($page == 'admins-create.php') || ($page == 'admins.php') || ($page == 'staffs-create.php') || ($page == 'staffs.php') ? 'collapse active' : 'collapsed'; ?>" href="#" data-bs-toggle="collapse"
                    data-bs-target="#collapseAdmins" aria-expanded="false" aria-controls="collapseAdmins">
                    <div class="sb-nav-link-icon"><i class="fas fa-user-tie"></i></div>
                    Admins/Staff
                    <div class="sb-sidenav-collapse-arrow"><i class="fas fa-angle-down"></i></div>
                </a>
                <div class="collapse
                    <?= ($page == 'admins-create.php') || ($page == 'admins.php') || ($page == 'staffs-create.php') || ($page == 'staffs.php') ? 'show' : ''; ?>" id="collapseAdmins" aria-labelledby="headingOne" data-bs-parent="#sidenavAccordion">
                    <nav class="sb-sidenav-menu-nested nav">
                        <a class="nav-link <?= $page == 'admins-create.php' ? 'active' : ''; ?>" href="admins-create.php">Add Admin</a>
                        <a class="nav-link <?= $page == 'admins.php' ? 'active' : ''; ?>" href="admins.php">View Admin</a>
                        <a class="nav-link <?= $page == 'staffs-create.php' ? 'active' : ''; ?>" href="staffs-create.php">Add Staff</a>
                        <a class="nav-link <?= $page == 'staffs.php' ? 'active' : ''; ?>" href="staffs.php">View Staff</a>
                        <a class="nav-link <?= $page == 'warehouse-create.php' ? 'active' : ''; ?>" href="warehouse-create.php">Add Warehouse </a>
                        <a class="nav-link <?= $page == 'warehouse.php' ? 'active' : ''; ?>" href="warehouse.php">View Warehouse </a>
                    </nav>
                </div>
            </div>
        </div>
        <div class="sb-sidenav-footer">
            <div class="small">Logged in as:</div>
            POS Admin
        </div>
    </nav>
</div>