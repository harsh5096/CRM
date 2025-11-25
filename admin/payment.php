<?php include('includes/header.php'); ?>
<!-- <div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-md-8 col-lg-6">
            <div class="card shadow-sm">
                <div style="background-color:#212529" class="card-header  text-white text-center">
                    <h4 class="mb-0">Stripe Payment</h4>
                </div>
                <div class="card-body">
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

                        <div class="mb-3">
                            <label for="card-element" class="form-label">Credit or Debit Card:</label>
                            <div id="card-element" class="form-control"></div>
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
</div> -->

<!-- Add Bootstrap CSS -->
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

<style>
/* Payment Page Styles */

.payment-container {
    min-height: calc(100vh - 120px);
    background: linear-gradient(135deg, #f7f7f7 0%, #ffffff 100%);
    display: flex
;
    justify-content: center;
    align-items: center;
    padding: 62px 20px;
}

.payment-card {
    width: 100%;
    max-width: 600px;
    background: #ffffff;
    border-radius: 15px;
    box-shadow: 0 10px 30px rgba(0, 0, 0, 0.1);
    overflow: hidden;
}

.payment-header {
    background: linear-gradient(135deg, #212529 0%, #343a40 100%);
    color: white;
    padding: 25px;
    text-align: center;
    border-bottom: 3px solid #28a745;
}

.payment-header h4 {
    margin: 0;
    font-weight: 600;
    font-size: 1.5rem;
}

.payment-body {
    padding: 30px;
}

.payment-form .form-label {
    font-weight: 600;
    color: #495057;
    margin-bottom: 8px;
    font-size: 0.95rem;
}

.payment-form .form-control {
    border: 2px solid #e9ecef;
    border-radius: 8px;
    padding: 12px 15px;
    font-size: 1rem;
    transition: all 0.3s ease;
    background: #f8f9fa;
}

.payment-form .form-control:focus {
    border-color: #28a745;
    box-shadow: 0 0 0 0.2rem rgba(40, 167, 69, 0.25);
    background: #ffffff;
}

#card-element {
    border: 2px solid #e9ecef;
    border-radius: 8px;
    padding: 12px 15px;
    background: #f8f9fa;
    min-height: 50px;
    transition: all 0.3s ease;
}

#card-element.StripeElement--focus {
    border-color: #28a745;
    box-shadow: 0 0 0 0.2rem rgba(40, 167, 69, 0.25);
    background: #ffffff;
}

#card-errors {
    font-size: 0.875rem;
    margin-top: 8px;
    padding: 8px 12px;
    border-radius: 6px;
    background: #f8d7da;
    border: 1px solid #f5c6cb;
    color: #721c24;
}

.payment-submit-btn {
    background: linear-gradient(135deg, #28a745 0%, #20c997 100%);
    border: none;
    border-radius: 10px;
    padding: 15px 30px;
    font-size: 1.1rem;
    font-weight: 600;
    color: white;
    transition: all 0.3s ease;
    box-shadow: 0 4px 15px rgba(40, 167, 69, 0.3);
}

.payment-submit-btn:hover {
    background: linear-gradient(135deg, #218838 0%, #1ea085 100%);
    transform: translateY(-2px);
    box-shadow: 0 6px 20px rgba(40, 167, 69, 0.4);
    color: white;
}

.payment-submit-btn:disabled {
    background: #6c757d;
    transform: none;
    box-shadow: none;
    cursor: not-allowed;
}

@media (max-width: 768px) {
    .payment-body {
        padding: 20px;
    }

    .payment-header {
        padding: 20px;
    }

    .payment-header h4 {
        font-size: 1.3rem;
    }

    .payment-submit-btn {
        padding: 12px 25px;
        font-size: 1rem;
    }
}

@media (max-width: 576px) {
    .payment-body {
        padding: 15px;
    }

    .payment-form .form-control {
        padding: 10px 12px;
        font-size: 0.95rem;
    }

    #card-element {
        padding: 10px 12px;
        min-height: 45px;
    }
}
</style>

<div class="payment-container">
    <div class="payment-card">
        <div class="payment-header">
            <h4 class="mb-0">Stripe Payment</h4>
        </div>
        <div class="payment-body">
            <form action="stripe_payment.php" method="POST" id="payment-form" class="payment-form">
                <div class="mb-4">
                    <label for="name" class="form-label">Name:</label>
                    <input type="text" class="form-control" id="name" name="name" placeholder="Enter Name" required>
                </div>

                <div class="mb-4">
                    <label for="email" class="form-label">Email:</label>
                    <input type="email" class="form-control" id="email" name="email" placeholder="Enter Email" required>
                </div>

                <div class="mb-4">
                    <label for="total_amount" class="form-label">Total Amount (USD):</label>
                    <input type="text" class="form-control" id="total_amount" name="total_amount" placeholder="e.g., 49.99" required>
                </div>

                <div class="mb-4">
                    <label for="card-element" class="form-label">Credit or Debit Card:</label>
                    <div id="card-element" class="form-control"></div>
                    <div id="card-errors" class="text-danger mt-2" role="alert"></div>
                </div>

                <div class="d-grid">
                    <button type="submit" id="payBtn" class="payment-submit-btn">Submit Payment</button>
                </div>
            </form>
        </div>
    </div>
</div>
<?php include('includes/footer.php'); ?>
<!-- Stripe + jQuery -->
<script src="https://js.stripe.com/v3/"></script>
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

<script>
    const stripe = Stripe('YOUR_STRIPE_PUBLISHABLE_KEY_HERE');
    const elements = stripe.elements();
    const card = elements.create('card');
    card.mount('#card-element');

    card.on('change', function(event) {
        const displayError = document.getElementById('card-errors');
        displayError.textContent = event.error ? event.error.message : '';
    });

    const form = document.getElementById('payment-form');
    form.addEventListener('submit', function(event) {
        event.preventDefault();
        const submitButton = document.getElementById('payBtn');
        submitButton.disabled = true;

        const name = document.getElementById('name').value;
        const email = document.getElementById('email').value;
        const totalAmount = document.getElementById('total_amount').value;

        if (!name || !email || !totalAmount) {
            alert('Please fill out all fields.');
            submitButton.disabled = false;
            return;
        }

        stripe.createToken(card).then(function(result) {
            if (result.error) {
                document.getElementById('card-errors').textContent = result.error.message;
                submitButton.disabled = false;
            } else {
                const tokenInput = document.createElement('input');
                tokenInput.type = 'hidden';
                tokenInput.name = 'stripeToken';
                tokenInput.value = result.token.id;
                form.appendChild(tokenInput);
                form.submit();
            }
        });
    });
</script>



