<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>View Students</title>

<style>
    body {
        font-family: Arial, sans-serif;
        background: linear-gradient(135deg, #fafafa, #eff0f1);
        margin: 0;
        padding: 20px;
        color: #333;
    }

    h1 {
        text-align: center;
        color: black;
    }

    .table-container {
        background: white;
        padding: 20px;
        border-radius: 10px;
        max-width: 900px;
        margin: auto;
        box-shadow: 0 10px 25px rgba(0,0,0,0.2);
    }

    table {
        width: 100%;
        border-collapse: collapse;
        margin-top: 15px;
    }

    th {
        background: #185a9d;
        color: white;
        padding: 10px;
    }

    td {
        padding: 10px;
        text-align: center;
        border-bottom: 1px solid #ddd;
    }

    tr:hover {
        background: #f2f2f2;
    }

    .count {
        text-align: center;
        margin-top: 15px;
        font-weight: bold;
    }
</style>
</head>

<body>

<h1>Student Records</h1>

<div class="table-container">

<?php
$con = mysqli_connect("sql12.freesqldatabase.com", "sql12820575", "M2WpCbhUfk", "sql12820575") or die("Connection Failed");

$q = "SELECT * FROM students";
$result = mysqli_query($con, $q);

$count = 0;
?>

<table>
    <tr>
        <th>ID</th>
        <th>Name</th>
        <th>Email</th>
        <th>Course</th>
        <th>Fees</th>
    </tr>

<?php
if(mysqli_num_rows($result) > 0)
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
else
{
    echo "<tr><td colspan='5'>No Records Found</td></tr>";
}
?>

</table>

<div class="count">
    <?php echo "Total Records: " . $count; ?>
</div>

</div>

</body>
</html>