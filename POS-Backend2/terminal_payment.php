<?php include('user/includes1/header.php'); ?>

<script src="https://js.stripe.com/terminal/v1/"></script>

<div class="terminal-container">
    <h2>Stripe Terminal Payment</h2>
    <button id="connectReader" class="btn1">Connect Reader</button>
    <input type="text" id="amount" placeholder="Amount in CAD" class="input-field">
    <button id="startPayment" class="btn1">Start Payment</button>
</div>

<!-- ✅ Styling -->
<style>
    body {
        font-family: Arial, sans-serif;
        background: #f4f6f9;
        margin: 0;
    }

    .terminal-container {
        max-width: 400px;
        margin: 112px auto;
        background: #fff;
        padding: 30px;
        border-radius: 10px;
        box-shadow: 0 0 15px rgba(0, 0, 0, 0.1);
        text-align: center;
    }

    h2 {
        margin-bottom: 25px;
        color: #2c3e50;
    }

    .input-field {
        width: 100%;
        padding: 12px;
        margin: 20px 0;
        border: 1px solid #ccc;
        border-radius: 6px;
        font-size: 16px;
    }

    .btn1 {
        background-color: #2ecc71;
        color: white;
        padding: 12px 20px;
        border: none;
        border-radius: 6px;
        cursor: pointer;
        font-size: 16px;
        margin: 10px 0;
        width: 100%;
    }

    .btn1:hover {
        background-color: #27ae60;
    }
</style>

<script>
    const terminal = StripeTerminal.create({
        onFetchConnectionToken: async () => {
            const res = await fetch('terminal_connection_token.php', {
                method: 'POST'
            });
            const data = await res.json();
            return data.secret;
        },
        onUnexpectedReaderDisconnect: () => {
            alert('Reader disconnected!');
        }
    });

    document.getElementById('connectReader').addEventListener('click', async () => {
        const discoverResult = await terminal.discoverReaders();
        if (discoverResult.error) {
            alert(discoverResult.error.message);
            return;
        }
        if (discoverResult.discoveredReaders.length === 0) {
            alert('No readers found.');
            return;
        }
        const selectedReader = discoverResult.discoveredReaders[0];
        const connectResult = await terminal.connectReader(selectedReader);
        if (connectResult.error) {
            alert(connectResult.error.message);
        } else {
            alert(`Connected to ${selectedReader.label}`);
        }
    });

    document.getElementById('startPayment').addEventListener('click', async () => {
        const amountCAD = document.getElementById('amount').value;
        if (!amountCAD || amountCAD <= 0) {
            alert('Enter valid amount.');
            return;
        }

        const res = await fetch('create_terminal_payment_intent.php', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/x-www-form-urlencoded'
            },
            body: `amount=${amountCAD * 100}`
        });
        const {
            client_secret
        } = await res.json();

        const paymentIntent = await terminal.collectPaymentMethod(client_secret);
        if (paymentIntent.error) {
            alert(paymentIntent.error.message);
            return;
        }
        const confirmResult = await terminal.processPayment(paymentIntent.paymentIntent);
        if (confirmResult.error) {
            alert(confirmResult.error.message);
        } else {
            alert('Payment Successful!');
            // TODO: Call PHP script to mark order as paid in database
        }
    });
</script>