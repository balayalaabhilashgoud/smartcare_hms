<?php 
$page_title = "Appointments";
include("layout.php"); 
?>

<div class="card p-4">

<h5 class="mb-3">All Appointments</h5>

<table class="table table-bordered table-hover">

<tr class="table-dark">
  <th>Patient</th>
  <th>Doctor</th>
  <th>Date</th>
  <th>Status</th>
</tr>

<?php
$sql = "SELECT a.*, p.first_name AS patient_name, d.first_name AS doctor_name
        FROM appointments a
        JOIN patients p ON a.patient_id = p.patient_id
        JOIN doctors d ON a.doctor_id = d.doctor_id";

$res = $conn->query($sql);

while($row = $res->fetch_assoc()){
  echo "<tr>
    <td>{$row['patient_name']}</td>
    <td>{$row['doctor_name']}</td>
    <td>{$row['appointment_datetime']}</td>
    <td>{$row['status']}</td>
  </tr>";
}
?>

</table>

</div>

<?php include("footer.php"); ?>