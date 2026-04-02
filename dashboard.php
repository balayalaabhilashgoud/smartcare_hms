<?php 
$page_title = "Dashboard";
include("layout.php"); 
?>

<style>
.card-hover {
  transition: 0.3s;
}
.card-hover:hover {
  transform: translateY(-5px);
  box-shadow: 0 5px 20px rgba(0,0,0,0.2);
}

.quick-btn {
  width: 100%;
  padding: 15px;
  font-weight: bold;
}
</style>

<!-- STATS CARDS -->
<div class="row mb-4">

  <div class="col-md-4">
    <div class="card card-hover bg-primary text-white p-3">
      <h6>Total Patients</h6>
      <h2>
        <?php
        $res = $conn->query("SELECT COUNT(*) AS total FROM patients");
        echo $res->fetch_assoc()['total'];
        ?>
      </h2>
    </div>
  </div>

  <div class="col-md-4">
    <div class="card card-hover bg-success text-white p-3">
      <h6>Total Doctors</h6>
      <h2>
        <?php
        $res = $conn->query("SELECT COUNT(*) AS total FROM doctors");
        echo $res->fetch_assoc()['total'];
        ?>
      </h2>
    </div>
  </div>

  <div class="col-md-4">
    <div class="card card-hover bg-warning text-dark p-3">
      <h6>Total Revenue</h6>
      <h2>
        <?php
        $res = $conn->query("SELECT SUM(total_amount) AS total FROM bills");
        echo $res->fetch_assoc()['total'] ?? 0;
        ?>
      </h2>
    </div>
  </div>

</div>

<!-- QUICK ACTIONS -->
<div class="card p-4 mb-4">
  <h5 class="mb-3">Quick Actions</h5>

  <div class="row g-3">

    <div class="col-md-3">
      <a href="add_patient.php" class="btn btn-primary quick-btn">Add Patient</a>
    </div>

    <div class="col-md-3">
      <a href="add_doctor.php" class="btn btn-success quick-btn">Add Doctor</a>
    </div>

    <div class="col-md-3">
      <a href="book_appointment.php" class="btn btn-warning quick-btn">Appointments</a>
    </div>

    <div class="col-md-3">
      <a href="generate_bill.php" class="btn btn-danger quick-btn">Generate Bill</a>
    </div>

  </div>
</div>

<!-- RECENT PATIENTS -->
<div class="card p-4">
  <h5 class="mb-3">Recent Patients</h5>

  <table class="table table-striped">
    <tr>
      <th>Name</th>
      <th>Phone</th>
    </tr>

    <?php
    $res = $conn->query("SELECT * FROM patients ORDER BY patient_id DESC LIMIT 5");

    while($row = $res->fetch_assoc()){
      echo "<tr>
        <td>{$row['first_name']} {$row['last_name']}</td>
        <td>{$row['phone']}</td>
      </tr>";
    }
    ?>
  </table>

</div>

<?php include("footer.php"); ?>