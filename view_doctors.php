<?php 
$page_title = "Doctors";
include("layout.php"); 
?>

<div class="card p-4">

<h5 class="mb-3">All Doctors</h5>

<!-- SEARCH -->
<input type="text" id="search" class="form-control mb-3" placeholder="Search doctor...">

<table class="table table-bordered table-hover" id="doctorTable">

<tr class="table-dark">
  <th>ID</th>
  <th>Name</th>
  <th>Specialization</th>
  <th>Phone</th>
  <th>Fee</th>
</tr>

<?php
$res = $conn->query("SELECT * FROM doctors");

while($row = $res->fetch_assoc()){
  echo "<tr>
    <td>{$row['doctor_id']}</td>
    <td>{$row['first_name']} {$row['last_name']}</td>
    <td>{$row['specialization']}</td>
    <td>{$row['phone']}</td>
    <td>{$row['consultation_fee']}</td>
  </tr>";
}
?>

</table>

</div>

<!-- SEARCH SCRIPT -->
<script>
document.getElementById("search").addEventListener("keyup", function() {
  let input = this.value.toLowerCase();
  let rows = document.querySelectorAll("#doctorTable tr");

  rows.forEach((row, index) => {
    if(index === 0) return;
    row.style.display = row.innerText.toLowerCase().includes(input) ? "" : "none";
  });
});
</script>

<?php include("footer.php"); ?>