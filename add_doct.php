<?php include("config/db.php"); ?>

<!DOCTYPE html>
<html>
<head>
  <title>Add Doctor</title>
</head>
<body>

<h2>Add Doctor</h2>

<form method="POST">
  <input type="text" name="first_name" placeholder="First Name" required><br><br>
  <input type="text" name="last_name" placeholder="Last Name"><br><br>
  <input type="text" name="specialization" placeholder="Specialization"><br><br>
  <input type="text" name="phone" placeholder="Phone"><br><br>
  <input type="number" name="fee" placeholder="Consultation Fee" required><br><br>
  
  <button type="submit" name="submit">Add Doctor</button>
</form>

<?php
if(isset($_POST['submit'])) {
    $first = $_POST['first_name'];
    $last = $_POST['last_name'];
    $spec = $_POST['specialization'];
    $phone = $_POST['phone'];
    $fee = $_POST['fee'];

    $sql = "INSERT INTO doctors (first_name, last_name, specialization, phone, consultation_fee)
            VALUES ('$first', '$last', '$spec', '$phone', '$fee')";

    if($conn->query($sql)) {
        echo "<p style='color:green;'>Doctor added successfully!</p>";
    } else {
        echo "Error: " . $conn->error;
    }
}
?>

</body>
</html>