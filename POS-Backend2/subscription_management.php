<?php include('user/includes1/header.php'); ?>

<?php
// Include database connection
include('./config/dbcon.php');

// Get user's subscriptions (assuming user is logged in and we have their email)
$user_email = $_SESSION['user_email'] ?? $_GET['email'] ?? '';
$subscriptions = [];

if ($user_email) {
    $sql = "SELECT * FROM subscriptions WHERE email = ? ORDER BY added_date DESC";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("s", $user_email);
    $stmt->execute();
    $result = $stmt->get_result();
    
    while ($row = $result->fetch_assoc()) {
        $subscriptions[] = $row;
    }
}
?>

<div class="container py-5">
    <div class="row">
        <div class="col-12">
            <div class="card shadow-sm">
                <div style="background-color:#4353B7" class="card-header text-white">
                    <h4 class="mb-0">Subscription Management</h4>
                </div>
                <div class="card-body">
                    <?php if (empty($subscriptions)): ?>
                        <div class="text-center py-4">
                            <h5 class="text-muted">No subscriptions found</h5>
                            <p class="text-muted">You don't have any active subscriptions.</p>
                            <a href="payment.php" class="btn btn-primary">Create New Subscription</a>
                        </div>
                    <?php else: ?>
                        <div class="table-responsive">
                            <table class="table table-hover">
                                <thead class="table-light">
                                    <tr>
                                        <th>Plan Name</th>
                                        <th>Description</th>
                                        <th>Amount</th>
                                        <th>Billing Cycle</th>
                                        <th>Status</th>
                                        <th>Next Billing</th>
                                        <th>Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach ($subscriptions as $subscription): ?>
                                        <tr>
                                            <td>
                                                <strong><?php echo htmlspecialchars($subscription['subscription_name']); ?></strong>
                                            </td>
                                            <td>
                                                <?php echo htmlspecialchars($subscription['subscription_description']); ?>
                                            </td>
                                            <td>
                                                <span class="badge bg-success">
                                                    $<?php echo number_format($subscription['total_amount'], 2); ?>
                                                </span>
                                            </td>
                                            <td>
                                                <span class="badge bg-info">
                                                    <?php echo ucfirst($subscription['interval']); ?>
                                                </span>
                                            </td>
                                            <td>
                                                <?php
                                                $status_class = 'bg-secondary';
                                                switch ($subscription['status']) {
                                                    case 'active':
                                                        $status_class = 'bg-success';
                                                        break;
                                                    case 'past_due':
                                                        $status_class = 'bg-warning';
                                                        break;
                                                    case 'cancelled':
                                                        $status_class = 'bg-danger';
                                                        break;
                                                    case 'incomplete':
                                                        $status_class = 'bg-info';
                                                        break;
                                                }
                                                ?>
                                                <span class="badge <?php echo $status_class; ?>">
                                                    <?php echo ucfirst($subscription['status']); ?>
                                                </span>
                                            </td>
                                            <td>
                                                <?php 
                                                if ($subscription['next_billing_date']) {
                                                    echo date('M j, Y', strtotime($subscription['next_billing_date']));
                                                } else {
                                                    echo 'N/A';
                                                }
                                                ?>
                                            </td>
                                            <td>
                                                <div class="btn-group" role="group">
                                                    <?php if ($subscription['status'] === 'active'): ?>
                                                        <button type="button" class="btn btn-sm btn-outline-warning" 
                                                                onclick="cancelSubscription('<?php echo $subscription['subscription_id']; ?>')">
                                                            Cancel
                                                        </button>
                                                    <?php endif; ?>
                                                    <button type="button" class="btn btn-sm btn-outline-info" 
                                                            onclick="viewSubscriptionDetails('<?php echo $subscription['subscription_id']; ?>')">
                                                        Details
                                                    </button>
                                                </div>
                                            </td>
                                        </tr>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>
                        </div>
                        
                        <div class="mt-3">
                            <a href="payment.php" class="btn btn-primary">Create New Subscription</a>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Subscription Details Modal -->
<div class="modal fade" id="subscriptionDetailsModal" tabindex="-1" aria-labelledby="subscriptionDetailsModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="subscriptionDetailsModalLabel">Subscription Details</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body" id="subscriptionDetailsContent">
                <!-- Content will be loaded here -->
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
            </div>
        </div>
    </div>
</div>

<script>
function viewSubscriptionDetails(subscriptionId) {
    // Load subscription details via AJAX
    fetch(`get_subscription_details.php?subscription_id=${subscriptionId}`)
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                document.getElementById('subscriptionDetailsContent').innerHTML = data.html;
                new bootstrap.Modal(document.getElementById('subscriptionDetailsModal')).show();
            } else {
                alert('Error loading subscription details: ' + data.message);
            }
        })
        .catch(error => {
            console.error('Error:', error);
            alert('Error loading subscription details');
        });
}

function cancelSubscription(subscriptionId) {
    if (confirm('Are you sure you want to cancel this subscription? This action cannot be undone.')) {
        fetch('cancel_subscription.php', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
            },
            body: JSON.stringify({
                subscription_id: subscriptionId
            })
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                alert('Subscription cancelled successfully');
                location.reload();
            } else {
                alert('Error cancelling subscription: ' + data.message);
            }
        })
        .catch(error => {
            console.error('Error:', error);
            alert('Error cancelling subscription');
        });
    }
}
</script>

<?php include('user/includes1/footer.php'); ?>


