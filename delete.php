
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Delete Student</title>

<style>
    body {
        font-family: Arial;
        background: white;
        display: flex;
        justify-content: center;
        align-items: center;
        height: 100vh;
        margin: 0;
    }

    .container {
        background: white;
        padding: 30px;
        border-radius: 10px;
        width: 350px;
        box-shadow: 0 10px 20px rgba(0,0,0,0.2);
    }

    h2 {
        text-align: center;
    }

    input[type="text"] {
        width: 100%;
        padding: 10px;
        margin: 10px 0;
        border-radius: 5px;
        border: 1px solid #ccc;
    }

    input[type="submit"] {
        width: 100%;
        padding: 10px;
        background: red;
        color: white;
        border: none;
        border-radius: 5px;
        cursor: pointer;
    }

    input[type="submit"]:hover {
        background: darkred;
    }

    .msg {
        text-align: center;
        margin-top: 10px;
    }
</style>

</head>
<body>

<?php
$con = mysqli_connect("sql12.freesqldatabase.com", "sql12820575", "M2WpCbhUfk", "sql12820575") or die("Connection Failed");

$msg = "";

if(isset($_POST['t1']))
{
    $id = $_POST['t1'];

    $q = "DELETE FROM students WHERE id='$id'";
    $result = mysqli_query($con, $q);

    if(mysqli_affected_rows($con) > 0)
    {
        $msg = "<h3 style='color:green;'>Record Deleted Successfully</h3>";
    }
    else
    {
        $msg = "<h3 style='color:red;'>Record Not Found</h3>";
    }
}
?>

<div class="container">
    <h2>Delete Student Record</h2>

    <form method="POST">
        <label>Enter Student ID:</label>
        <input type="text" name="t1" required>

        <input type="submit" value="Delete Record" onclick="return confirm('Are you sure?')">
    </form>

    <div class="msg">
        <?php echo $msg; ?>
    </div>
</div>

</body>
</html>