<?php include('user/includes1/header.php'); ?>

<div class="container py-5">
    <div class="row">
        <div class="col-12">
            <div class="card shadow-sm">
                <div style="background-color:#4353B7" class="card-header text-white">
                    <h4 class="mb-0">Pending Bills Subscription System - Demo</h4>
                </div>
                <div class="card-body">
                    <h5>How It Works:</h5>
                    
                    <div class="row">
                        <div class="col-md-6">
                            <div class="card mb-3">
                                <div class="card-header bg-info text-white">
                                    <h6 class="mb-0">Step 1: Customer Has Pending Bills</h6>
                                </div>
                                <div class="card-body">
                                    <p>Customer places orders but doesn't pay immediately:</p>
                                    <ul>
                                        <li>Order #001: $100 (pending)</li>
                                        <li>Order #002: $200 (pending)</li>
                                        <li>Order #003: $150 (pending)</li>
                                        <li><strong>Total Due: $450</strong></li>
                                    </ul>
                                </div>
                            </div>
                        </div>
                        
                        <div class="col-md-6">
                            <div class="card mb-3">
                                <div class="card-header bg-success text-white">
                                    <h6 class="mb-0">Step 2: Choose Payment Method</h6>
                                </div>
                                <div class="card-body">
                                    <p>Customer can choose:</p>
                                    <ul>
                                        <li><strong>Pay Now:</strong> $450 one-time payment</li>
                                        <li><strong>Weekly:</strong> $450 every week</li>
                                        <li><strong>Monthly:</strong> $450 every month</li>
                                    </ul>
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <div class="row">
                        <div class="col-md-6">
                            <div class="card mb-3">
                                <div class="card-header bg-warning text-dark">
                                    <h6 class="mb-0">Step 3: Subscription Created</h6>
                                </div>
                                <div class="card-body">
                                    <p>If weekly/monthly is chosen:</p>
                                    <ul>
                                        <li>Stripe subscription created</li>
                                        <li>All pending bills marked as "subscription_active"</li>
                                        <li>Customer charged $450 every week/month</li>
                                    </ul>
                                </div>
                            </div>
                        </div>
                        
                        <div class="col-md-6">
                            <div class="card mb-3">
                                <div class="card-header bg-primary text-white">
                                    <h6 class="mb-0">Step 4: Automatic Payments</h6>
                                </div>
                                <div class="card-body">
                                    <p>Every week/month:</p>
                                    <ul>
                                        <li>Stripe automatically charges $450</li>
                                        <li>All pending bills marked as "paid"</li>
                                        <li>New pending bills can be added</li>
                                        <li>Subscription continues until cancelled</li>
                                    </ul>
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <div class="text-center mt-4">
                        <h5 class="text-success">Ready to Test?</h5>
                        <p>Go to the payment page and search for a customer with pending bills!</p>
                        <a href="payment.php" class="btn btn-primary btn-lg">Start Testing</a>
                    </div>
                    
                    <div class="mt-4">
                        <h6>Key Benefits:</h6>
                        <ul>
                            <li><strong>Automatic Collection:</strong> No need to chase payments</li>
                            <li><strong>Flexible Billing:</strong> Weekly or monthly options</li>
                            <li><strong>Pending Bill Management:</strong> All bills are tracked and paid automatically</li>
                            <li><strong>Customer Retention:</strong> Customers stay subscribed until they cancel</li>
                            <li><strong>Predictable Revenue:</strong> Know exactly when you'll get paid</li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<?php include('user/includes1/footer.php'); ?>

