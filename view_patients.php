<?php 
$page_title = "Patients";
include("layout.php"); 
?>

<div class="card p-4">

<h5 class="mb-3">All Patients</h5>

<!-- SEARCH BAR -->
<input type="text" id="search" class="form-control mb-3" placeholder="Search patient...">

<table class="table table-bordered table-hover" id="patientTable">
<tr class="table-dark">
  <th>ID</th>
  <th>Name</th>
  <th>Phone</th>
</tr>

<?php
$res = $conn->query("SELECT * FROM patients");

while($row = $res->fetch_assoc()){
  echo "<tr>
    <td>{$row['patient_id']}</td>
    <td>{$row['first_name']} {$row['last_name']}</td>
    <td>{$row['phone']}</td>
  </tr>";
}
?>

</table>

</div>

<!-- SEARCH SCRIPT -->
<script>
document.getElementById("search").addEventListener("keyup", function() {
  let input = this.value.toLowerCase();
  let rows = document.querySelectorAll("#patientTable tr");

  rows.forEach((row, index) => {
    if(index === 0) return; // skip header
    row.style.display = row.innerText.toLowerCase().includes(input) ? "" : "none";
  });
});
</script>

<?php include("footer.php"); ?>