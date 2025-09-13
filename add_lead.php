<?php
// add_lead.php
session_start();
if (!isset($_SESSION['admin_logged_in']) || $_SESSION['admin_logged_in'] !== true) {
    echo "<div class='card'><p style='color:red'>Access denied.</p></div>";
    exit;
}
?>

<div class="card lead-card">
  <h3 class="form-title">Add Lead</h3>
  <form action="save_lead.php" method="POST" class="lead-form">

    <div class="form-row">
      <div class="form-group">
        <label>Application No</label>
        <input type="text" name="application_no" class="form-control">
      </div>
      <div class="form-group">
        <label>Name *</label>
        <input type="text" name="name" class="form-control" required>
      </div>
    </div>

    <div class="form-row">
      <div class="form-group">
        <label>Phone *</label>
        <input type="text" name="phone" class="form-control" required>
      </div>
      <div class="form-group">
        <label>Location</label>
        <input type="text" name="location" class="form-control">
      </div>
    </div>

    <div class="form-row">
      <div class="form-group">
        <label>Price</label>
        <input type="number" step="0.01" name="price" class="form-control">
      </div>
      <div class="form-group">
        <label>Date</label>
        <input type="date" name="letter_date" class="form-control">
      </div>
    </div>

    <button type="submit" class="btn-save">Save Lead</button>
  </form>
</div>

<style>
/* Card */
.lead-card {
  padding: 25px;
  border-radius: 10px;
  background: #fff;
  box-shadow: 0 6px 20px rgba(0,0,0,0.08);
  max-width: 800px;
  margin: auto;
}

/* Title */
.form-title {
  margin-bottom: 20px;
  font-size: 20px;
  font-weight: 600;
  color: #333;
  text-align: center;
}

/* Form layout */
.lead-form {
  display: flex;
  flex-direction: column;
  gap: 20px;
}
.form-row {
  display: flex;
  gap: 20px;
}
.form-group {
  flex: 1;
  display: flex;
  flex-direction: column;
}
.form-group label {
  font-weight: 600;
  margin-bottom: 6px;
  color: #444;
  font-size: 14px;
}

/* Inputs */
.form-control {
  padding: 10px 12px;
  border: 1px solid #ccc;
  border-radius: 6px;
  font-size: 14px;
  transition: 0.3s;
}
.form-control:focus {
  border-color: #007bff;
  box-shadow: 0 0 6px rgba(0,123,255,0.3);
  outline: none;
}

/* Save Button */
.btn-save {
  background: #007bff;
  color: #fff;
  padding: 12px 18px;
  border: none;
  border-radius: 6px;
  cursor: pointer;
  font-size: 15px;
  font-weight: 600;
  transition: 0.3s;
}
.btn-save:hover {
  background: #0056b3;
  transform: translateY(-2px);
}
</style>
