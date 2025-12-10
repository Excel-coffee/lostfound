<?php  
$servername = "localhost";
$username = "root";
$password = "";
$database = "lostfound";


$conn = new mysqli($servername, $username, $password, $database);

if(!$conn){
    die("Error Connecting to database" . $conn->conn_error);
} else {
    echo "Succesfully connected";
}

$sql = "SELECT * FROM "
?>



<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <style>
        body{
            margin: 0;
        }
       .main{
         display: flex;
         
        }

        .sidebar{
            width: 260px;
        }

        .content{
            border-left: 2px solid black;
            margin-left: 250px;
            width: 100%;
            margin-top: 0px;
            padding: 0;
        }

        .header{
            margin: 0;
            padding: 5px;
            width: 100%;
            background: #2c3e50;
            height: 150px;
            display:flex;
            justify-content: center;
            align-items: center;
            margin-bottom: 20px;
        }

        h1{
            font-size: 50px;
            font-family: 'Monsterrat', sans-serif;
            color: white;
            margin: 0;
            padding: 0;
        }

        
        .cardholder{
          display: flex;
          justify-content: space-evenly;
          align-items: center;
          
        }

        .inventory-card{
          
          border: 1px solid black;
          border-radius: 3px;
          height: 100px;
          width: 100px;
          margin: 5px;
          background: lightpink;
        }

        .found-card{
         border: 1px solid black;
          border-radius: 3px;
          height: 100px;
          width: 100px;
          margin: 5px;
          background: lightpink;
        
        }

        .lost-card{
          border: 1px solid black;
          border-radius: 3px;
          height: 100px;
          width: 100px;
          margin: 5px;
         background: lightpink;
        
        }

        .card-title{
            color: #2c3e50;
            padding: 2px;
            display: flex;
            justify-content: center;
            align-items: center;
            border-bottom: 1px solid black;
        }

        .card-text{
            text-align: center;
        }

    </style>
</head>


<body>
    <div class="main">
      <?php include 'sidebar.php'; ?>
       
      <div class="content">
          <div class="header">
            <h1><strong>Dashboard</strong></h1>
          </div>

          <div class="cardholder">

              <div class="inventory-card">
                <div class="card-body">
                  <h4 class="card-title">Total Items</h4>
                  <p class="card-text">Body</p>
                </div>
                 </div>

                <div class="found-card">
                  <div class="card-body">
                    <h4 class="card-title">Found Items</h4>
                    <p class="card-text">Body</p>
                  </div>
                </div>
                 
                
                <div class="lost-card">
                  <div class="card-body">
                    <h4 class="card-title">Lost Items</h4>
                    <p class="card-text">Body</p>
                  </div>

                  
                </div>
             
          </div>
         
      </div>
       <div class="table-holder">
          <table>
             <thead>
                <tr>

                </tr>
             </thead>
          </table>
       </div>
    </div>
    <hr>

   
    
     
    
</body>
</html>

