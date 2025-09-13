<?php
session_start(); // must be first line
if (!isset($_SESSION['admin_logged_in']) || $_SESSION['admin_logged_in'] !== true) {
    echo "<p style='color:red'>Access denied.</p>";
    return;
}
include "config.php";

// Fetch leads
$sql = "SELECT * FROM leads ORDER BY created_at DESC";
$result = $conn->query($sql);
?>

<div class="card">
    <h3 style="display:flex;justify-content:space-between;align-items:center">
        Leads
    </h3>

    <div id="deleteMessage"></div>

    <table style="width:100%; border-collapse:collapse;" id="leadsTable">
        <thead>
            <tr>
                <th>ID</th><th>App No</th><th>Name</th><th>Phone</th><th>Location</th><th>Price</th><th>Date</th><th>Actions</th>
            </tr>
        </thead>
        <tbody>
            <?php if ($result && $result->num_rows > 0): ?>
                <?php while($row = $result->fetch_assoc()): ?>
                <tr id="row-<?= $row['id'] ?>">
                    <td><?= $row['id'] ?></td>
                    <td><?= htmlspecialchars($row['application_no']) ?></td>
                    <td><?= htmlspecialchars($row['name']) ?></td>
                    <td><?= htmlspecialchars($row['phone']) ?></td>
                    <td><?= htmlspecialchars($row['location']) ?></td>
                    <td><?= $row['price'] ?></td>
                    <td><?= $row['letter_date'] ?: $row['created_at'] ?></td>
                    <td style="width:350px;">
                        <a href="generate_pdf.php?id=<?= $row['id'] ?>" class="btn-sm" style="background:#17a2b8" target="_blank">View PDF</a>
                        <a href="generate_pdf.php?id=<?= $row['id'] ?>&download=1" class="btn-sm" style="background:#28a745">Download PDF</a>
                        <button class="btn-sm editLead" style="background:#ffc107; color:#000;" data-id="<?= $row['id'] ?>">Edit</button>
                        <button class="btn-sm deleteLead" style="background:#dc3545; color:#fff;" data-id="<?= $row['id'] ?>">Delete</button>
                    </td>
                </tr>
                <?php endwhile; ?>
            <?php else: ?>
                <tr><td colspan="8" style="text-align:center;">No leads found.</td></tr>
            <?php endif; ?>
        </tbody>
    </table>
</div>
