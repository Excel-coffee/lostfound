<?php
$servername = "localhost";
$username = "root";
$password = "";
$database = "lostfound";

$conn = new mysqli($servername, $username, $password, $database);

if(!$conn){
    die("Connection failed" . $conn->connect_error);
} else {
     echo "Connected Database";
}

$sql = "SELECT * FROM tb_claim";

$result = $conn->query($sql);



?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <style>
      .main{
        display:flex;
      }

      .sidebar{
        width:260px;
      }

      h1{
        font-weight: bold;
        text-align:center;
      }

      .content{
        margin-left:260px;
        width: 100%;
      }
          .claimed_items{
        border: 1px solid black;
        border-collapse: collapse;
        width: 100%;
      }

      .claimed_items thead{
        border: 1px solid black; 
        font-weight: bold; 
      }

      .claimed_items td{
        border: 1px solid black;
        padding:5px;    
        text-align: center;
      }
    </style>
    </style>
</head>
<body>
 <div class="main">
    <?php include 'sidebar.php';  ?>
       
    <div class="content">
      <h1>Claim Reports</h1>
       <?php 
  if($result && $result -> num_rows > 0){
      echo "<table class='claimed_items'>
        <thead>
            <tr>
                <td>Claim ID</td>
                <td>Student ID</td>
                <td>Full Name</td>
                <td>Verification Method</td>
                <td>Item ID</td>
            </tr>
        </thead>
        <tbody>";
      while($rows = $result ->fetch_assoc() ){
          echo " <tr>
                <td>" . $rows['claim_id'] . " </td>
                <td>" . $rows['student_id'] . "</td>
                <td>" . $rows['fullname'] . "</td>
                <td>" . $rows['verification_method'] . "</td>
                <td>" . $rows['item_id'] . "</td>
            </tr>";
      }
  } else {
    echo "No items at the moment";
  }

?>
    </div>
 </div>
  
 
  
           
        </tbody>
    </table>

</body>
</html>