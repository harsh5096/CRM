# Stripe Recurring Payment System Setup

This system adds weekly and monthly subscription capabilities to your existing Stripe payment integration.

## Features Added

- **Payment Type Selection**: Choose between one-time payment, weekly subscription, or monthly subscription
- **Subscription Management**: View and manage active subscriptions
- **Webhook Handling**: Automatic processing of Stripe subscription events
- **Payment History**: Track all subscription payments
- **Subscription Cancellation**: Cancel subscriptions through the interface

## Setup Instructions

### 1. Database Setup

Run the SQL script to create the necessary tables:

```sql
-- Execute the contents of create_subscription_tables.sql
-- This will create:
-- - subscriptions table
-- - subscription_events table  
-- - subscription_payments table
-- - Update existing stripe_payment table
```

### 2. Stripe Dashboard Configuration

#### Webhook Setup
1. Go to your Stripe Dashboard → Developers → Webhooks
2. Add endpoint: `https://yourdomain.com/stripe_webhook.php`
3. Select these events:
   - `customer.subscription.created`
   - `customer.subscription.updated`
   - `customer.subscription.deleted`
   - `invoice.payment_succeeded`
   - `invoice.payment_failed`
   - `customer.subscription.trial_will_end`
4. Copy the webhook secret and update `stripe_webhook.php`:
   ```php
   $endpoint_secret = 'whsec_your_actual_webhook_secret_here';
   ```

#### API Keys
Ensure your Stripe API keys are correctly set in:
- `payment.php` (public key)
- `stripe_payment.php` (secret key)
- `stripe_webhook.php` (secret key)

### 3. File Updates

The following files have been modified/created:

#### Modified Files
- `payment.php` - Added subscription options and form fields
- `stripe_payment.php` - Enhanced to handle both instant and subscription payments

#### New Files
- `stripe_webhook.php` - Webhook handler for subscription events
- `subscription_management.php` - Subscription management interface
- `get_subscription_details.php` - API endpoint for subscription details
- `cancel_subscription.php` - API endpoint for subscription cancellation
- `create_subscription_tables.sql` - Database setup script

### 4. Testing

#### Test Cards for Subscriptions
Use these Stripe test cards:
- **Success**: 4242 4242 4242 4242
- **Decline**: 4000 0000 0000 0002
- **Requires Authentication**: 4000 0025 0000 3155

#### Test Scenarios
1. **One-time Payment**: Select "One-time Payment" and complete checkout
2. **Weekly Subscription**: Select "Weekly Subscription", fill details, complete checkout
3. **Monthly Subscription**: Select "Monthly Subscription", fill details, complete checkout
4. **Subscription Management**: Visit `subscription_management.php` to view subscriptions
5. **Webhook Testing**: Use Stripe CLI to test webhook events locally

### 5. Security Considerations

- **HTTPS Required**: Webhooks must be served over HTTPS
- **Webhook Verification**: Always verify webhook signatures
- **API Key Security**: Keep secret keys secure and never expose them in client-side code
- **Input Validation**: All user inputs are validated and sanitized

### 6. Customization Options

#### Subscription Plans
You can modify the subscription options in `payment.php`:
```php
<div class="form-check">
    <input class="form-check-input" type="radio" name="payment_type" id="custom_plan" value="custom">
    <label class="form-check-label" for="custom_plan">
        Custom Plan
    </label>
</div>
```

#### Billing Intervals
Modify the interval logic in `stripe_payment.php`:
```php
'interval' => $payment_type === 'weekly' ? 'week' : 
              ($payment_type === 'monthly' ? 'month' : 'year')
```

#### Email Notifications
Implement email notifications in `stripe_webhook.php`:
```php
function sendSubscriptionNotification($subscription, $event_type) {
    // Send email notification logic here
}
```

### 7. Troubleshooting

#### Common Issues

1. **Webhook Not Receiving Events**
   - Check webhook endpoint URL is accessible
   - Verify webhook secret is correct
   - Ensure HTTPS is enabled

2. **Subscription Creation Fails**
   - Check Stripe API keys
   - Verify customer creation succeeds
   - Check Stripe dashboard for error logs

3. **Database Errors**
   - Ensure all tables are created
   - Check database connection
   - Verify table structure matches code

#### Debug Logs
Check these log files for debugging:
- `charge_log.txt` - Payment processing logs
- `form_submission_log.txt` - Form submission data
- `low_stock_log.txt` - System logs

### 8. Production Deployment

Before going live:
1. Switch to live Stripe API keys
2. Update webhook endpoint to production URL
3. Test all subscription flows with live mode
4. Monitor webhook delivery and processing
5. Set up proper error monitoring and logging

### 9. Support

For issues or questions:
1. Check Stripe documentation for subscription API
2. Review webhook logs in Stripe dashboard
3. Check PHP error logs for application errors
4. Verify database connectivity and table structure

## File Structure

```
├── payment.php (modified)
├── stripe_payment.php (modified)
├── stripe_webhook.php (new)
├── subscription_management.php (new)
├── get_subscription_details.php (new)
├── cancel_subscription.php (new)
├── create_subscription_tables.sql (new)
└── SUBSCRIPTION_SETUP_README.md (this file)
```

## API Endpoints

- `POST /stripe_payment.php` - Process payments and create subscriptions
- `GET /subscription_management.php` - View subscription management interface
- `GET /get_subscription_details.php` - Get subscription details (AJAX)
- `POST /cancel_subscription.php` - Cancel subscription (AJAX)
- `POST /stripe_webhook.php` - Stripe webhook endpoint

This system provides a complete recurring payment solution that integrates seamlessly with your existing Stripe setup.


