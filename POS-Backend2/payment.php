<?php include('user/includes1/header.php'); ?>
<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-md-8 col-lg-6">
            <div class="card shadow-sm">
                <div style="background-color:#4353B7" class="card-header  text-white text-center">
                    <h4 class="mb-0">Stripe Payment</h4>
                </div>
                <div class="card-body">
                    <!-- Payment Type Selection -->
                    <div class="mb-4">
                        <label class="form-label fw-bold">Payment Type:</label>
                        <div class="form-check">
                            <input class="form-check-input" type="radio" name="payment_type" id="instant_payment" value="instant" checked>
                            <label class="form-check-label" for="instant_payment">
                                One-time Payment
                            </label>
                        </div>
                        <div class="form-check">
                            <input class="form-check-input" type="radio" name="payment_type" id="weekly_subscription" value="weekly">
                            <label class="form-check-label" for="weekly_subscription">
                                Weekly Subscription
                            </label>
                        </div>
                        <div class="form-check">
                            <input class="form-check-input" type="radio" name="payment_type" id="monthly_subscription" value="monthly">
                            <label class="form-check-label" for="monthly_subscription">
                                Monthly Subscription
                            </label>
                        </div>
                    </div>

                    <form action="stripe_payment.php" method="POST" name="cardpayment" id="payment-form">
                        <div class="mb-3">
                            <label for="name" class="form-label">Name:</label>
                            <input type="text" class="form-control" id="name" name="name" placeholder="Enter Name" required>
                        </div>

                        <div class="mb-3">
                            <label for="email" class="form-label">Email:</label>
                            <input type="email" class="form-control" id="email" name="email" placeholder="Enter Email" required>
                        </div>

                        <div class="mb-3">
                            <label for="total_amount" class="form-label">Total Amount (USD):</label>
                            <input type="text" class="form-control" id="total_amount" name="total_amount" placeholder="e.g., 49.99" required>
                        </div>

                        <!-- Subscription-specific fields -->
                        <div id="subscription_fields" style="display: none;">
                            <div class="mb-3">
                                <label for="subscription_name" class="form-label">Subscription Name:</label>
                                <input type="text" class="form-control" id="subscription_name" name="subscription_name" placeholder="e.g., Premium Plan">
                            </div>
                            <div class="mb-3">
                                <label for="subscription_description" class="form-label">Description:</label>
                                <textarea class="form-control" id="subscription_description" name="subscription_description" rows="2" placeholder="Describe what this subscription includes"></textarea>
                            </div>
                        </div>

                        <div class="mb-3">
                            <label for="card-element" class="form-label">Credit or Debit Card:</label>
                            <div id="card-element" class="form-control" style="min-height: 40px; padding: 10px;">
                                <div id="stripe-loading" style="padding: 10px; color: #6c757d; text-align: center;">
                                    Loading payment form...
                                </div>
                            </div>
                            <div id="card-errors" class="text-danger mt-2" role="alert"></div>
                        </div>

                        <div class="d-grid">
                            <button type="submit" id="payBtn" class="btn btn-success">Submit Payment</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Stripe + jQuery -->
<script src="https://js.stripe.com/v3/"></script>
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

<style>
    #card-element {
        min-height: 40px;
        padding: 10px;
        border: 1px solid #ced4da;
        border-radius: 0.375rem;
        background-color: #fff;
    }
    
    #card-element.StripeElement {
        padding: 10px;
    }
    
    #card-element.StripeElement--focus {
        border-color: #86b7fe;
        box-shadow: 0 0 0 0.25rem rgba(13, 110, 253, 0.25);
    }
    
    #card-element.StripeElement--invalid {
        border-color: #dc3545;
    }
</style>

<script>
// Wait for DOM to be fully loaded
document.addEventListener('DOMContentLoaded', function() {
    console.log('DOM loaded, initializing Stripe...');
    
    // Function to show fallback input field
    function showFallbackInput() {
        const cardElement = document.getElementById('card-element');
        const loadingElement = document.getElementById('stripe-loading');
        
        if (loadingElement) {
            loadingElement.remove();
        }
        
        cardElement.innerHTML = `
            <div class="alert alert-warning">
                <strong>Stripe Payment System Unavailable</strong><br>
                <small>Please enter your card details manually:</small>
            </div>
            <div class="row">
                <div class="col-md-6">
                    <input type="text" class="form-control mb-2" placeholder="Card Number" maxlength="19">
                </div>
                <div class="col-md-3">
                    <input type="text" class="form-control mb-2" placeholder="MM/YY" maxlength="5">
                </div>
                <div class="col-md-3">
                    <input type="text" class="form-control mb-2" placeholder="CVC" maxlength="4">
                </div>
            </div>
        `;
    }
    
    // Check if Stripe library loaded successfully
    let stripeLoaded = false;
    let loadAttempts = 0;
    const maxLoadAttempts = 3;
    
    function attemptStripeLoad() {
        loadAttempts++;
        console.log(`Stripe load attempt ${loadAttempts}/${maxLoadAttempts}`);
        
        if (typeof Stripe !== 'undefined') {
            console.log('Stripe library loaded successfully');
            stripeLoaded = true;
            clearLoadTimeout(); // Clear the timeout
            initializeStripe();
        } else if (loadAttempts < maxLoadAttempts) {
            console.log('Stripe not loaded, retrying...');
            setTimeout(attemptStripeLoad, 1000);
        } else {
            console.error('Stripe failed to load after multiple attempts');
            showFallbackInput();
        }
    }
    
    function initializeStripe() {
        try {
            console.log('Initializing Stripe...');
            
            // Initialize Stripe
            const stripe = Stripe(document.querySelector('meta[name="stripe-key"]').content);
            const elements = stripe.elements();
            
            console.log('Stripe initialized, creating card element...');
            
            // Create card input
            const card = elements.create('card', {
                style: {
                    base: {
                        fontSize: '16px',
                        color: '#424770',
                        '::placeholder': {
                            color: '#aab7c4',
                        },
                    },
                    invalid: {
                        color: '#9e2146',
                    },
                },
            });
            
            console.log('Card element created, mounting...');
            
            // Mount the card element
            const cardElement = document.getElementById('card-element');
            const loadingElement = document.getElementById('stripe-loading');
            
            console.log('Card element found:', cardElement);
            console.log('Loading element found:', loadingElement);
            
            if (cardElement) {
                try {
                    // Remove loading message
                    if (loadingElement) {
                        loadingElement.remove();
                    }
                    
                    // Mount the Stripe card element
                    card.mount('#card-element');
                    console.log('Card element mounted successfully');
                    
                } catch (mountError) {
                    console.error('Error mounting card element:', mountError);
                    showFallbackInput();
                }
            } else {
                console.error('Card element not found in DOM');
                showFallbackInput();
            }
        
            // Handle errors in card input
            card.on('change', function(event) {
                const displayError = document.getElementById('card-errors');
                if (event.error) {
                    displayError.textContent = event.error.message;
                    console.log('Card error:', event.error.message);
                } else {
                    displayError.textContent = '';
                }
            });

            // Handle payment type changes
            document.querySelectorAll('input[name="payment_type"]').forEach(function(radio) {
                radio.addEventListener('change', function() {
                    const subscriptionFields = document.getElementById('subscription_fields');
                    if (this.value === 'weekly' || this.value === 'monthly') {
                        subscriptionFields.style.display = 'block';
                        // Make subscription fields required
                        document.getElementById('subscription_name').required = true;
                        document.getElementById('subscription_description').required = true;
                    } else {
                        subscriptionFields.style.display = 'none';
                        // Remove required from subscription fields
                        document.getElementById('subscription_name').required = false;
                        document.getElementById('subscription_description').required = false;
                    }
                });
            });
            
            // Handle form submission
            const form = document.getElementById('payment-form');
            form.addEventListener('submit', function(event) {
                event.preventDefault();
                
                console.log('Form submitted, processing payment...');
                
                // Disable the submit button to prevent multiple submissions
                const submitButton = document.getElementById('payBtn');
                submitButton.disabled = true;
                
                // Validate that all fields are filled before proceeding
                const name = document.getElementById('name').value;
                const email = document.getElementById('email').value;
                const totalAmount = document.getElementById('total_amount').value;
                const paymentType = document.querySelector('input[name="payment_type"]:checked').value;
                
                if (!name || !email || !totalAmount) {
                    alert('Please fill out all fields.');
                    submitButton.disabled = false; // Re-enable the button if fields are missing
                    return;
                }

                // Validate subscription fields if subscription is selected
                if ((paymentType === 'weekly' || paymentType === 'monthly')) {
                    const subscriptionName = document.getElementById('subscription_name').value;
                    const subscriptionDescription = document.getElementById('subscription_description').value;
                    if (!subscriptionName || !subscriptionDescription) {
                        alert('Please fill out all subscription fields.');
                        submitButton.disabled = false;
                        return;
                    }
                }
                
                console.log('Creating Stripe token...');
                
                // Call Stripe's createToken method to generate the token
                stripe.createToken(card).then(function(result) {
                    if (result.error) {
                        // Show error to the user
                        document.getElementById('card-errors').textContent = result.error.message;
                        submitButton.disabled = false; // Re-enable the button on error
                        console.log('Token creation failed:', result.error.message);
                    } else {
                        console.log('Token created successfully');
                        // Append the token to the form and submit
                        const tokenInput = document.createElement('input');
                        tokenInput.type = 'hidden';
                        tokenInput.name = 'stripeToken';
                        tokenInput.value = result.token.id;
                        form.appendChild(tokenInput);

                        // Add payment type to form
                        const paymentTypeInput = document.createElement('input');
                        paymentTypeInput.type = 'hidden';
                        paymentTypeInput.name = 'payment_type';
                        paymentTypeInput.value = paymentType;
                        form.appendChild(paymentTypeInput);
                        
                        console.log('Submitting form...');
                        // Submit the form with the token
                        form.submit();
                    }
                }).catch(function(error) {
                    console.error('Error creating token:', error);
                    document.getElementById('card-errors').textContent = 'Error creating payment token. Please try again.';
                    submitButton.disabled = false;
                });
            });
            
            console.log('Stripe initialization complete');
            
        } catch (error) {
            console.error('Error initializing Stripe:', error);
            showFallbackInput();
        }
    }
    
    // Check network connectivity to Stripe CDN
    function checkStripeCDN() {
        fetch('https://js.stripe.com/v3/', { mode: 'no-cors' })
            .then(() => {
                console.log('Stripe CDN is accessible');
                attemptStripeLoad();
            })
            .catch(() => {
                console.error('Stripe CDN not accessible');
                showFallbackInput();
            });
    }
    
    // Start the Stripe loading process with timeout
    console.log('Starting Stripe load process...');
    
    // Set a timeout in case Stripe takes too long to load
    const loadTimeout = setTimeout(() => {
        console.error('Stripe load timeout - showing fallback');
        showFallbackInput();
    }, 10000); // 10 seconds timeout
    
    checkStripeCDN();
    
    // Clear timeout if Stripe loads successfully
    function clearLoadTimeout() {
        clearTimeout(loadTimeout);
    }
});
</script>