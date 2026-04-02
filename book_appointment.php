<?php 
$page_title = "Book Appointment";
include("layout.php"); 
?>

<div class="card p-4">

<h5>Book Appointment</h5>

<form method="POST">

<!-- Patient -->
<select name="patient_id" class="form-control mb-3" required>
  <option value="">Select Patient</option>
  <?php
  $patients = $conn->query("SELECT * FROM patients");
  while($p = $patients->fetch_assoc()) {
      echo "<option value='".$p['patient_id']."'>".$p['first_name']."</option>";
  }
  ?>
</select>

<!-- Doctor -->
<select name="doctor_id" class="form-control mb-3" required>
  <option value="">Select Doctor</option>
  <?php
  $doctors = $conn->query("SELECT * FROM doctors");
  while($d = $doctors->fetch_assoc()) {
      echo "<option value='".$d['doctor_id']."'>".$d['first_name']."</option>";
  }
  ?>
</select>

<!-- Date -->
<input type="datetime-local" name="datetime" class="form-control mb-3" required>

<button class="btn btn-warning">Book Appointment</button>

</form>

</div>

<?php
if(isset($_POST['patient_id'])) {
    $conn->query("INSERT INTO appointments (patient_id, doctor_id, appointment_datetime)
    VALUES ('$_POST[patient_id]','$_POST[doctor_id]','$_POST[datetime]')");
}
?>

<?php include("footer.php"); ?>