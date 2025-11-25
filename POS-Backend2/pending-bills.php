<?php
include('user/includes1/header.php');

// Get results from session if available
$customerName = $_SESSION['customerName'] ?? "";
$customerPhone = $_SESSION['customerPhone'] ?? "";
$pendingBills = $_SESSION['pendingBills'] ?? [];
$grandDue = $_SESSION['grandDue'] ?? 0;

// Clear session after loading
unset($_SESSION['customerName'], $_SESSION['customerPhone'], $_SESSION['pendingBills'], $_SESSION['grandDue']);
?>
<?php if (isset($_SESSION['msg'])): ?>
    <div class="alert alert-info"><?= $_SESSION['msg']; ?></div>
    <?php unset($_SESSION['msg']); ?>
<?php endif; ?>

<div class="card">
    <div class="card-header">
        <h5 class="mb-0">Search Customer</h5>
    </div>
    <div class="card-body">
        <form method="POST" action="orders-code.php">
            <input type="text" name="customer_name" placeholder="Enter customer name" required>
            <button type="submit" name="search_customer" class="btn btn-primary btn-sm">Search</button>
        </form>
    </div>
</div>

<div class="card mt-3">
    <div class="card-header">
        <h5 class="mb-0">Pending Bills</h5>
    </div>
    <div class="card-body">
        <?php if (!empty($customerName)) : ?>
            <h6>Customer: <?= htmlspecialchars($customerName) ?></h6>
            <p>Phone: <?= htmlspecialchars($customerPhone) ?></p>

            <?php if (!empty($pendingBills)) : ?>
                <form method="POST" action="orders-code.php" onsubmit="return confirm('Mark selected bills as paid?');">
                    <table class="table table-sm table-striped">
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
                                    <td>
                                        <input type="checkbox" name="order_ids[]" value="<?= $bill['id']; ?>">
                                    </td>
                                    <td><?= $bill['id'] ?></td>
                                    <td><?= $bill['invoice_no'] ?></td>
                                    <td><?= $bill['order_date'] ?></td>
                                    <td><?= $bill['total_amount'] ?></td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>

                    <div class="mt-3 fw-bold text-danger">
                        Grand Due: <?= $grandDue ?>
                    </div>

                    <br>
                    <button type="submit" name="mark_paid_multiple" class="btn btn-success btn-sm"
                        onclick="return confirm('Mark selected bills as paid?');">
                        Mark Selected as Paid
                    </button>
                </form>

                <script>
                    document.getElementById('select_all').onclick = function() {
                        let checkboxes = document.querySelectorAll('input[name="order_ids[]"]');
                        checkboxes.forEach(cb => cb.checked = this.checked);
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