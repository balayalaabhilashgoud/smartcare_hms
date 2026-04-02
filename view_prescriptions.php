<?php 
$page_title = "Prescriptions";
include("layout.php"); 
?>

<div class="card p-4">

<h5 class="mb-3">All Prescriptions</h5>

<table class="table table-bordered table-hover">

<tr class="table-dark">
  <th>Patient</th>
  <th>Doctor</th>
  <th>Medicine</th>
  <th>Quantity</th>
</tr>

<?php
$sql = "SELECT pr.*, p.first_name AS patient_name, d.first_name AS doctor_name, m.medicine_name
        FROM prescriptions pr
        JOIN patients p ON pr.patient_id = p.patient_id
        JOIN doctors d ON pr.doctor_id = d.doctor_id
        JOIN medicines m ON pr.medicine_id = m.medicine_id";

$res = $conn->query($sql);

while($row = $res->fetch_assoc()){
  echo "<tr>
    <td>{$row['patient_name']}</td>
    <td>{$row['doctor_name']}</td>
    <td>{$row['medicine_name']}</td>
    <td>{$row['quantity']}</td>
  </tr>";
}
?>

</table>

</div>

<?php include("footer.php"); ?>