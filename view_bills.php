<?php 
$page_title = "View Bills";
include("layout.php"); 
?>

<div class="card p-4">

<h5>All Bills</h5>

<table class="table table-striped">
<tr>
  <th>ID</th>
  <th>Patient</th>
  <th>Total</th>
  <th>Status</th>
  <th>Action</th>
</tr>

<?php

// Mark as Paid
if(isset($_GET['pay'])){
  $conn->query("UPDATE bills SET payment_status='Paid' WHERE bill_id=$_GET[pay]");
}

$sql = "SELECT b.*, p.first_name AS patient_name
        FROM bills b
        JOIN patients p ON b.patient_id = p.patient_id";

$res = $conn->query($sql);

while($row = $res->fetch_assoc()){
  echo "<tr>
    <td>{$row['bill_id']}</td>
    <td>{$row['patient_name']}</td>
    <td>{$row['total_amount']}</td>
    <td>{$row['payment_status']}</td>
    <td>";

  if($row['payment_status']=='Pending'){
    echo "<a href='?pay={$row['bill_id']}' class='btn btn-success btn-sm'>Mark Paid</a>";
  } else {
    echo "<span class='text-success'>Paid</span>";
  }

  echo "</td></tr>";
}
?>

</table>

</div>

<?php include("footer.php"); ?>