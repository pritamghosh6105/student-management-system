<!DOCTYPE html>
<html lang="en">
<head>
      <meta charset="UTF-8">
      <meta name="viewport" content="width=device-width, initial-scale=1.0">
      <title>Document</title>
</head>
<style>body{
    font-family: Arial, sans-serif;
    background-color: #f2f2f2;
    margin:0;
    padding:0;
}

.form-container{
    width:400px;
    margin:80px auto;
    padding:30px;
    background:white;
    border-radius:10px;
    box-shadow:0px 0px 10px rgba(0,0,0,0.2);
}

h2{
    text-align:center;
    margin-bottom:20px;
}

.input-group{
    margin-bottom:15px;
}

label{
    display:block;
    margin-bottom:5px;
    font-weight:bold;
}

input{
    width:100%;
    padding:8px;
    border:1px solid #ccc;
    border-radius:5px;
}

.btn{
    width:100%;
    padding:10px;
    background-color:#007bff;
    color:white;
    border:none;
    border-radius:5px;
    font-size:16px;
    cursor:pointer;
}

.btn:hover{
    background-color:#0056b3;
}
</style>
<body>

<?php

$con = new mysqli("sql12.freesqldatabase.com", "sql12820575", "M2WpCbhUfk", "sql12820575") or die("Connection Failed");
echo "Connected Successfully";

if(!$con)
{
   echo "Connection Failed";

}

if(isset($_POST['submit']))
{
$id     = $_POST['id'];
$name   = $_POST['name'];
$email  = $_POST['email'];
$course = $_POST['course'];
$fees   = $_POST['fees'];

$sql = "INSERT INTO students VALUES ('$id', '$name', '$email', '$course', '$fees')";



$result = mysqli_query($con, $sql);

$c = mysqli_affected_rows($con);

if($c>0)
{
echo "<br> Record Inserted Successfully";
}
else
{
echo "<br> Record Inserted Unsuccessfully";
}
}
?>

<div class="form-container">
<h2>Student Registration</h2>

<form method="POST">

<div class="input-group">
<label>ID</label>
<input type="text" name="id" required>
</div>

<div class="input-group">
<label>Name</label>
<input type="text" name="name" required>
</div>

<div class="input-group">
<label>Email</label>
<input type="email" name="email" required>
</div>

<div class="input-group">
<label>Course</label>
<input type="text" name="course" required>
</div>

<div class="input-group">
<label>Fees</label>
<input type="number" step="0.01" name="fees" required>
</div>

<input type="submit" name="submit" value="Register Student" class="btn">

</form>
</div>

</body>
</html>