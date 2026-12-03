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

            input {
                width: 100%;
                padding: 10px;
                margin: 8px 0 15px;
                box-sizing:border-box;
            }
            
            button {
                background-color:#4CAF50;
                color: white;
                padding: 10px;
                border: none;
                width:100%;
            }
        </style>
    </head>
    <body>

    <div class="container">
        <h2>Student Biodata Form</h2>

        <form action="proses.php" method="POST">

        <label>Student Name:</label>
        <input type="text" name="name" required>

        <label>Registration Number:</label>
        <input type="text" name="registration" required>

        <label>Course:</label>
        <input type="text" name="course" required>

        <label>Class:</label>
        <input type="text" name="class" required>

        <label>Email:</label>
        <input type="email" name="email" required>

        <label>Phone Number:</label>
        <input type="text" name="phone" required>

        <button type="submit">Submit</button>
</form>

</div>
</body>
</html>
