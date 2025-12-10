<?php
$servername = "localhost";
$username = "root";
$password = "";
$database = "lostfound";

$conn = new mysqli($servername, $username, $password, $database);
if(!$conn){
 die("Connection Failed" . $conn->connect_error);
}

// Handle form submission
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['add_item'])) {
    $item_name = $_POST['item_name'];
    $description = $_POST['description'];
    $category = $_POST['category'];
    $location = $_POST['location'];
    $reported_by = $_POST['reported_by'];
    $date_found = $_POST['date_found'];
    $status = 'lost';
    
    $sql = "INSERT INTO items (item_name, description, category, location_found, reported_by, date_found, status) 
            VALUES ('$item_name', '$description', '$category', '$location', '$reported_by', '$date_found', '$status')";
    
    if ($conn->query($sql) === TRUE) {
        $success = "Item added successfully!";
    } else {
        $error = "Error: " . $conn->error;
    }
}

$sql = "SELECT * FROM items where status = 'lost'";
$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <style>
    h1 {
        text-align: center;
        font-size:30px; 
        margin: 0;
        padding: 20px 0;
    }
    .main {
        display:flex;
    }
    .lost_items {
        border: 1px solid black;
        border-collapse: collapse;
        width: 100%;
    }
    .lost_items thead {
        border: 1px solid black; 
        font-weight: bold; 
    }
    .lost_items td {
        border: 1px solid black;
        padding:5px;    
        text-align: center;
    }
    .content {
        margin-left: 260px;
        width:100%;
        padding: 20px;
        position: relative;
    }
    .sidebar {
        width:260px;
    }
    
    /* Button Container */
    .button-container {
        position: absolute;
        top: 20px;
        right: 20px;
    }
    
    /* Add Item Button */
    .add-btn {
        background-color: #007bff;
        color: white;
        padding: 10px 20px;
        border: none;
        border-radius: 5px;
        cursor: pointer;
        font-size: 16px;
    }
    .add-btn:hover {
        background-color: #0056b3;
    }
    
    /* Overlay Background */
    .overlay {
        display: none;
        position: fixed;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        background: rgba(0,0,0,0.5);
        z-index: 1000;
    }
    
    /* Form Styles */
    .add-form {
        display: none;
        position: fixed;
        top: 50%;
        left: 50%;
        transform: translate(-50%, -50%);
        background: white;
        padding: 20px;
        border-radius: 10px;
        box-shadow: 0 0 20px rgba(0,0,0,0.3);
        z-index: 1001;
        width: 400px;
        max-width: 90%;
    }
    
    /* Checkbox Hack */
    #toggle-form:checked ~ .overlay {
        display: block;
    }
    
    #toggle-form:checked ~ .add-form {
        display: block;
    }
    
    #toggle-form {
        display: none;
    }
    
    .form-group {
        margin-bottom: 15px;
    }
    .form-group label {
        display: block;
        margin-bottom: 5px;
        font-weight: bold;
    }
    .form-group input,
    .form-group select,
    .form-group textarea {
        width: 100%;
        padding: 8px;
        border: 1px solid #ddd;
        border-radius: 4px;
        box-sizing: border-box;
    }
    .submit-btn {
        background-color: #28a745;
        color: white;
        padding: 10px 20px;
        border: none;
        border-radius: 5px;
        cursor: pointer;
        font-size: 16px;
        width: 100%;
    }
    .submit-btn:hover {
        background-color: #218838;
    }
    
    /* Form Header */
    .form-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 20px;
        padding-bottom: 10px;
        border-bottom: 1px solid #ddd;
    }
    .form-header h2 {
        margin: 0;
        font-size: 20px;
    }
    .close-btn {
        background: none;
        border: none;
        font-size: 24px;
        cursor: pointer;
        color: #666;
        line-height: 1;
    }
    .close-btn:hover {
        color: #000;
    }
    
    /* Messages */
    .message {
        padding: 10px;
        margin: 10px 0;
        border-radius: 5px;
        text-align: center;
    }
    .success {
        background-color: #d4edda;
        color: #155724;
        border: 1px solid #c3e6cb;
    }
    .error {
        background-color: #f8d7da;
        color: #721c24;
        border: 1px solid #f5c6cb;
    }
    </style>
</head>

<body>
<div class="main">
    <?php include "sidebar.php"; ?>
    
    <div class="content">
        <!-- Button Container (aligned to right) -->
        <div class="button-container">
            <label for="toggle-form" class="add-btn">+ Add Lost Item</label>
        </div>
        
        <!-- Checkbox for form toggle -->
        <input type="checkbox" id="toggle-form">
        
        <!-- Overlay Background -->
        <label for="toggle-form" class="overlay"></label>
        
        <!-- Add Item Form -->
        <div class="add-form">
            <div class="form-header">
                <h2>Report Lost Item</h2>
                <label for="toggle-form" class="close-btn">×</label>
            </div>
            
            <?php 
            // Display messages
            if (isset($success)) {
                echo '<div class="message success">' . $success . '</div>';
            }
            if (isset($error)) {
                echo '<div class="message error">' . $error . '</div>';
            }
            ?>
            
            <form method="POST" action="">
                <div class="form-group">
                    <label for="item_name">Item Name:</label>
                    <input type="text" id="item_name" name="item_name" required>
                </div>
                
                <div class="form-group">
                    <label for="description">Description:</label>
                    <textarea id="description" name="description" rows="3" required></textarea>
                </div>
                
                <div class="form-group">
                    <label for="category">Category:</label>
                    <select id="category" name="category" required>
                        <option value="">Select Category</option>
                        <option value="electronics">Electronics</option>
                        <option value="documents">Documents</option>
                        <option value="clothing">Clothing</option>
                        <option value="accessories">Accessories</option>
                        <option value="other">Other</option>
                    </select>
                </div>
                
                <div class="form-group">
                    <label for="location">Last Known Location:</label>
                    <input type="text" id="location" name="location" required>
                </div>
                
                <div class="form-group">
                    <label for="reported_by">Your Name:</label>
                    <input type="text" id="reported_by" name="reported_by" required>
                </div>
                
                <div class="form-group">
                    <label for="date_found">Date Lost:</label>
                    <input type="date" id="date_found" name="date_found" required>
                </div>
                
                <button type="submit" name="add_item" class="submit-btn">Submit Lost Item Report</button>
            </form>
        </div>
        
        <h1>Lost Items</h1>
        
        <?php 
        if($result && $result->num_rows > 0){
            echo "<table class='lost_items'>
                <thead>
                    <tr>
                        <td>Item ID</td>
                        <td>Item name</td>
                        <td>Description</td>
                        <td>Category</td>
                        <td>Location</td>
                        <td>Reported by</td>
                        <td>Date Found/Lost</td>
                        <td>Report Created</td>
                    </tr>
                </thead>
                <tbody>";
            while($rows = $result->fetch_assoc()){
                echo " <tr>
                    <td>" . $rows['id'] . " </td>
                    <td>" . $rows['item_name'] . "</td>
                    <td>" . $rows['description'] . "</td>
                    <td>" . $rows['category'] . "</td>
                    <td>" . $rows['location_found'] . "</td>
                    <td>" . $rows['reported_by'] . "</td>
                    <td>" . $rows['date_found'] . "</td>
                    <td>" . $rows['created_at'] . "</td>
                </tr>";
            }
            echo '</tbody></table>';
        } else {
            echo '<p style="text-align: center; margin-top: 20px;">No lost items found.</p>';
        }
        ?>
    </div>
</div>
</body>
</html>