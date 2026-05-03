<?php
require '../vendor/autoload.php';
use Dompdf\Dompdf;

include '../config/koneksi.php';
$id = $_GET['id'];
$data = mysqli_fetch_assoc(mysqli_query($conn, "SELECT invoices.*, customers.nama 
FROM invoices 
JOIN customers ON invoices.customer_id = customers.id 
WHERE invoices.id='$id'"));

$html = "
<h2>Invoice {$data['invoice_number']}</h2>
<p>Customer: {$data['nama']}</p>
<p>Total: Rp " . number_format($data['total'],0,',','.') . "</p>
<p>Status: {$data['status']}</p>
";

$dompdf = new Dompdf();
$dompdf->loadHtml($html);
$dompdf->setPaper('A4', 'portrait');
$dompdf->render();
$dompdf->stream('invoice.pdf', ['Attachment' => false]);
?>