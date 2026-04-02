<?php 
$page_title = "Add Prescription";
include("layout.php"); 
?>

<div class="card p-4">

<h5>Add Prescription</h5>

<form method="POST">

<select name="patient_id" class="form-control mb-3" required>
  <option value="">Select Patient</option>
  <?php
  $patients = $conn->query("SELECT * FROM patients");
  while($p = $patients->fetch_assoc()) {
      echo "<option value='".$p['patient_id']."'>".$p['first_name']."</option>";
  }
  ?>
</select>

<select name="doctor_id" class="form-control mb-3" required>
  <option value="">Select Doctor</option>
  <?php
  $doctors = $conn->query("SELECT * FROM doctors");
  while($d = $doctors->fetch_assoc()) {
      echo "<option value='".$d['doctor_id']."'>".$d['first_name']."</option>";
  }
  ?>
</select>

<select name="medicine_id" class="form-control mb-3" required>
  <option value="">Select Medicine</option>
  <?php
  $med = $conn->query("SELECT * FROM medicines");
  while($m = $med->fetch_assoc()) {
      echo "<option value='".$m['medicine_id']."'>".$m['medicine_name']."</option>";
  }
  ?>
</select>

<input type="number" name="quantity" class="form-control mb-3" placeholder="Quantity" required>

<button class="btn btn-info">Add Prescription</button>

</form>

</div>

<?php
if(isset($_POST['patient_id'])){
  $conn->query("INSERT INTO prescriptions (patient_id, doctor_id, medicine_id, quantity)
  VALUES ('$_POST[patient_id]','$_POST[doctor_id]','$_POST[medicine_id]','$_POST[quantity]')");
}
?>

<?php include("footer.php"); ?>