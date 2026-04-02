<?php
session_start();
include("config/db.php");

if(!isset($_SESSION['user'])) {
    header("Location: login.php");
}
?>

<!DOCTYPE html>
<html>
<head>
  <title>Hospital System</title>

  <!-- Bootstrap -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

  <style>
    body {
      background: #f4f6f9;
    }

    .sidebar {
      height: 100vh;
      background: #2f353a;
      color: white;
      padding: 20px;
    }

    .sidebar a {
      color: #ddd;
      display: block;
      padding: 10px;
      text-decoration: none;
      font-size: 16px;
    }

    .sidebar a:hover {
      background: #3e444a;
      border-radius: 5px;
      color: white;
    }

    .submenu a {
      font-size: 14px;
      padding-left: 25px;
      color: #bbb;
    }

    .submenu a:hover {
      color: white;
    }

    .topbar {
      background: white;
      padding: 10px 20px;
      border-bottom: 1px solid #ddd;
    }
  </style>

</head>

<body>

<div class="container-fluid">
  <div class="row">

    <!-- SIDEBAR -->
    <div class="col-md-2 sidebar">

      <h4>Hospital</h4>
      <hr>

      <a href="dashboard.php">Dashboard</a>

      <!-- PATIENTS -->
      <a data-bs-toggle="collapse" href="#patientMenu">
        Patients ▼
      </a>
      <div class="collapse submenu" id="patientMenu">
        <a href="add_patient.php">Add Patient</a>
        <a href="view_patients.php">View Patients</a>
      </div>

      <!-- DOCTORS -->
      <a data-bs-toggle="collapse" href="#doctorMenu">
        Doctors ▼
      </a>
      <div class="collapse submenu" id="doctorMenu">
        <a href="add_doctor.php">Add Doctor</a>
        <a href="view_doctors.php">View Doctors</a>
      </div>

      <!-- APPOINTMENTS -->
      <a data-bs-toggle="collapse" href="#appointmentMenu">Appointments ▼</a>
<div class="collapse submenu" id="appointmentMenu">
  <a href="book_appointment.php">Add Appointment</a>
  <a href="view_appointments.php">View Appointments</a>
</div>

      <!-- PRESCRIPTIONS -->
      <a data-bs-toggle="collapse" href="#prescriptionMenu">Prescriptions ▼</a>
<div class="collapse submenu" id="prescriptionMenu">
  <a href="add_prescription.php">Add Prescription</a>
  <a href="view_prescriptions.php">View Prescriptions</a>
</div>

      <!-- BILLING -->
      <a data-bs-toggle="collapse" href="#billingMenu">
        Billing ▼
      </a>
      <div class="collapse submenu" id="billingMenu">
        <a href="generate_bill.php">Generate Bill</a>
        <a href="view_bills.php">View Bills</a>
      </div>

      <hr>

      <a href="logout.php" class="text-danger">Logout</a>

    </div>

    <!-- MAIN CONTENT -->
    <div class="col-md-10">

      <!-- TOPBAR -->
      <div class="topbar d-flex justify-content-between">
        <h5><?php echo $page_title ?? "Dashboard"; ?></h5>
        <div>
          Welcome, <?php echo $_SESSION['user']; ?>
        </div>
      </div>

      <!-- PAGE CONTENT -->
      <div class="p-4">