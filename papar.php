<?php
session_start();

if(!isset($_SESSION['biodata'])) {
    echo "No biodata found.";
    exit();
}

$data = $_SESSION['biodata'];

?>

<!DOCTYPE html>
<html>
    <head>
        <title>Student Biodata Form</title>
        <style>
            body {
                font-family: Arisl;
                background-color:#f2f2f2;
            }

            .container {
                width: 400px;
                margin:40px auto;
                background: white;
                padding: 25px;
                border-radius: 10px;
            }
        </style>
    </head>
    <body>
    <div class+"container">
        <h2>Student Biodata</h2h>
        
        <p><b>Student Name:</b>
            <?php echo htmlspecialchars($data['name']); ?>
        </p>

        <p><b>Registration Number:</b>
            <?php echo htmlspecialchars($data['registration']); ?>
        </p>

        <p><b>Course:</b>
            <?php echo htmlspecialchars($data['course']); ?>
        </p>

        <p><b>Class:</b>
            <?php echo htmlspecialchars($data['class']); ?>
        </p>

        <p><b>Email:</b>
            <?php echo htmlspecialchars($data['email']); ?>
        </p>

        <p><b>Phone Number:</b>
            <?php echo htmlspecialchars($data['phone']); ?>
        </p>

        <a href="index.php">Back to Form</a>

</div>
</body>
<html>