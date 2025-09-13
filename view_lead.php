<?php
// view_lead.php
session_start();
if (!isset($_SESSION['admin_logged_in']) || $_SESSION['admin_logged_in'] !== true) {
    echo "<div class='card'><p style='color:red'>Access denied.</p></div>";
    exit;
}
include "config.php";

$id = !empty($_GET['id']) ? (int)$_GET['id'] : 0;
if ($id <= 0) { echo "<div class='card'><p>Invalid ID.</p></div>"; exit; }

$stmt = $conn->prepare("SELECT id, application_no, name, phone, location, price, letter_date, created_at FROM leads WHERE id = ?");
$stmt->bind_param("i",$id);
$stmt->execute();
$res = $stmt->get_result();
if (!$res->num_rows) { echo "<div class='card'><p>Lead not found.</p></div>"; exit; }
$lead = $res->fetch_assoc();
$stmt->close();
?>

<div class="card">
  <h3>Lead Details</h3>
  <p><strong>Application No:</strong> <?= htmlspecialchars($lead['application_no']) ?></p>
  <p><strong>Name:</strong> <?= htmlspecialchars($lead['name']) ?></p>
  <p><strong>Phone:</strong> <?= htmlspecialchars($lead['phone']) ?></p>
  <p><strong>Location:</strong> <?= htmlspecialchars($lead['location']) ?></p>
  <p><strong>Price:</strong> <?= $lead['price'] ?></p>
  <p><strong>Date:</strong> <?= $lead['letter_date'] ?: $lead['created_at'] ?></p>

  <p style="margin-top:12px">
    <a href="#" id="editThis" class="btn-sm" style="background:#6c757d">Edit</a>
    <a href="generate_pdf.php?id=<?= $lead['id'] ?>" class="btn-sm" style="background:#17a2b8" target="_blank">Download PDF</a>
    <a href="#" id="backList" class="btn-sm" style="background:#28a745">Back to List</a>
  </p>
</div>

<script>
document.getElementById('editThis').addEventListener('click', function(e){
  e.preventDefault();
  fetch('add_lead.php?id=<?= $lead['id'] ?>').then(r=>r.text()).then(html=>document.getElementById('mainArea').innerHTML=html);
});
document.getElementById('backList').addEventListener('click', function(e){
  e.preventDefault();
  fetch('leads_list.php').then(r=>r.text()).then(html=>document.getElementById('mainArea').innerHTML=html);
});
</script>
