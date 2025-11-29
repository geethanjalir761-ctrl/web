<!DOCTYPE html>
<html>
<head>
    <title>Submitted Details</title>
    <link rel="stylesheet" href="style.css">
</head>

<body>

<div class="output-box">
    <h2>Registration Successful</h2>

    <p><strong>Name:</strong> <?php echo $_POST["name"]; ?></p>
    <p><strong>Email:</strong> <?php echo $_POST["email"]; ?></p>
    <p><strong>Phone:</strong> <?php echo $_POST["phone"]; ?></p>
    <p><strong>Gender:</strong> <?php echo $_POST["gender"]; ?></p>
    <p><strong>Course:</strong> <?php echo $_POST["course"]; ?></p>
</div>

</body>
</html>