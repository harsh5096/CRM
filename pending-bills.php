<?php
include('user/includes1/header.php');
// Get results from session if available
$customerName = $_SESSION['customerName'] ?? "";
$customerPhone = $_SESSION['customerPhone'] ?? "";
$pendingBills = $_SESSION['pendingBills'] ?? [];
$grandDue = $_SESSION['grandDue'] ?? 0;

// Clear session after loading (one-time display)
unset($_SESSION['customerName'], $_SESSION['customerPhone'], $_SESSION['pendingBills'], $_SESSION['grandDue']);
?>
<?php if (isset($_SESSION['msg'])): ?>
    <div class="alert alert-info"><?= $_SESSION['msg']; ?></div>
    <?php unset($_SESSION['msg']); ?>
<?php endif; ?>

<style>
    /* Card enhancements */
    .form-control-sm {
    min-height: calc(2em + 0.5rem + 2px);
    padding: 0.25rem 0.5rem;
    font-size: 0.875rem;
    border-radius: 0.25rem;
}
    .pending-card {
        border-radius: 10px;
        border: none;
        box-shadow: 0 4px 15px rgba(0,0,0,0.05);
    }
    .pending-card-header {
        background: linear-gradient(90deg, #007bff, #0056b3);
        color: white;
        border-top-left-radius: 10px;
        border-top-right-radius: 10px;
        padding: 12px 20px;
        font-weight: 600;
    }
    /* Table enhancements */
    .table thead th {
        background-color: #f8f9fa;
        font-weight: bold;
        text-align: center;
    }
    .table tbody td {
        text-align: center;
        vertical-align: middle;
    }
    /* Grand due highlight */
    .grand-due {
        font-size: 1.2rem;
        padding: 10px;
        border-radius: 6px;
        background-color: #ffecec;
        color: #d9534f;
        display: inline-block;
    }
    /* Button */
    .btn-success {
        padding: 8px 15px;
        font-size: 0.9rem;
        border-radius: 6px;
    }
    .btn-primary {
    background-color: #007bff;
    border: none;
    margin-top: -3px;
}
.card-body {
    font-size: 14px;
    font-weight: bold;
}
</style>

<div style="margin: 40px;" class="card-body">
    <form method="POST" action="orders-code.php" class="p-3 shadow-sm bg-white rounded">
        <div class="row g-2">
            <div class="col-md-5">
                <input type="text" name="customer_name" class="form-control form-control-sm" placeholder="Enter customer name">
            </div>
            <div class="col-md-5">
                <input type="text" name="customer_phone" class="form-control form-control-sm" placeholder="Enter customer phone">
            </div>
            <div class="col-md-2">
                <button type="submit" name="search_customer" class="btn btn-primary btn-sm w-100">
                    <i class="fas fa-search me-1"></i> Search
                </button>
            </div>
        </div>
    </form>
</div>

<div style="margin: 40px;" class="card pending-card mt-3">
    <div class="pending-card-header">
        <i class="fas fa-file-invoice-dollar me-2"></i> Pending Bills
    </div>
    <div class="card-body">
        <?php if (!empty($customerName)) : ?>
            <h6><i class="fas fa-user me-2"></i>Customer: <?= htmlspecialchars($customerName) ?></h6>
            <p><i class="fas fa-phone me-2"></i>Phone: <?= htmlspecialchars($customerPhone) ?></p>

            <?php if (!empty($pendingBills)) : ?>
                <form method="POST" action="orders-code.php">
                    <table class="table table-hover table-bordered align-middle">
                        <thead>
                            <tr>
                                <th><input type="checkbox" id="select_all"></th>
                                <th>Order ID</th>
                                <th>Invoice No.</th>
                                <th>Date</th>
                                <th>Total</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($pendingBills as $bill) : ?>
                                <tr>
                                    <td><input type="checkbox" name="order_ids[]" value="<?= $bill['id']; ?>"></td>
                                    <td><?= $bill['id'] ?></td>
                                    <td><?= $bill['invoice_no'] ?></td>
                                    <td><?= $bill['order_date'] ?></td>
                                    <td><?= $bill['total_amount'] ?></td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>

                    <div class="mt-3 grand-due">
                        <strong>Grand Due:</strong> <?= $grandDue ?>
                    </div>

                    <div class="mt-3">
                        <button type="submit" name="mark_paid_multiple" class="btn btn-success btn-sm">
                            <i class="fas fa-check-circle me-1"></i> Mark Selected as Paid
                        </button>
                    </div>
                </form>

                <script>
                    document.getElementById('select_all').onclick = function() {
                        document.querySelectorAll('input[name="order_ids[]"]').forEach(cb => cb.checked = this.checked);
                    };
                </script>
            <?php else : ?>
                <p class="text-muted">No pending bills for this customer.</p>
            <?php endif; ?>

        <?php else : ?>
            <p class="text-muted">No customer found.</p>
        <?php endif; ?>
    </div>
</div>


<?php include('user/includes1/footer.php'); ?>