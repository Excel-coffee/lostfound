<?php
$servername = "localhost";
$username = "root";
$password = "";
$database = "lostfound";

$conn = new mysqli($servername, $username, $password, $database);
if(!$conn){
    die("Error Connecting" . $conn->connect_error);
    } else {
        echo "Connected";
    }

    $sql = "SELECT * FROM tb_claim";
    $result = $conn->query($sql);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Lost and Found System</title>
    <style>
        body{
            padding: 0px;
            margin: 0px;
            width:100%;
            display:flex;
            font-family: Arial, sans-serif;
        }

        /* Sidebar Styles */
        .sidebar {
            width: 250px;
            background: #2c3e50;
            color: white;
            height: 100vh;
            padding: 20px 0;
            position: fixed;
            left: 0;
            top: 0;
        }

        .sidebar-header {
            text-align: center;
            padding: 20px;
            border-bottom: 1px solid #34495e;
        }

        .sidebar-header h3 {
            margin: 0;
            color: white;
        }

        .sidebar-menu {
            list-style: none;
            padding: 0;
            margin: 20px 0;
        }

        .sidebar-menu li {
            padding: 0;
        }

        .sidebar-menu a {
            display: block;
            color: white;
            text-decoration: none;
            padding: 15px 25px;
            transition: background 0.3s;
            border-bottom: 1px solid #34495e;
        }

        .sidebar-menu a:hover {
            background: #34495e;
        }

        .sidebar-menu .logout {
            margin-top: 20px;
            border-top: 1px solid #34495e;
            padding-top: 20px;
        }

        .sidebar-menu .logout a {
            color: #e74c3c;
            border-bottom: none;
        }

        .sidebar-menu .logout a:hover {
            background: #c0392b;
        }

        /* Main Content Styles */
        .main-content {
            margin-left: 250px;
            padding: 20px;
            width: calc(100% - 250px);
        }

        h1{
            text-align: center;
            font-size:30px; 
            padding: 2px;
            margin-top: 0;
        }

        .claim-table {
            width: 100%;
            border-collapse: collapse;
            margin: 20px 0;
            border: 2px solid #2c3e50;
        }

        .claim-table th,
        .claim-table td {
            border: 1px solid #34495e;
            padding: 12px;
            text-align: left;
        }

        .claim-table th {
            background-color: #2c3e50;
            color: white;
            border: 1px solid #34495e;
        }

        .claim-table td {
            background-color: #f9f9f9;
            border: 1px solid #ddd;
        }

        .claim-table tr:nth-child(even) td {
            background-color: #f2f2f2;
        }

        .claim-table tr:hover td {
            background-color: #e8f4f8;
            border: 1px solid #3498db;
        }

        .btn-small {
            background: #27ae60;
            color: white;
            border: none;
            padding: 8px 15px;
            border-radius: 4px;
            cursor: pointer;
            margin-right: 5px;
        }

        .btn-delete {
            background: #e74c3c;
            color: white;
            border: none;
            padding: 8px 15px;
            border-radius: 4px;
            cursor: pointer;
        }

        .btn-small:hover {
            background: #219a52;
        }

        .btn-delete:hover {
            background: #c0392b;
        }
    </style>
</head>
<body>
    
    <div class="sidebar">
        <div class="sidebar-header">
            <h3>Lost & Found</h3>
            <p>Admin Panel</p>
        </div>
        
        <ul class="sidebar-menu">
            <li><a href="">🏠 Dashboard</a></li>
            <li><a href="lost-items.php">📦 Lost Items</a></li>
            <li><a href="found-items.php">🔍 Found Items</a></li>
            <li><a href="claimed-reports.php">📋 Claims</a></li>
            <li><a href="#">⚙️ Settings</a></li>
            <li class="logout"><a href="#">🚪 Logout</a></li>
        </ul>
    </div>

    <!-- Main Content -->
    <div class="main-content">
        <h1>Claim Management</h1>
        
        <?php
        if($result && $result->num_rows > 0){
            echo "<table class='claim-table'>
                <thead>
                    <tr>
                        <th>CLAIM ID</th>
                        <th>Student ID</th>
                        <th>Full Name</th>
                        <th>Phone Number</th>
                        <th>Verification Method</th>
                        <th>Item ID</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>";
            
            while($rows = $result->fetch_assoc()){
                echo "<tr>
                    <td><strong>" . $rows['claim_id'] . "</strong></td>
                    <td>" . $rows['student_id'] . "</td>
                    <td>" . $rows['fullname'] . "</td>
                    <td>" . $rows['phone_number'] . "</td>
                    <td>" . $rows['verification_method'] . "</td>
                    <td>" . $rows['item_id'] . "</td>
                    <td>
                        <button type='button' class='btn-small'>✅ Process</button>
                        <button type='button' class='btn-delete'>Complete</button>
                    </td>
                </tr>";
            }
            
            echo "</tbody></table>";
        } else {
            echo "<p>No claims found in the database.</p>";
        }
        ?>
    </div>
</body> 
</html>