
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Search Student</title>

<style>
    body {
        font-family: Arial;
        background: linear-gradient(135deg, #fafafa, #ebecf0);
        margin: 0;
        padding: 20px;
    }

    .container {
        max-width: 700px;
        margin: auto;
        background: white;
        padding: 25px;
        border-radius: 10px;
        box-shadow: 0 10px 25px rgba(0,0,0,0.2);
    }

    h2 {
        text-align: center;
    }

    input[type="text"] {
        width: 70%;
        padding: 10px;
        border-radius: 5px;
        border: 1px solid #ccc;
    }

    input[type="submit"] {
        padding: 10px 15px;
        background: #5b86e5;
        color: white;
        border: none;
        border-radius: 5px;
        cursor: pointer;
    }

    input[type="submit"]:hover {
        background: #3f5bd8;
    }

    table {
        width: 100%;
        margin-top: 20px;
        border-collapse: collapse;
    }

    th {
        background: #5b86e5;
        color: white;
        padding: 10px;
    }

    td {
        padding: 10px;
        text-align: center;
        border-bottom: 1px solid #ddd;
    }

    .msg {
        text-align: center;
        margin-top: 10px;
        font-weight: bold;
    }
</style>

</head>
<body>

<div class="container">
    <h2>Search Student</h2>

    <form method="POST">
        <input type="text" name="t1" placeholder="Enter Student ID" required>
        <input type="submit" value="Search">
    </form>

    <table>
        <tr>
            <th>ID</th>
            <th>Name</th>
            <th>Email</th>
            <th>Course</th>
            <th>Fees</th>
        </tr>

        <?php
$con = mysqli_connect("sql12.freesqldatabase.com", "sql12820575", "M2WpCbhUfk", "sql12820575") or die("Connection Failed");

$count = 0;
$rno = "";

if(isset($_POST['t1']))
{
    $rno = $_POST['t1'];

    $q = "SELECT * FROM students WHERE id='$rno'";
    $result = mysqli_query($con, $q);
}
?>

<?php
if(isset($result) && mysqli_num_rows($result) > 0)
{
    while($row = mysqli_fetch_assoc($result))
    {
        echo "<tr>";
        echo "<td>".$row['id']."</td>";
        echo "<td>".$row['name']."</td>";
        echo "<td>".$row['email']."</td>";
        echo "<td>".$row['course']."</td>";
        echo "<td>".$row['fees']."</td>";
        echo "</tr>";
        $count++;
    }
}
else if(isset($_POST['t1']))
{
    echo "<tr><td colspan='5'>No Records Found</td></tr>";
}
?>

    </table>

    <div class="msg">
        <?php echo "Total Records: " . $count; ?>
    </div>
</div>

</body>
</html>