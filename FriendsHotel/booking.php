<?php
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $username = $_POST['username'];
    $phone = $_POST['phone'];
    $datein = $_POST['datein'];
    $dateout = $_POST['dateout'];

    // Process the data (e.g., save to database, send email, etc.)
    echo "Full Name: $username<br>";
    echo "Phone: $phone<br>";
    echo "Check-in Date: $datein<br>";
    echo "Check-out Date: $dateout<br>";
}
?>