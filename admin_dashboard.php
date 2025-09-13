<?php
// admin_dashboard.php
session_start();
if (!isset($_SESSION['admin_logged_in']) || $_SESSION['admin_logged_in'] !== true) {
    header("Location: admin_login.php");
    exit;
}
?>
<!doctype html>
<html>
<head>
  <meta charset="utf-8">
  <title>Admin Dashboard</title>
  <style>
    body{margin:0;font-family:Arial,Helvetica,sans-serif;background:#f4f6fb}
    .wrap{display:flex;min-height:100vh}
    .sidebar{width:240px;background:#1c2033;color:#fff;padding:20px}
    .sidebar h2{margin:0 0 18px;font-size:18px}
    .nav{list-style:none;padding:0;margin:0}
    .nav li{margin-bottom:8px}
    .nav a{display:block;color:#cfd6ea;padding:10px;border-radius:6px;text-decoration:none}
    .nav a:hover{background:#273048;color:#fff}
    .content{flex:1;padding:24px}
    .topbar{display:flex;justify-content:space-between;align-items:center;margin-bottom:18px}
    .card{background:#fff;padding:18px;border-radius:8px;box-shadow:0 6px 18px rgba(15,20,40,0.06)}
    .logout{background:#e55353;color:#fff;padding:8px 12px;border-radius:6px;text-decoration:none}
    table{width:100%;border-collapse:collapse}
    th,td{padding:10px;border-bottom:1px solid #eee;text-align:left}
    .btn-sm{padding:6px 10px;border-radius:6px;background:#007bff;color:#fff;text-decoration:none}
    /* Modal overlay */
#editModal {
  display: none;
  position: fixed;
  top: 0; left: 0;
  width: 100%; height: 100%;
  background: rgba(0,0,0,0.5);
  justify-content: center;
  align-items: center;
  z-index: 1000;
  animation: fadeIn 0.3s ease;
}

/* Modal container */
#editModal > div {
  background: #fff;
  padding: 30px;
  border-radius: 10px;
  max-width: 500px;
  width: 90%;
  position: relative;
  box-shadow: 0 10px 30px rgba(0,0,0,0.2);
  animation: slideIn 0.3s ease;
}

/* Animations */
@keyframes fadeIn { from {opacity:0;} to {opacity:1;} }
@keyframes slideIn { from {transform:translateY(-30px);opacity:0;} to {transform:translateY(0);opacity:1;} }

/* Form inside modal */
#editLeadForm {
  display: flex;
  flex-direction: column;
  gap: 15px;
}

#editLeadForm label {
  font-weight: 600;
  color: #333;
  font-size: 14px;
}

#editLeadForm input {
  padding: 10px 12px;
  border: 1px solid #ccc;
  border-radius: 6px;
  font-size: 14px;
  transition: 0.3s;
}
#editLeadForm input:focus {
  border-color: #007bff;
  box-shadow: 0 0 6px rgba(0,123,255,0.2);
  outline: none;
}

/* Buttons */
#editLeadForm button {
  padding: 10px 15px;
  border: none;
  border-radius: 6px;
  font-weight: 600;
  cursor: pointer;
  font-size: 14px;
  transition: 0.3s;
}

#editLeadForm button[type="submit"] {
  background: #28a745;
  color: #fff;
}
#editLeadForm button[type="submit"]:hover {
  background: #218838;
}

#editLeadForm button#closeModal {
  background: #6c757d;
  color: #fff;
  margin-left: 10px;
}
#editLeadForm button#closeModal:hover {
  background: #5a6268;
}

/* Table styling */
#leadsTable {
  width: 100%;
  border-collapse: collapse;
  margin-top: 15px;
}

#leadsTable th, #leadsTable td {
  padding: 12px 10px;
  border-bottom: 1px solid #eee;
  text-align: left;
}

#leadsTable th {
  background: #f4f6fb;
  font-weight: 600;
  color: #333;
}

#leadsTable tr:hover {
  background: #f1f5f9;
}

.btn-sm {
  padding: 6px 12px;
  border-radius: 6px;
  color: #fff;
  font-size: 13px;
  font-weight: 600;
  text-decoration: none;
  cursor: pointer;
  margin-right: 5px;
  transition: 0.3s;
}
.btn-sm:hover { opacity: 0.85; }

.deleteLead { background: #dc3545; }
.editLead { background: #ffc107; color:#000; }
  </style>
</head>
<body>
  <div class="wrap">
    <div class="sidebar">
      <h2>Admin Panel</h2>
      <p style="color:#9fb0e0">Logged in as: <strong><?= htmlspecialchars($_SESSION['admin_user']) ?></strong></p>
      <ul class="nav">
        <li><a href="#" id="link-dashboard">Dashboard</a></li>
        <li><a href="#" id="link-enquiries">Enquiries</a></li>
        <li><a href="#" id="link-add-lead">Add Lead</a></li>
        <li><a href="#" id="link-leads">Leads List</a></li>
      </ul>

      <div style="position:absolute;bottom:20px;left:20px;right:20px">
        <a class="logout" href="logout.php">Logout</a>
      </div>
    </div>

    <div class="content">
      <div class="topbar">
        <h1 style="margin:0;font-size:20px">Welcome, <?= htmlspecialchars($_SESSION['admin_user']) ?></h1>
        <div>Admin Dashboard</div>
      </div>

      <div id="mainArea">
        <div class="card">
          <h3>Overview</h3>
          <p>Click <strong>Leads List</strong> to view leads or <strong>Add Lead</strong> to create new.</p>
        </div>
      </div>
    </div>
  </div>
  <div id="editModal" style="display:none;position:fixed;top:0;left:0;width:100%;height:100%;background:rgba(0,0,0,0.5);justify-content:center;align-items:center;">
    <div style="background:#fff;padding:20px;border-radius:10px;max-width:500px;width:90%;position:relative;">
        <h3>Edit Lead</h3>
        <form id="editLeadForm">
            <input type="hidden" name="id" id="editId">
            <div style="margin-bottom:10px;">
                <label>Application No</label>
                <input type="text" name="application_no" id="editAppNo" class="form-control">
            </div>
            <div style="margin-bottom:10px;">
                <label>Name *</label>
                <input type="text" name="name" id="editName" class="form-control" required>
            </div>
            <div style="margin-bottom:10px;">
                <label>Phone *</label>
                <input type="text" name="phone" id="editPhone" class="form-control" required>
            </div>
            <div style="margin-bottom:10px;">
                <label>Location</label>
                <input type="text" name="location" id="editLocation" class="form-control">
            </div>
            <div style="margin-bottom:10px;">
                <label>Price</label>
                <input type="number" step="0.01" name="price" id="editPrice" class="form-control">
            </div>
            <div style="margin-bottom:10px;">
                <label>Date</label>
                <input type="date" name="letter_date" id="editDate" class="form-control">
            </div>
            <button type="submit" class="btn-sm" style="background:#28a745;">Update</button>
            <button type="button" id="closeModal" class="btn-sm" style="background:#6c757d;">Cancel</button>
        </form>
    </div>
</div>


<script>
// Simple AJAX loader for content
function loadContent(url) {
  document.getElementById('mainArea').innerHTML = '<div class="card"><p>Loading...</p></div>';
  fetch(url)
    .then(resp => resp.text())
    .then(html => { document.getElementById('mainArea').innerHTML = html; })
    .catch(err => { document.getElementById('mainArea').innerHTML = '<div class="card"><p style="color:red">Error loading content</p></div>'; });
}

document.getElementById('link-dashboard').addEventListener('click', function(e){
  e.preventDefault();
  document.getElementById('mainArea').innerHTML = '<div class="card"><h3>Overview</h3><p>Click <strong>Leads List</strong> to view leads or <strong>Add Lead</strong> to create new.</p></div>';
});
document.getElementById('link-enquiries').addEventListener('click', function(e){
  e.preventDefault();
  loadContent('inquiries.php'); // existing enquiries if you want
});
document.getElementById('link-add-lead').addEventListener('click', function(e){
  e.preventDefault();
  loadContent('add_lead.php'); // new add form
});
document.getElementById('link-leads').addEventListener('click', function(e){
  e.preventDefault();
  loadContent('leads_list.php'); // list + view + export
});
document.getElementById('mainArea').addEventListener('click', function(e){
    if (e.target && e.target.classList.contains('deleteLead')) {
        const btn = e.target;
        const id = btn.dataset.id;
        if (!confirm('Are you sure you want to delete this lead?')) return;

        fetch('delete_lead.php', {
            method: 'POST',
            headers: {'Content-Type': 'application/x-www-form-urlencoded'},
            body: 'id=' + encodeURIComponent(id),
            credentials: 'same-origin'
        })
        .then(res => res.json())
        .then(data => {
            const msgDiv = document.getElementById('deleteMessage');
            if (data.status === 'success') {
                const row = document.getElementById('row-' + id);
                if (row) row.remove();
                msgDiv.innerHTML = '<div style="color:green; margin-bottom:10px;">' + data.msg + '</div>';
            } else {
                msgDiv.innerHTML = '<div style="color:red; margin-bottom:10px;">' + data.msg + '</div>';
            }
        })
        .catch(err => alert('Error deleting lead'));
    }

    // Edit Lead
    if(e.target && e.target.classList.contains('editLead')){
        const id = e.target.dataset.id;
        const row = document.getElementById('row-'+id);
        document.getElementById('editId').value = id;
        document.getElementById('editAppNo').value = row.cells[1].innerText;
        document.getElementById('editName').value = row.cells[2].innerText;
        document.getElementById('editPhone').value = row.cells[3].innerText;
        document.getElementById('editLocation').value = row.cells[4].innerText;
        document.getElementById('editPrice').value = row.cells[5].innerText;
        document.getElementById('editDate').value = row.cells[6].innerText.split(' ')[0];
        document.getElementById('editModal').style.display='flex';
    }
});

// Close Modal
document.getElementById('closeModal').addEventListener('click', function(){
    document.getElementById('editModal').style.display='none';
});

// Update Lead via AJAX
document.getElementById('editLeadForm').addEventListener('submit', function(e){
    e.preventDefault();
    const formData = new FormData(this);
    const editMessage = document.getElementById('editMessage');

    fetch('update_lead.php',{
        method:'POST',
        body: formData,
        credentials:'same-origin'
    })
    .then(res => res.json())
    .then(data => {
        if(data.status === 'success'){
            // Update table row
            const row = document.getElementById('row-'+formData.get('id'));
            row.cells[1].innerText = formData.get('application_no');
            row.cells[2].innerText = formData.get('name');
            row.cells[3].innerText = formData.get('phone');
            row.cells[4].innerText = formData.get('location');
            row.cells[5].innerText = formData.get('price');
            row.cells[6].innerText = formData.get('letter_date');

            // Show temporary success message
            editMessage.innerHTML = '<div style="color:green;">'+data.msg+'</div>';

            // Close modal immediately
            document.getElementById('editModal').style.display = 'none';

            // Clear message after closing
            setTimeout(() => { editMessage.innerHTML = ''; }, 500);
        } else {
            editMessage.innerHTML = '<div style="color:red;">'+data.msg+'</div>';
        }
    })
    .catch(err => {
        editMessage.innerHTML = '<div style="color:red;">Error updating lead</div>';
    });
});

</script>
</body>
</html>