<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Student Management System</title>
    <style>
        /* General Styles */
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            margin: 0;
            background: #f4f7f6;
            color: #333;
        }

        /* Animated Header Section */
        header {
            background: linear-gradient(135deg, #1e3c72 0%, #2a5298 100%);
            color: white;
            padding: 60px 20px;
            text-align: center;
            animation: fadeInDown 1s ease-out;
        }

        @keyframes fadeInDown {
            from { opacity: 0; transform: translateY(-20px); }
            to { opacity: 1; transform: translateY(0); }
        }

        /* Navigation / Dropdown Menu */
        nav {
            background: #333;
            display: flex;
            justify-content: center;
            position: sticky;
            top: 0;
            z-index: 1000;
        }

        .dropdown {
            position: relative;
            display: inline-block;
        }

        .dropbtn {
            background-color: #333;
            color: white;
            padding: 16px 25px;
            font-size: 16px;
            border: none;
            cursor: pointer;
            transition: 0.3s;
        }

        .dropdown:hover .dropbtn {
            background-color: #4CAF50;
        }

        .dropdown-content {
            display: none;
            position: absolute;
            background-color: #f9f9f9;
            min-width: 200px;
            box-shadow: 0px 8px 16px rgba(0,0,0,0.2);
            z-index: 1;
        }

        .dropdown-content a {
            color: black;
            padding: 12px 16px;
            text-decoration: none;
            display: block;
            transition: 0.2s;
        }

        .dropdown-content a:hover {
            background-color: #ddd;
            padding-left: 25px; /* Slight slide effect */
        }

        .dropdown:hover .dropdown-content {
            display: block;
        }

        /* Excellence Gallery Section */
        .container {
            max-width: 1000px;
            margin: 40px auto;
            padding: 0 20px;
            text-align: center;
        }

        .gallery {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 20px;
            margin-top: 30px;
        }

        .gallery-item {
            overflow: hidden;
            border-radius: 10px;
            box-shadow: 0 4px 8px rgba(0,0,0,0.1);
            transition: transform 0.3s ease;
        }

        .gallery-item:hover {
            transform: scale(1.05);
        }

        .gallery-item img {
            width: 100%;
            height: 200px;
            object-fit: cover;
        }
    </style>
</head>
<body>

<header>
    <h1>Student Management System</h1>
    <p>Empowering Excellence Through Organized Data</p>
</header>

<nav>
    <div class="dropdown">
        <button class="dropbtn">Manage Records ▼</button>
        <div class="dropdown-content">
            <a href="insert.php">Insert Student Data</a>
            <a href="update.php">Update Student Data</a>
            <a href="delete.php">Delete Student Data</a>
            <a href="view.php">View Student Data</a>
            <a href="search.php">Search Student Data</a>
        </div>
    </div>
    <!-- You can add more menu items here -->
</nav>

<div class="container">
    <h2>Better Data, Better Education.</h2>
    <p>“Managing Students, Simplifying Education.”</p>
    
    <div class="gallery">
        <!-- Using placeholder images for demonstration -->
        <div class="gallery-item">
            <img src="https://image2url.com/r2/default/images/1773583249874-2e6e2a12-1870-4e42-8cc2-ab638ad64a00.jpg" alt="Students Studying">
        </div>
        <div class="gallery-item">
            <img src="https://image2url.com/r2/default/images/1773583279325-3cf11830-1cf9-41cd-b7e8-394a953e04c2.jpg" alt="Graduation Excellence">
        </div>
        <div class="gallery-item">
            <img src="https://image2url.com/r2/default/images/1773583304052-e02f4c74-868e-486f-8ecf-1283f5e21d30.jpg" alt="Teamwork">
        </div>
    </div>
</div>

</body>
</html>
