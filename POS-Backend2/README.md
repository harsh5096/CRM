# POS Backend System - Complete Setup Guide

A comprehensive PHP-based Point of Sale (POS) and Customer Relationship Management (CRM) backend system with Stripe payment integration, inventory management, subscription handling, and multi-user support.

## 📋 Table of Contents

- [Features](#features)
- [System Requirements](#system-requirements)
- [Installation](#installation)
- [Configuration](#configuration)
- [Database Setup](#database-setup)
- [Directory Structure](#directory-structure)
- [API Documentation](#api-documentation)
- [Security & Environment Variables](#security--environment-variables)
- [Payment Integration (Stripe)](#payment-integration-stripe)
- [Subscription Management](#subscription-management)
- [Troubleshooting](#troubleshooting)
- [Support](#support)

---

## ✨ Features

### Core POS Features
- **Point of Sale System**: Complete retail transaction management
- **Inventory Management**: Real-time stock tracking and low-stock alerts
- **Product Management**: Create, edit, and delete products with categories
- **Order Management**: View, process, and print orders
- **Vendor Management**: Manage multiple vendors and vendor orders

### CRM Features
- **Customer Management**: Complete customer profiles and history
- **Admin Dashboard**: Comprehensive analytics and reporting
- **Staff Management**: Multi-user support with role-based access
- **Reporting**: Daily, monthly, and top-selling product reports
- **Pending Bills**: Track and manage outstanding payments

### Payment & Subscription
- **Stripe Integration**: Secure payment processing
- **Terminal Payments**: Stripe Terminal integration for in-person payments
- **Subscription Management**: Recurring billing and subscription management
- **Payment Webhooks**: Automated event handling for payment updates
- **Auto-charging**: Automatic subscription renewal

### Additional Features
- **Chat Application**: Built-in messaging system
- **Barcode Generation**: Product barcode creation and scanning
- **Multi-location Support**: Warehouse and retail location management
- **Low Stock Notifications**: Automatic alerts for low inventory levels
- **Location Services**: Integration with Google Maps API

---

## 🖥️ System Requirements

### Server Requirements
- **PHP**: 7.4 or higher
- **MySQL/MariaDB**: 5.7 or higher
- **Apache**: 2.4+ (with mod_rewrite enabled) or Nginx
- **Composer**: 2.0 or higher

### Client Requirements
- **Browser**: Modern browser (Chrome, Firefox, Safari, Edge)
- **Internet Connection**: Required for Stripe payment processing

### Local Development Setup (Recommended)
- **XAMPP**: 8.0 or higher (includes Apache, PHP, MySQL)
- **Git**: For version control

---

## 🚀 Installation

### Step 1: Clone the Repository

```bash
# Navigate to your web server directory
cd C:\xampp\htdocs  # For Windows XAMPP
# or
cd /var/www/html    # For Linux
# or
cd /Applications/XAMPP/htdocs  # For macOS

# Clone the repository
git clone https://github.com/harsh5096/crm.git
cd crm
```

### Step 2: Install PHP Dependencies

```bash
# Navigate to the POS-Backend2 directory
cd POS-Backend2

# Install Composer dependencies
composer install
```

**Dependencies installed:**
- `stripe/stripe-php` - Stripe payment processing
- `phpmailer/phpmailer` - Email functionality
- `vlucas/phpdotenv` - Environment variable management

### Step 3: Set Up Environment Variables

```bash
# Copy the example environment file
cp .env.example .env
```

Then edit the `.env` file with your configuration:

```bash
# Stripe API Keys (get from https://dashboard.stripe.com/apikeys)
STRIPE_SECRET_KEY=sk_test_your_secret_key_here
STRIPE_PUBLISHABLE_KEY=pk_test_your_publishable_key_here

# Database Configuration
DB_HOST=localhost
DB_USER=root
DB_PASSWORD=
DB_NAME=pos_system_php

# Email Configuration (optional)
MAIL_HOST=smtp.gmail.com
MAIL_PORT=587
MAIL_USER=your-email@gmail.com
MAIL_PASSWORD=your-app-password

# Environment
APP_ENV=development
```

### Step 4: Create Database

```bash
# Open MySQL/MariaDB client
mysql -u root -p

# Create the database
CREATE DATABASE pos_system_php;
USE pos_system_php;

# Exit MySQL
exit;
```

### Step 5: Import Database Schema

```bash
# Import the SQL file
mysql -u root -p pos_system_php < create_subscription_tables.sql
```

### Step 6: Configure PHP Environment

Edit `config/dbcon.php` to match your database credentials:

```php
<?php
define('DB_SERVER', "localhost");
define('DB_USERNAME', "root");
define('DB_PASSWORD', "");
define('DB_DATABASE', "pos_system_php");

$conn = mysqli_connect(DB_SERVER, DB_USERNAME, DB_PASSWORD, DB_DATABASE);

if (!$conn) {
    die("Connection Failed: " . mysqli_connect_error());
}
?>
```

---

## ⚙️ Configuration

### Database Configuration

Edit `config/dbcon.php`:

```php
define('DB_SERVER', 'your-database-host');
define('DB_USERNAME', 'your-database-user');
define('DB_PASSWORD', 'your-database-password');
define('DB_DATABASE', 'pos_system_php');
```

### Stripe Configuration

1. **Get API Keys**:
   - Go to [Stripe Dashboard](https://dashboard.stripe.com/apikeys)
   - Copy your Secret Key (sk_test_...) and Publishable Key (pk_test_...)

2. **Update `.env` file**:
   ```
   STRIPE_SECRET_KEY=sk_test_your_key_here
   STRIPE_PUBLISHABLE_KEY=pk_test_your_key_here
   ```

3. **Configure Webhook Endpoint**:
   - Go to [Stripe Webhooks](https://dashboard.stripe.com/webhooks)
   - Add endpoint: `https://yourdomain.com/POS-Backend2/stripe_webhook.php`
   - Subscribe to: `customer.subscription.updated`, `customer.subscription.deleted`, `invoice.payment_succeeded`

### PHP Configuration

Edit `php.ini` (in XAMPP):

```ini
; Increase upload size
upload_max_filesize = 50M
post_max_size = 50M

; Set timezone
date.timezone = "UTC"

; Enable error reporting (development only)
display_errors = 1
error_reporting = E_ALL
```

---

## 📊 Database Setup

### Initial Tables Created

The system automatically creates these tables:

1. **Users & Authentication**
   - `users` - Admin users
   - `staff` - Staff members
   - `customers` - Customer information

2. **Products & Inventory**
   - `products` - Product catalog
   - `categories` - Product categories
   - `inventory` - Stock levels

3. **Orders & Sales**
   - `orders` - Order records
   - `order_items` - Individual order items
   - `vendors` - Vendor information
   - `vendor_orders` - Orders from vendors

4. **Payments & Subscriptions**
   - `payments` - Payment records
   - `subscriptions` - Customer subscriptions
   - `billing_cycles` - Subscription billing information

5. **Reports**
   - `daily_reports` - Daily sales summary
   - `monthly_reports` - Monthly sales summary

### Importing Additional Tables

If you have additional SQL files, import them:

```bash
mysql -u root -p pos_system_php < filename.sql
```

---

## 📁 Directory Structure

```
POS-Backend2/
├── admin/                          # Admin panel files
│   ├── admin-login.php
│   ├── authentication.php
│   ├── admins-create.php
│   ├── customers.php
│   ├── products.php
│   ├── orders.php
│   ├── payment.php
│   └── ...
├── warehouse/                      # Warehouse management
│   ├── stripe_payment.php
│   ├── orders.php
│   ├── products.php
│   └── ...
├── user/                           # Customer-facing pages
│   └── ... customer pages
├── config/
│   ├── dbcon.php                   # Database connection
│   └── function.php                # Common functions
├── css/                            # Stylesheets
├── img/                            # Images & assets
├── vendor/                         # Composer dependencies
├── stripe-php/                     # Stripe PHP library
├── chat-app/                       # Chat messaging system
├── landingpagejs/                  # Landing page scripts
├── assets/                         # Additional assets
├── .env                            # Environment variables (create from .env.example)
├── .env.example                    # Environment template
├── .gitignore                      # Git ignore file
├── index.php                       # Main landing page
├── login-code.php                  # User login logic
├── staff-login.php                 # Staff login
├── admin-login.php                 # Admin login
├── authentication.php              # Auth middleware
├── composer.json                   # PHP dependencies
├── stripe_webhook.php              # Stripe webhook handler
└── cronjob.php                     # Scheduled tasks
```

---

## 🔌 API Documentation

### Authentication Endpoints

#### Admin Login
```
POST /admin-login.php
Parameters:
  - email: string
  - password: string
Response: JSON with auth token and user info
```

#### Staff Login
```
POST /staff-login.php
Parameters:
  - email: string
  - password: string
Response: JSON with auth token and user info
```

### Product Endpoints

#### Get All Products
```
GET /products.php
Response: JSON array of products
```

#### Create Product
```
POST /products-create.php
Parameters:
  - name: string
  - description: string
  - price: float
  - quantity: integer
  - category_id: integer
Response: JSON with product ID
```

#### Update Product
```
POST /products-edit.php?id=<product_id>
Parameters: Same as create
Response: JSON success/error message
```

#### Delete Product
```
POST /products-delete.php?id=<product_id>
Response: JSON success/error message
```

### Order Endpoints

#### Get All Orders
```
GET /orders.php
Response: JSON array of orders
```

#### Create Order
```
POST /orders-create.php
Parameters:
  - customer_id: integer
  - items: array of {product_id, quantity, price}
  - total_amount: float
Response: JSON with order ID
```

#### Get Order Details
```
GET /orders-view.php?id=<order_id>
Response: JSON order details with items
```

### Payment Endpoints

#### Create Payment Intent
```
POST /stripe_payment.php
Parameters:
  - amount: integer (in cents)
  - currency: string (default: usd)
  - customer_id: integer
Response: JSON with payment intent client secret
```

#### Terminal Payment
```
POST /terminal_payment.php
Parameters:
  - amount: integer
  - description: string
Response: JSON with terminal connection token
```

### Subscription Endpoints

#### Create Subscription
```
POST /subscription_management.php
Parameters:
  - customer_id: integer
  - plan_id: string
  - payment_method_id: string
Response: JSON with subscription details
```

#### Get Subscription Details
```
GET /get_subscription_details.php?subscription_id=<id>
Response: JSON subscription information
```

#### Cancel Subscription
```
POST /cancel_subscription.php
Parameters:
  - subscription_id: string
Response: JSON success/error message
```

---

## 🔐 Security & Environment Variables

### Important Security Practices

1. **Never commit `.env` file to Git**
   ```bash
   # Already in .gitignore
   .env
   ```

2. **Use Strong Passwords**
   - Database: Set a strong password for MySQL root user
   - Admin: Use complex passwords with uppercase, lowercase, numbers, and symbols

3. **HTTPS in Production**
   ```bash
   # Update config for HTTPS
   # In your web server configuration
   RewriteEngine On
   RewriteCond %{HTTPS} off
   RewriteRule ^(.*)$ https://%{HTTP_HOST}%{REQUEST_URI} [L,R=301]
   ```

4. **API Key Management**
   - Store all API keys in `.env` file
   - Never hardcode secrets in PHP files
   - Rotate keys regularly
   - Use different keys for test and production

5. **Database Security**
   ```bash
   # Create a database user with limited permissions
   CREATE USER 'pos_user'@'localhost' IDENTIFIED BY 'strong_password';
   GRANT SELECT, INSERT, UPDATE, DELETE ON pos_system_php.* TO 'pos_user'@'localhost';
   FLUSH PRIVILEGES;
   ```

### Environment Variables Reference

```bash
# Stripe Test Keys
STRIPE_SECRET_KEY=sk_test_...
STRIPE_PUBLISHABLE_KEY=pk_test_...

# Stripe Alternative Keys (if needed)
STRIPE_SECRET_KEY0=sk_test_...
STRIPE_SECRET_KEY1=sk_test_...
STRIPE_SECRET_KEY3=sk_test_...
STRIPE_PUBLISHABLE_KEY3=pk_test_...

# Database
DB_HOST=localhost
DB_USER=root
DB_PASSWORD=your_password
DB_NAME=pos_system_php

# Application
APP_ENV=development
APP_DEBUG=true
APP_URL=http://localhost/crm/POS-Backend2

# Email (Optional)
MAIL_DRIVER=smtp
MAIL_HOST=smtp.gmail.com
MAIL_PORT=587
MAIL_USERNAME=your-email@gmail.com
MAIL_PASSWORD=app-specific-password
MAIL_FROM=noreply@yourapp.com
```

---

## 💳 Payment Integration (Stripe)

### Setup Stripe Account

1. **Create Stripe Account**
   - Visit [Stripe.com](https://stripe.com)
   - Sign up for a new account
   - Complete identity verification

2. **Get API Keys**
   - Navigate to [Dashboard → API Keys](https://dashboard.stripe.com/apikeys)
   - Copy Test Publishable Key and Test Secret Key

3. **Add to Environment**
   ```bash
   STRIPE_SECRET_KEY=sk_test_51RGNdD06lidutwx8...
   STRIPE_PUBLISHABLE_KEY=pk_test_51RGNdD06lidutwx81...
   ```

### Webhook Configuration

1. **Create Webhook Endpoint**
   - Go to [Webhooks Dashboard](https://dashboard.stripe.com/webhooks)
   - Click "Add Endpoint"
   - Enter: `https://yourdomain.com/POS-Backend2/stripe_webhook.php`

2. **Subscribe to Events**
   - `charge.succeeded`
   - `charge.failed`
   - `customer.subscription.updated`
   - `customer.subscription.deleted`
   - `invoice.payment_succeeded`
   - `invoice.payment_failed`

3. **Test Webhook**
   ```bash
   # Use Stripe CLI for local testing
   stripe listen --forward-to localhost/POS-Backend2/stripe_webhook.php
   ```

### Payment Flow

```
Customer → Payment Form → Stripe JavaScript → Payment Intent → Backend Processing → Webhook
```

### Code Example: Process Payment

```php
<?php
require 'vendor/autoload.php';

\Stripe\Stripe::setApiKey(getenv('STRIPE_SECRET_KEY'));

try {
    $paymentIntent = \Stripe\PaymentIntent::create([
        'amount' => 1000, // $10.00 in cents
        'currency' => 'usd',
        'payment_method_types' => ['card'],
    ]);
    
    echo json_encode(['clientSecret' => $paymentIntent->client_secret]);
} catch(\Stripe\Exception\ApiErrorException $e) {
    echo json_encode(['error' => $e->getMessage()]);
}
?>
```

---

## 📱 Subscription Management

### Subscription Flow

1. **Create Customer**
2. **Add Payment Method**
3. **Create Subscription**
4. **Handle Webhook Events**

### Example: Create Subscription

```php
<?php
\Stripe\Stripe::setApiKey(getenv('STRIPE_SECRET_KEY'));

$subscription = \Stripe\Subscription::create([
    'customer' => $stripeCustomerId,
    'items' => [
        [
            'price' => $priceId,
        ],
    ],
]);

echo $subscription->id; // Save this for future reference
?>
```

### Auto-Charging Setup

The system includes automatic subscription renewal:

1. **Cronjob Configuration**
   - Edit `cronjob.bat` (Windows) or `cronjob.sh` (Linux)
   - Set to run every day at a specific time

2. **Webhook Handling**
   - `stripe_webhook.php` handles `invoice.payment_succeeded` events
   - Updates subscription status automatically

---

## 🐛 Troubleshooting

### Common Issues & Solutions

#### 1. "Connection Failed: No such file or directory"
```
Cause: MySQL server not running
Solution: 
- Windows: Start XAMPP and click "Start" for MySQL
- Linux: sudo systemctl start mysql
- macOS: brew services start mysql-community-server
```

#### 2. "Call to undefined function mysqli_connect()"
```
Cause: MySQLi extension not enabled
Solution:
- Edit php.ini
- Uncomment: extension=mysqli
- Restart Apache
```

#### 3. Stripe API Key Errors
```
Error: "Invalid API Key provided"
Solution:
1. Verify .env file has correct keys
2. Check keys are from same Stripe account
3. Ensure API keys are not expired
4. Try with fresh API keys from dashboard
```

#### 4. Webhook Not Receiving Events
```
Cause: Incorrect endpoint URL or firewall blocking
Solution:
1. Verify endpoint URL is publicly accessible
2. Check firewall allows HTTPS on port 443
3. Test with Stripe CLI: stripe listen
4. Review webhook logs in Stripe Dashboard
```

#### 5. File Upload Issues
```
Error: "413 Payload Too Large"
Solution:
Edit php.ini:
  upload_max_filesize = 50M
  post_max_size = 50M
Restart Apache
```

#### 6. Composer Dependencies Missing
```
Error: "Class not found: Stripe"
Solution:
cd POS-Backend2
composer install
composer dump-autoload
```

#### 7. Session Issues (Logout Problems)
```
Cause: Session configuration
Solution:
1. Verify session.save_path is writable
2. Check session.gc_maxlifetime (default: 1440)
3. Clear browser cookies and restart
```

### Debug Mode

Enable detailed error logging:

```php
<?php
// Add to config/dbcon.php for debugging
define('DEBUG', true);

if (DEBUG) {
    error_reporting(E_ALL);
    ini_set('display_errors', 1);
    ini_set('log_errors', 1);
    ini_set('error_log', __DIR__ . '/logs/errors.log');
}
?>
```

### Check Log Files

```bash
# View application logs
tail -f POS-Backend2/log.txt
tail -f POS-Backend2/charge_log.txt
tail -f POS-Backend2/form_submission_log.txt

# View PHP errors
tail -f /var/log/apache2/error.log  # Linux
tail -f C:/xampp/apache/logs/error.log  # Windows
```

---

## 🔄 Deployment

### Production Deployment Checklist

- [ ] Change `APP_ENV` to `production`
- [ ] Set `STRIPE_SECRET_KEY` and `STRIPE_PUBLISHABLE_KEY` to live keys
- [ ] Enable HTTPS (SSL/TLS certificate)
- [ ] Set strong database password
- [ ] Configure backup strategy
- [ ] Set up monitoring and alerts
- [ ] Configure proper file permissions (644 for files, 755 for directories)
- [ ] Disable `display_errors` in production
- [ ] Set up log rotation
- [ ] Configure CDN for static assets
- [ ] Test all payment flows thoroughly
- [ ] Set up email notifications

### Environment File for Production

```bash
# .env (production)
APP_ENV=production
APP_DEBUG=false
APP_URL=https://yourdomain.com

STRIPE_SECRET_KEY=sk_live_your_live_key
STRIPE_PUBLISHABLE_KEY=pk_live_your_live_key

DB_HOST=secure-db-host
DB_USER=limited-db-user
DB_PASSWORD=very-strong-password
DB_NAME=pos_system_php
```

---

## 📞 Support

### Getting Help

1. **Check Documentation**
   - See `SUBSCRIPTION_SETUP_README.md` for subscription details
   - Review inline PHP comments in code files

2. **Contact Information**
   - **Email**: support@example.com
   - **Issues**: Report on GitHub Issues page
   - **Chat**: Use built-in chat-app module

3. **Stripe Support**
   - [Stripe Documentation](https://stripe.com/docs)
   - [Stripe API Reference](https://stripe.com/docs/api)
   - [Stripe Support Portal](https://support.stripe.com)

---

## 📄 License

This project is private. All rights reserved.

---

## 👥 Contributors

- **Lead Developer**: Harsh
- **Repository**: [github.com/harsh5096/crm](https://github.com/harsh5096/crm)
- **Branch**: crm1_dev (development), main (production)

---

## 🔄 Version History

### v1.0.0 (Current)
- ✅ Complete POS system
- ✅ Stripe payment integration
- ✅ Subscription management
- ✅ Multi-user support
- ✅ Inventory management
- ✅ Reporting system
- ✅ Chat application

---

## 📝 Additional Resources

- [PHP Official Documentation](https://www.php.net/docs.php)
- [MySQL Documentation](https://dev.mysql.com/doc/)
- [Stripe Developer Docs](https://stripe.com/docs/development)
- [Apache Configuration Guide](https://httpd.apache.org/docs/)
- [XAMPP Setup Guide](https://www.apachefriends.org/index.html)

---

**Last Updated**: November 25, 2025
**Status**: Active Development (crm1_dev branch)
