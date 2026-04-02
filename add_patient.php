<?php 
$page_title = "Add Patient";
include("layout.php"); 
?>

<div class="card p-4">
<form method="POST">
  <input class="form-control mb-3" name="first_name" placeholder="First Name" required>
  <input class="form-control mb-3" name="last_name" placeholder="Last Name">
  <input class="form-control mb-3" name="phone" placeholder="Phone">
  <button class="btn btn-primary">Add Patient</button>
</form>
</div>

<?php
if(isset($_POST['first_name'])){
  $conn->query("INSERT INTO patients (first_name,last_name,phone)
  VALUES ('$_POST[first_name]','$_POST[last_name]','$_POST[phone]')");
}
?>

<?php include("footer.php"); ?>