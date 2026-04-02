<?php 
$page_title = "Generate Bill";
include("layout.php"); 
?>

<div class="card p-4">

<h5>Generate Bill</h5>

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

<button class="btn btn-danger">Generate Bill</button>

</form>

</div>

<?php
if(isset($_POST['patient_id'])){
  $conn->query("CALL generate_bill($_POST[patient_id])");
}
?>

<?php include("footer.php"); ?>