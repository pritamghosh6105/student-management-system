<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Update Student</title>

    <style>
        body {
            font-family: Arial, sans-serif;
            background: linear-gradient(135deg, #e6e6e6, #fafafa);
            margin: 0;
            height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
        }

        .container {
            background: #fff;
            padding: 30px;
            width: 380px;
            border-radius: 12px;
            box-shadow: 0 10px 25px rgba(0,0,0,0.2);
        }

        h2 {
            text-align: center;
            color: #333;
            margin-bottom: 20px;
        }

        label {
            font-weight: bold;
            color: #555;
        }

        input[type="text"] {
            width: 100%;
            padding: 10px;
            margin-top: 6px;
            margin-bottom: 15px;
            border: 1px solid #ccc;
            border-radius: 6px;
            transition: 0.3s;
        }

        input[type="text"]:focus {
            border-color: #667eea;
            box-shadow: 0 0 5px rgba(102,126,234,0.5);
            outline: none;
        }

        input[type="submit"] {
            width: 100%;
            padding: 12px;
            background: #2437df;
            color: white;
            border: none;
            border-radius: 6px;
            font-size: 16px;
            cursor: pointer;
            transition: 0.3s;
        }

        input[type="submit"]:hover {
            background: #2336e7;
        }

        .msg {
            text-align: center;
            margin-top: 15px;
            font-weight: bold;
        }
      
        .success {
                  color: green;
            }
            .error {
                  color: red;
            }
      

        select {
    width: 100%;
    padding: 10px;
    margin-top: 6px;
    margin-bottom: 15px;
    border: 1px solid #ccc;
    border-radius: 6px;
    background: white;
    font-size: 14px;
}

select:focus {
    border-color: #667eea;
    box-shadow: 0 0 5px rgba(102,126,234,0.5);
    outline: none;
}
    </style>
</head>

<body>

<div class="container">
    <h2>Update Student Record</h2>

    <form method="POST">
        
        <label>Enter Student ID:</label>
        <input type="text" name="t1" required>

        <label>Field Name:</label>
       <select name="t2" required>
       <option value="">-- Select Field --</option>
       <option value="name">Name</option>
       <option value="email">Email</option>
       <option value="course">Course</option>
      <option value="fees">Fees</option>
      </select>


      
        <label>New Value:</label>
        <input type="text" name="t3" required>

        <input type="submit" value="Update Record">
    </form>

    <div class="msg">
    <?php
    $con = mysqli_connect("sql12.freesqldatabase.com", "sql12820575", "M2WpCbhUfk", "sql12820575") or die("Connection Failed");

    if(isset($_POST['t1'], $_POST['t2'], $_POST['t3']))
    {
        $id = $_POST['t1'];
        $fmn = $_POST['t2'];
        $uval = $_POST['t3'];

        $q = "UPDATE students SET $fmn='$uval' WHERE id='$id'";
        $result = mysqli_query($con, $q);

        if(mysqli_affected_rows($con) > 0)
        {
            echo "<span class='success'>Record Updated Successfully</span>";
        }
        else
        {
            echo "<span class='error'>Record Updated Unsuccessfully</span>";
        }
    }
    ?>
    </div>

</div>

</body>
</html>