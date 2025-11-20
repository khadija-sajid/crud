<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
     <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
     <link rel="stylesheet" href="/styles.css">
    <title>Form</title>
    <style>
* {
   box-sizing: border-box;
}

.container {
    background-color: skyblue;
    border-radius: 12px;
    padding: 25px;
    width: 70%;
}

h1 {
    background-color: blue;
    padding: 20px;
    color: white;
    border-radius: 8px;
  
}

.btn-primary {
    background-color: #0056b3;
    border: none;
    font-size: 18px;
    font-weight: 600;
    padding: 10px 30px;
    border-radius: 30px;
  
}

.btn-primary:hover {
    background-color: #003d80;
 
}
    </style>




</head>
<body class="bg-light">

    <form method="post" action="">
        <div class="container border mt-5">
        <div class="row mb-4 text-center">
        <h1>Update FORM</h1>
        </div>

<?php

$conn = mysqli_connect('localhost','root','','crud') or die('Connection Failed');
$stud_id=$_GET['id']; 
$sql = "SELECT * FROM student WHERE sid={$stud_id}"; 
$result = mysqli_query($conn, $sql) or die('Query Unsuccessful'); 
if (mysqli_num_rows($result) > 0) {
     while ($row = mysqli_fetch_assoc($result)) {




?>



<div class="row mb-3">

    <div class="col col-sm">
         
        <label for="name" class="form-label fw-bold">Name</label>
         <input type="hidden" class="form-control" id="sid" name="sid" placeholder="Enter your name" value= "<?php echo $row['sid']?>">
        <input type="text" class="form-control" id="name" name="name" placeholder="Enter your name" value= "<?php echo $row['sname']?>">
    </div>

    <div class="col col-sm">
        <label for="address" class="form-label fw-bold">Address</label>
        <input type="text" class="form-control" id="address" name="address" placeholder="Enter your address" value= "<?php echo $row['saddress']?>">
    </div>

    <div class="col col-sm">
        <label for="class" class="form-label fw-bold">Class</label><br>

     <?php
$sql1 = "SELECT DISTINCT sclass FROM student";
$result1 = mysqli_query($conn, $sql1) or die('Query Unsuccessful');

if (mysqli_num_rows($result1) > 0) {
    echo '<select id="class" class="form-select" name="class">
            <option value="" disabled>Select Class</option>';

    while ($row1 = mysqli_fetch_assoc($result1)) {
        if ($row['sclass'] == $row1['sclass']) {
            $select = 'selected';
        } else {
            $select = '';
        }

        echo "<option {$select} value='{$row1['sclass']}'>{$row1['sclass']}</option>";
    }

    echo '</select>';
}
?>


    </div>

    <div class="col col-sm">
        <label for="phone" class="form-label fw-bold">Phone Number</label>
        <input type="tel" name="phone" class="form-control" id="phone" maxlength="12" placeholder="0000-0000000" value= "<?php echo $row['sphone']?>">
    </div>
</div>


<div class="row mt-4 mb-4 text-center">
    <div class="col">
        <button type="submit" class="btn btn-primary" value='Update'> Update Record</button>
    </div>
</div>

</div>
</form>


     <?php 
     }
    }
     
     ?>

    
</body>
</html>


<?php

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $stud_id = $_POST['sid']; 
    $name = $_POST['name'];
    $address = $_POST['address'];
    $class = $_POST['class'];
    $phone = $_POST['phone'];

    $conn = mysqli_connect('localhost','root','','crud') or die('Connection Failed');

    
    $sql = "UPDATE student 
            SET sname='{$name}', saddress='{$address}', sclass='{$class}', sphone='{$phone}' 
            WHERE sid={$stud_id}";

    $result = mysqli_query($conn, $sql) or die('Query Unsuccessful');
    header("Location: http://localhost/crud/index.php");

    mysqli_close($conn);

  
}


?>