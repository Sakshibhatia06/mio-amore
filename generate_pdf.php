<?php
session_start();
if (!isset($_SESSION['admin_logged_in']) || $_SESSION['admin_logged_in'] !== true) {
    echo "Access denied.";
    exit;
}

require 'vendor/autoload.php'; // dompdf
include "config.php";

use Dompdf\Dompdf;

$id = !empty($_GET['id']) ? (int)$_GET['id'] : 0;
if ($id <= 0) { echo "Invalid ID"; exit; }

$stmt = $conn->prepare("SELECT application_no, name, phone, location, price, letter_date, created_at 
                        FROM leads WHERE id=?");
$stmt->bind_param("i", $id);
$stmt->execute();
$res = $stmt->get_result();
if (!$res->num_rows) { echo "Lead not found"; exit; }
$row = $res->fetch_assoc();
$stmt->close();

// Date
$letterDate = $row['letter_date'] 
    ? date("d / M / Y", strtotime($row['letter_date'])) 
    : date("d / M / Y", strtotime($row['created_at']));

// Barcode URL (external link)
$barcodeURL = "https://chart.googleapis.com/chart?cht=code128&chs=250x60&chl=".urlencode($row['application_no']);

// Example QR (you can generate dynamically if needed)
$qrURL = "https://api.qrserver.com/v1/create-qr-code/?size=120x120&data=".urlencode($row['application_no']);

$html = '
<!doctype html>
<html>
<head>
<meta charset="utf-8">
<style>
@page { margin: 40px; }
body { margin:0; padding:10px; font-size:16px; color:#000; }
.page { border:7px solid #991d7d; padding:40px; box-sizing:border-box; width:85%; height:90%; }
.page::before {
  content: "";
  position: absolute;
  top: 50%;
  left: 50%;
  transform: translate(-50%, -50%);
  background: url("https://monginisoutlet.in/wp-content/uploads/2025/09/mio-amoreStamp.png") no-repeat center center;
  background-size: 300px;
  width: 300px;
  height: 300px;
  opacity: 0.08;
  z-index: 0;
}
/* Header */
.header { position: relative; text-align:center; margin-bottom:10px; }
.header img.logo { max-width:160px; margin-bottom:5px; }
.header .contact {
    position:absolute;
    top:0;
    right:0;
    font-size:12px;
    line-height:1.4;
    text-align:right;
}
.approval-title {margin-top:-20px; font-size:20px; font-weight:800; color:#991d7d; text-transform:uppercase; }
.underline { border-bottom:2px solid #991d7d; width:30%; margin:5px auto 10px auto; }

/* Barcode + Date */
.barcode { text-align:right; margin:40px 0; }
.barcode img { max-width:200px;}
.date { text-align:right; font-size:17px; margin-top:40px; margin-bottom:15px; }

/* Body */
p {font-weight:600; margin:10px 0; line-height:1.5; text-align:justify; }
.bold { font-weight:bold; }
.highlight { color:red; font-weight:bold; }

/* Footer */
.footer { display:flex; flex-direction:row; justify-content:space-between; margin-top:40px; align-items:center; }
.footer-left { display:flex; gap:30px; align-items:center; }
.footer-left img {max-height:110px; }
.footer-right {color:blue; text-align:right; font-size:14px; }
.footer-right img {width:190px; max-height:50px; margin-bottom:5px; }
</style>
</head>
<body>
  <div class="page">
    <!-- HEADER -->
    <div class="header">
      <img src="https://api.mioamoreshop.com/storage/137/mio_amore_logo.svg" alt="Logo" class="logo">
      <div class="contact">
        <strong>Email:</strong> info@mioamore-franchise.co.in<br>
        <strong>Address:</strong> 1602, 16th Floor, Marathon Icon,<br> Lower Parel, West Mumbai.
      </div>
      <div class="approval-title">APPROVAL LETTER</div>
      <div class="underline"></div>
    </div>

    <div class="barcode">
      <img src="https://monginisoutlet.in/wp-content/uploads/2025/09/barcode.gif" alt="Barcode"><br>
    </div>

    <div class="date">Date: '.$letterDate.'</div>

    <!-- BODY -->
    <p>Dear <strong>'.htmlspecialchars($row['name']).'</strong>,</p>

    <p>We are delighted to inform you that your Application Reference No: 
    <span class="highlight">'.htmlspecialchars($row['application_no']).'</span> has been verified successfully 
    and the location <span class="highlight">'.htmlspecialchars($row['location']).'</span> is approved.</p>

    <p>Kindly proceed with the next security process with a security amount of 
    Rs. <strong>'.number_format($row['price'],2).'</strong> (Refundable) deposit.</p>

    <p>Please make the pending payment via IMPS, RTGS, NEFT, or Online Transfer using the bank details below:</p>

    <p>
      <span class="highlight">Mioamore Foods Private Limited</span><br>
      AC No - <br>
      IFSC - <br>
      Branch - Bank of Maharashtra, Mumbai Central
    </p>

    <p>As discussed, we also expect a clean and sustainable business. As the application has been approved 
    to book the distribution point, please pay the security amount as discussed earlier.</p>

    <!-- FOOTER -->
    <div class="footer">
      <div class="footer-left">
        <img src="https://monginisoutlet.in/wp-content/uploads/2025/09/ChatGPT-Image-Sep-12-2025-03_51_00-PM.png" alt="Stamp">
        <img src="https://monginisoutlet.in/wp-content/uploads/2025/09/qrcode_249141953_e22a7c5fb462e5b45490ca53cddbb8e9.png" alt="QR Code">
        <img src="https://monginisoutlet.in/wp-content/uploads/2025/09/WhatsApp-Image-2025-09-12-at-3.19.14-PM-pica.png" alt="QR Code">
      </div>
      <div class="footer-right">
        <img src="https://monginisoutlet.in/wp-content/uploads/2025/09/signature-2.png" alt="Signature"><br>
        <strong>Arnab Basu</strong><br>
        Managing Director
      </div>
    </div>
  </div>
</body>
</html>
';


// Generate PDF
$dompdf = new Dompdf();
$dompdf->set_option('isRemoteEnabled', true);
$dompdf->loadHtml($html);
$dompdf->setPaper('A4', 'portrait');
$dompdf->render();

// Safe filename
$safeName = preg_replace('/[^A-Za-z0-9_\-]/', '_', $row['name']);
$filename = 'Approval_Letter_'.$safeName.'_'.$row['application_no'].'.pdf';

// Action
$action = $_GET['action'] ?? 'download';
if ($action === 'view') {
    header("Content-Type: application/pdf");
    header("Content-Disposition: inline; filename=\"$filename\"");
    echo $dompdf->output();
} else {
    $dompdf->stream($filename, ["Attachment" => true]);
}
exit;
