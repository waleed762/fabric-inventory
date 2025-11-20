<?php
require_once __DIR__ . '/../config/db.php';
include __DIR__ . '/../inc/header.php';
include __DIR__ . '/../inc/sidebar.php';

// --- Initial Setup ---
$vendor_id = $_POST['vendor_id'] ?? '';
$start_date = $_POST['start_date'] ?? date('Y-m-01');
$end_date = $_POST['end_date'] ?? date('Y-m-t');

// Vendor list for dropdown
$vendors = $conn->query("SELECT id, name FROM vendors ORDER BY name ASC");

// Selected vendor ka data fetch
$vendor_info = null;
if (!empty($vendor_id)) {
    $stmt = $conn->prepare("SELECT * FROM vendors WHERE id = ?");
    $stmt->bind_param("i", $vendor_id);
    $stmt->execute();
    $vendor_info = $stmt->get_result()->fetch_assoc();
}
?>

<div class="container-fluid p-4">
    <h4 class="mb-4">Vendor Ledger</h4>

    <!-- Filter Form -->
    <form method="POST" class="row g-3 mb-4">
        <div class="col-md-4">
            <label class="form-label">Select Vendor</label>
            <select name="vendor_id" class="form-control" required>
                <option value="">-- Choose Vendor --</option>
                <?php while ($row = $vendors->fetch_assoc()) { ?>
                    <option value="<?= $row['id'] ?>" <?= ($row['id'] == $vendor_id) ? 'selected' : '' ?>>
                        <?= htmlspecialchars($row['name']) ?>
                    </option>
                <?php } ?>
            </select>
        </div>
        <div class="col-md-3">
            <label class="form-label">Start Date</label>
            <input type="date" name="start_date" value="<?= $start_date ?>" class="form-control" required>
        </div>
        <div class="col-md-3">
            <label class="form-label">End Date</label>
            <input type="date" name="end_date" value="<?= $end_date ?>" class="form-control" required>
        </div>
        <div class="col-md-2 d-flex align-items-end">
            <button type="submit" class="btn btn-primary w-100">Generate</button>
        </div>
    </form>

    <?php if (!empty($vendor_id) && $vendor_info) { ?>
        <!-- Vendor Info -->
        <div class="card mb-4">
            <div class="card-body">
                <h5 class="mb-2">Vendor: <?= htmlspecialchars($vendor_info['name']) ?></h5>
                <p class="mb-1"><strong>Contact Person:</strong> <?= htmlspecialchars($vendor_info['contact_person']) ?></p>
                <p class="mb-1"><strong>Phone:</strong> <?= htmlspecialchars($vendor_info['phone']) ?></p>
                <p class="mb-1"><strong>Email:</strong> <?= htmlspecialchars($vendor_info['email']) ?></p>
                <p class="mb-0"><strong>Address:</strong> <?= htmlspecialchars($vendor_info['address']) ?></p>
            </div>
        </div>

        <!-- Ledger Table -->
        <div class="card">
            <div class="card-body">
                <h5 class="mb-3">Ledger (<?= $start_date ?> to <?= $end_date ?>)</h5>
                <table class="table table-bordered table-striped">
                    <thead>
                        <tr>
                            <th>Date</th>
                            <th>Type</th>
                            <th>Reference</th>
                            <th>Debit (Purchase)</th>
                            <th>Credit (Payment)</th>
                            <th>Balance</th>
                            <th>Remarks</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        // Opening balance calculate
                        $stmt = $conn->prepare("
                            SELECT COALESCE(SUM(debit),0) - COALESCE(SUM(credit),0) as opening 
                            FROM vendor_transactions 
                            WHERE vendor_id = ? AND transaction_date < ?
                        ");
                        $stmt->bind_param("is", $vendor_id, $start_date);
                        $stmt->execute();
                        $openingBalance = $stmt->get_result()->fetch_assoc()['opening'];

                        echo "<tr>
                                <td colspan='5' class='text-end'><strong>Opening Balance</strong></td>
                                <td><strong>" . number_format($openingBalance, 2) . "</strong></td>
                                <td></td>
                              </tr>";

                        // Transactions within date range
                        $stmt = $conn->prepare("
                            SELECT 
                                transaction_date,
                                reference,
                                type,
                                debit,
                                credit,
                                remarks
                            FROM vendor_transactions 
                            WHERE vendor_id = ? AND transaction_date BETWEEN ? AND ?
                            ORDER BY transaction_date ASC
                        ");
                        $stmt->bind_param("iss", $vendor_id, $start_date, $end_date);
                        $stmt->execute();
                        $transactions = $stmt->get_result();

                        $balance = $openingBalance;
                        while ($row = $transactions->fetch_assoc()) {
                            $balance += ($row['debit'] - $row['credit']);

                            // Fallback if type column blank
                            $type = !empty($row['type']) ? ucfirst($row['type']) : ($row['debit'] > 0 ? "Purchase" : "Payment");
                            ?>
                            <tr>
                                <td><?= htmlspecialchars($row['transaction_date']) ?></td>
                                <td><?= htmlspecialchars($type) ?></td>
                                <td><?= htmlspecialchars($row['reference']) ?></td>
                                <td><?= $row['debit'] > 0 ? number_format($row['debit'], 2) : '-' ?></td>
                                <td><?= $row['credit'] > 0 ? number_format($row['credit'], 2) : '-' ?></td>
                                <td><?= number_format($balance, 2) ?></td>
                                <td><?= htmlspecialchars($row['remarks']) ?></td>
                            </tr>
                        <?php } ?>

                        <tr>
                            <td colspan="5" class="text-end"><strong>Closing Balance</strong></td>
                            <td><strong><?= number_format($balance, 2) ?></strong></td>
                            <td></td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>
    <?php } ?>
</div>

<?php include __DIR__ . '/../inc/footer.php'; ?>
