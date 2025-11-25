<?php
// API endpoint to get subscription details
header('Content-Type: application/json');

include('./config/dbcon.php');

if (!isset($_GET['subscription_id'])) {
    echo json_encode(['success' => false, 'message' => 'Subscription ID is required']);
    exit;
}

$subscription_id = $_GET['subscription_id'];

// Get subscription details
$sql = "SELECT * FROM subscriptions WHERE subscription_id = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("s", $subscription_id);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows === 0) {
    echo json_encode(['success' => false, 'message' => 'Subscription not found']);
    exit;
}

$subscription = $result->fetch_assoc();

// Get payment history
$sql = "SELECT * FROM subscription_payments WHERE subscription_id = ? ORDER BY billing_date DESC LIMIT 10";
$stmt = $conn->prepare($sql);
$stmt->bind_param("s", $subscription_id);
$stmt->execute();
$payments_result = $stmt->get_result();

$payments = [];
while ($row = $payments_result->fetch_assoc()) {
    $payments[] = $row;
}

// Generate HTML for modal
$html = '
<div class="row">
    <div class="col-md-6">
        <h6 class="fw-bold">Subscription Information</h6>
        <table class="table table-sm">
            <tr>
                <td><strong>Plan Name:</strong></td>
                <td>' . htmlspecialchars($subscription['subscription_name']) . '</td>
            </tr>
            <tr>
                <td><strong>Description:</strong></td>
                <td>' . htmlspecialchars($subscription['subscription_description']) . '</td>
            </tr>
            <tr>
                <td><strong>Amount:</strong></td>
                <td>$' . number_format($subscription['total_amount'], 2) . '</td>
            </tr>
            <tr>
                <td><strong>Billing Cycle:</strong></td>
                <td>' . ucfirst($subscription['interval']) . '</td>
            </tr>
            <tr>
                <td><strong>Status:</strong></td>
                <td><span class="badge bg-success">' . ucfirst($subscription['status']) . '</span></td>
            </tr>
            <tr>
                <td><strong>Created:</strong></td>
                <td>' . date('M j, Y', strtotime($subscription['added_date'])) . '</td>
            </tr>
            <tr>
                <td><strong>Next Billing:</strong></td>
                <td>' . ($subscription['next_billing_date'] ? date('M j, Y', strtotime($subscription['next_billing_date'])) : 'N/A') . '</td>
            </tr>
        </table>
    </div>
    <div class="col-md-6">
        <h6 class="fw-bold">Payment History</h6>';

if (empty($payments)) {
    $html .= '<p class="text-muted">No payment history available</p>';
} else {
    $html .= '<div class="table-responsive">
        <table class="table table-sm">
            <thead>
                <tr>
                    <th>Date</th>
                    <th>Amount</th>
                    <th>Status</th>
                </tr>
            </thead>
            <tbody>';
    
    foreach ($payments as $payment) {
        $status_class = $payment['status'] === 'succeeded' ? 'bg-success' : 'bg-danger';
        $html .= '<tr>
            <td>' . date('M j, Y', strtotime($payment['billing_date'])) . '</td>
            <td>$' . number_format($payment['amount'], 2) . '</td>
            <td><span class="badge ' . $status_class . '">' . ucfirst($payment['status']) . '</span></td>
        </tr>';
    }
    
    $html .= '</tbody></table></div>';
}

$html .= '</div></div>';

echo json_encode([
    'success' => true,
    'html' => $html,
    'subscription' => $subscription
]);
?>


