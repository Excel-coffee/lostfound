<?php
$servername = "localhost";
$username = "root";
$password = "";
$database = "lostfound";

$conn = new mysqli($servername, $username, $password, $database);
if($conn->connect_error){
    die("DB Error " . $conn->connect_error);
}

$id = isset($_GET['id']) ? intval($_GET['id']) : 0;

$result = $conn->query("SELECT * FROM items WHERE id = $id");

if(isset($_POST['submit'])){
    $student_id = $_POST['student_id'];
    $fullname = $_POST['full_name'];
    $phone_number = $_POST['phone_number'];
    $verification_method = $_POST['verification_method'];

    $conn->query("
      INSERT INTO tb_claim(student_id, fullname, phone_number, verification_method, item_id)
      VALUES('$student_id','$fullname','$phone_number','$verification_method','$id')
    ");

    echo "
    <div class='success-box'>
      ✅ Claim Report Submitted successfully.<br>
    </div>
    ";
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Claim Item</title>

<style>
*{font-family:Arial;box-sizing:border-box}

body{
  background:#eef2f7;
  margin:0;
  padding:20px;
}

.main-container{
  max-width:900px;
  margin:auto;
}

.header{
  background:#1f2937;
  color:#fff;
  padding:15px;
  border-radius:6px;
  text-align:center;
  margin-bottom:15px;
}

.card, form{
  background:white;
  padding:20px;
  border-radius:8px;
  box-shadow:0 4px 10px rgba(0,0,0,.1);
  margin-bottom:20px;
}

.card ul{list-style:none;padding:0}
.card li{padding:6px 0;border-bottom:1px solid #eee}

label{font-weight:bold; display:block; margin:10px 0 4px}
input,select{
  width:100%;
  padding:10px;
  border-radius:4px;
  border:1px solid #ccc;
}

.actions{
  margin-top:20px;
  display:flex;
  justify-content:space-between;
  align-items:center;
}

button{
  background:#22c55e;
  color:white;
  border:none;
  padding:10px 18px;
  border-radius:6px;
  cursor:pointer;
}

button:hover{background:#16a34a}

.important-notes{
  background:#e9f3ff;
  border:2px dashed #4a77d4;
  border-radius:6px;
  padding:15px;
  margin-top:20px;
}

.important-notes h4{
  margin-bottom:8px;
  color:#1d4ed8;
}

.success-box{
  background:#dcfce7;
  padding:15px;
  border-left:5px solid #22c55e;
  margin-bottom:15px;
}
</style>
</head>

<body>

<div class="main-container">

<div class="header">
  <h2>Claim Process</h2>
</div>

<?php
if($result && $result->num_rows){
  $row = $result->fetch_assoc();
  echo "
  <div class='card'>
    <h3>Item Information</h3>
    <ul>
      <li><strong>Status:</strong> {$row['status']}</li>
      <li><strong>Item:</strong> {$row['item_name']}</li>
      <li><strong>Description:</strong> {$row['description']}</li>
      <li><strong>Location:</strong> {$row['location_found']}</li>
      <li><strong>Reported By:</strong> {$row['reported_by']}</li>
      <li><strong>Date:</strong> {$row['date_found']}</li>
    </ul>
  </div>";
}
?>

<form method="POST">
  <h3>Claimant Information</h3>

  <label>Student ID</label>
  <input type="text" name="student_id" required placeholder="Enter your student ID">

  <label>Full Name</label>
  <input type="text" name="full_name" required placeholder="Enter your full name">

  <label>Phone Number</label>
  <input type="tel" name="phone_number" required placeholder="Enter your contact number">

  <label>Verification Method</label>
  <select name="verification_method" required>
    <option value="">Select how you can prove ownership</option>
    <option>Password</option>
    <option>Distinct Features</option>
    <option>Photos / Documents</option>
    <option>Receipt</option>
  </select>

  <!-- IMPORTANT NOTES -->
  <div class="important-notes">
    <h4>ℹ️ Important Notes</h4>
    <ul>
      <li>All fields are required</li>
      <li>Bring your student ID when claiming</li>
      <li>Prepare your verification method</li>
      <li>Processing time: 1–2 working days</li>
    </ul>
  </div>

  <div class="actions">
    <a href="index.php">← Back to Items</a>
    <button type="submit" name="submit">Submit Claim Request</button>
  </div>
</form>

</div>
</body>
</html>
