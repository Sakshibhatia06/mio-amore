<?php
// inquiries.php
include "config.php";

// Fetch inquiries
$sql = "SELECT id, name, email, phone, city, message, created_at FROM inquiry_detail ORDER BY created_at DESC";
$result = $conn->query($sql);
?>
<div class="card">
  <h3 style="margin-bottom:15px;display:flex;justify-content:space-between;align-items:center">
    Enquiries
    <a href="export_inquiries.php" class="btn-sm" style="background:#28a745">Export CSV</a>
  </h3>

  <table>
    <thead>
      <tr>
        <th>#</th>
        <th>Name</th>
        <th>Email</th>
        <th>Phone</th>
        <th>City</th>
        <th>Message</th>
        <th>Date</th>
      </tr>
    </thead>
    <tbody>
      <?php if ($result->num_rows > 0): ?>
        <?php while($row = $result->fetch_assoc()): ?>
          <tr>
            <td><?= $row['id'] ?></td>
            <td><?= htmlspecialchars($row['name']) ?></td>
            <td><?= htmlspecialchars($row['email']) ?></td>
            <td><?= htmlspecialchars($row['phone']) ?></td>
            <td><?= htmlspecialchars($row['city']) ?></td>
            <td><?= htmlspecialchars($row['message']) ?></td>
            <td><?= $row['created_at'] ?></td>
          </tr>
        <?php endwhile; ?>
      <?php else: ?>
        <tr><td colspan="7">No enquiries found.</td></tr>
      <?php endif; ?>
    </tbody>
  </table>
</div>
<?php $conn->close(); ?>
