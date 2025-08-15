<?php
require_once('dbh.php');

if (isset($_POST['mailuid'], $_POST['pwd'])) {
    $email = mysqli_real_escape_string($conn, $_POST['mailuid']);
    $password = mysqli_real_escape_string($conn, $_POST['pwd']);

    // Get employee row
    $sql = "SELECT id, password FROM `employee` WHERE email = '$email' LIMIT 1";
    $result = mysqli_query($conn, $sql);

    if ($result && mysqli_num_rows($result) === 1) {
        $employee = mysqli_fetch_assoc($result);

        // For plain text passwords (not recommended)
        if ($employee['password'] === $password) {
            $empid = $employee['id'];
            header("Location: ../eloginwel.php?id=$empid");
            exit;
        } else {
            echo "<script>alert('Invalid Email or Password'); history.back();</script>";
        }
    } else {
        echo "<script>alert('Invalid Email or Password'); history.back();</script>";
    }
}
?>
