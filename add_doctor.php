<?php 
$page_title = "Add Doctor";
include("layout.php"); 
?>

<div class="card p-4">

<form method="POST">
  <input class="form-control mb-3" name="first_name" placeholder="First Name">
  <input class="form-control mb-3" name="specialization" placeholder="Specialization">
  <input class="form-control mb-3" name="phone" placeholder="Phone">
  <input class="form-control mb-3" name="fee" placeholder="Consultation Fee">
  <button class="btn btn-success">Add Doctor</button>
</form>

</div>

<?php
if(isset($_POST['first_name'])){
  $conn->query("INSERT INTO doctors (first_name, specialization, phone, consultation_fee)
  VALUES ('$_POST[first_name]','$_POST[specialization]','$_POST[phone]','$_POST[fee]')");
}
?>

<?php include("footer.php"); ?>