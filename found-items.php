<?php
$servername = "localhost";
$username = "root";
$password = "";
$database = "lostfound";

$conn = new mysqli($servername, $username, $password, $database);
if (!$conn) {
    die("Connection Failed" . $conn->connect_error);
}

// Handle form submission
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['add_item'])) {
    $item_name = $_POST['item_name'];
    $description = $_POST['description'];
    $category = $_POST['category'];
    $location_found = $_POST['location_found'];
    $reported_by = $_POST['reported_by'];
    $date_found = $_POST['date_found'];
    $status = 'found';
    
    $stmt = $conn->prepare("INSERT INTO items (item_name, description, category, location_found, reported_by, date_found, status) VALUES (?, ?, ?, ?, ?, ?, ?)");
    $stmt->bind_param("sssssss", $item_name, $description, $category, $location_found, $reported_by, $date_found, $status);
    
    if ($stmt->execute()) {
        $success_message = "Item added successfully!";
    } else {
        $error_message = "Error: " . $stmt->error;
    }
    $stmt->close();
}

$sql = "SELECT * FROM items where status = 'found'";
$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <style>
    .found_items {
        border: 1px solid black;
        width: 100%;
        border-collapse: collapse;
    }

    .main {
        display: flex;
        min-height: 100vh;
    }

    h1 {
        text-align: center;
        font-size: 30px;
    }

    .found_items thead {
        border: 1px solid black;
        font-weight: bold;
    }

    .found_items td {
        border: 1px solid black;
        padding: 5px;
    }

    .content {
        width: 100%;
        margin-left: 260px;
        padding: 20px;
    }

    .sidebar {
        width: 260px;
    }
    
    /* Add Item Button Styles */
    .add-item-btn {
        background-color: #4CAF50;
        color: white;
        padding: 10px 20px;
        border: none;
        border-radius: 5px;
        cursor: pointer;
        font-size: 16px;
        margin-bottom: 20px;
        float: right;
        margin-right: 20px;
        text-decoration: none;
        display: inline-block;
    }

    .add-item-btn:hover {
        background-color: #45a049;
    }
    
    /* Form Styles */
    .add-item-form {
        display: none;
        position: fixed;
        top: 50%;
        left: 50%;
        transform: translate(-50%, -50%);
        background: white;
        padding: 20px;
        border: 2px solid #ccc;
        border-radius: 10px;
        box-shadow: 0 0 20px rgba(0,0,0,0.2);
        z-index: 1000;
        width: 400px;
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
        background-color: #4CAF50;
        color: white;
        padding: 10px 20px;
        border: none;
        border-radius: 5px;
        cursor: pointer;
        width: 100%;
        font-size: 16px;
    }
    
    .submit-btn:hover {
        background-color: #45a049;
    }
    
    /* Messages */
    .message {
        padding: 10px;
        margin: 10px 0;
        border-radius: 4px;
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
    
    /* Checkbox for showing form */
    .show-form-checkbox {
        display: none;
    }
    
    .show-form-checkbox:checked ~ .add-item-form {
        display: block;
    }
    
    .show-form-checkbox:checked ~ .overlay {
        display: block;
    }
    
    .overlay {
        display: none;
        position: fixed;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        background: rgba(0,0,0,0.5);
        z-index: 999;
    }
    
    .form-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 20px;
    }
    
    .form-header h3 {
        margin: 0;
    }
    
    .close-btn {
        background: none;
        border: none;
        font-size: 24px;
        cursor: pointer;
        color: #666;
    }
    
    .close-btn:hover {
        color: #000;
    }
    </style>
</head>
<body>
    <input type="checkbox" id="showForm" class="show-form-checkbox">
    
    <div class="overlay"></div>
    
    <div class="add-item-form">
        <div class="form-header">
            <h3>Add New Found Item</h3>
            <label for="showForm" class="close-btn">×</label>
        </div>
        <form method="POST" action="">
            <div class="form-group">
                <label for="item_name">Item Name:</label>
                <input type="text" id="item_name" name="item_name" required>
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
                <label for="description">Description:</label>
                <textarea id="description" name="description" rows="3" required></textarea>
            </div>
            
            <div class="form-group">
                <label for="location_found">Location Found:</label>
                <input type="text" id="location_found" name="location_found" required>
            </div>
            
            <div class="form-group">
                <label for="reported_by">Reported By:</label>
                <input type="text" id="reported_by" name="reported_by" required>
            </div>
            
            <div class="form-group">
                <label for="date_found">Date Found:</label>
                <input type="date" id="date_found" name="date_found" required>
            </div>
            
            <input type="hidden" name="status" value="found">
            
            <button type="submit" name="add_item" class="submit-btn">Add Item</button>
        </form>
    </div>

    <div class="main">
        <?php include 'sidebar.php'?>
        <div class="content">
            <?php 
            // Display success/error messages
            if (isset($success_message)) {
                echo '<div class="message success">' . $success_message . '</div>';
            }
            if (isset($error_message)) {
                echo '<div class="message error">' . $error_message . '</div>';
            }
            ?>
            
            <label for="showForm" class="add-item-btn">+ Add Found Item</label>
            
            <?php 
            echo '<h1>Found Items</h1>';
            if($result && $result->num_rows > 0){
                echo "<table class='found_items'>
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
            }
            
            echo '</tbody>
                </table>';
            ?>
        </div>
    </div>
</body>
</html>