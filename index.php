<?php
$servername = "localhost";
$username ="root";
$password = "";
$database = "lostfound";

$conn = new mysqli($servername, $username, $password, $database);

$sql = "SELECT * FROM items";
$result = $conn->query($sql);
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Lost and Found</title>
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<style>
*{
  box-sizing:border-box;
  font-family:Arial, sans-serif;
}

body{
  margin:0;
  background:#eef2f7;
  padding:20px;
}

/* MAIN WIDTH */
.container{
  max-width:1100px;
  margin:auto;
}

/* HEADER */
.header{
  background:#1f2937;
  color:white;
  padding:15px 20px;
  border-radius:8px;
  display:flex;
  align-items:center;
  gap:15px;
  margin-bottom:20px;
}

.header img{
  height:60px;
  background:white;
  border-radius:50%;
  padding:3px;
}

.header h2{
  margin:0;
}

/* TABLE */
.table-items{
  width:100%;
  border-collapse:collapse;
  background:white;
  border-radius:8px;
  overflow:hidden;
  box-shadow:0 4px 10px rgba(0,0,0,0.1);
}

.table-items thead{
  background:#22c55e;
  color:white;
  font-weight:bold;
}

.table-items td{
  padding:10px;
  border-bottom:1px solid #eee;
  text-align:center;
}

.table-items tbody tr:hover{
  background:#f1f5f9;
}

/* BUTTON */
button{
  background:#1f2937;
  color:#ffd600;
  border:none;
  padding:8px 14px;
  border-radius:6px;
  cursor:pointer;
  font-weight:bold;
}

button:hover{
  background:#374151;
}

/* EMPTY */
.empty{
  text-align:center;
  padding:20px;
  font-size:18px;
  color:#555;
}
</style>
</head>

<body>

<div class="container">

<!-- HEADER WITH EMBEDDED LOGO -->
<div class="header">
<img src="pit.png" alt="PIT Logo">
<h2>Palompon Institute of Technology – Lost & Found</h2>
</div>

<?php
if($result && $result->num_rows > 0){

echo "
<table class='table-items'>
  <thead>
    <tr>
      <td>Status</td>
      <td>Item Name</td>
      <td>Description</td>
      <td>Category</td>
      <td>Location</td>
      <td>Reported By</td>
      <td>Date</td>
      <td>Action</td>
    </tr>
  </thead>
  <tbody>
";

while($rows = $result->fetch_assoc()){
echo "
<tr>
  <td>{$rows['status']}</td>
  <td>{$rows['item_name']}</td>
  <td>{$rows['description']}</td>
  <td>{$rows['category']}</td>
  <td>{$rows['location_found']}</td>
  <td>{$rows['reported_by']}</td>
  <td>{$rows['date_found']}</td>
  <td>
    <button onclick=\"window.location.href='claim.php?id={$rows['id']}'\">
      CLAIM
    </button>
  </td>
</tr>
";
}

echo "
  </tbody>
</table>";

}else{
  echo "<div class='empty'>No items available</div>";
}
?>

</div>
</body>
</html>
