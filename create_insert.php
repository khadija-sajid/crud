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
        <h1>CRUD FORM</h1>
        </div>

<div class="row mb-3">
    <div class="col col-sm">
        <label for="name" class="form-label fw-bold">Name</label>
        <input type="text" class="form-control" id="name" name="sname" placeholder="Enter your name">
    </div>

    <div class="col col-sm">
        <label for="address" class="form-label fw-bold">Address</label>
        <input type="text" class="form-control" id="address" name="saddress" placeholder="Enter your address">
    </div>
</div>

<div class="row mb-3">
    <div class="col col-sm">
        <label for="class" class="form-label fw-bold">Class</label><br>
       <input list="class" name="sclass" class="form-select">
             <datalist id="class">
          <option value="" disabled selected>Select Class</option>

<?php
$conn= mysqli_connect('localhost','root','','crud') or die('Connection Failed');
$sql = "SELECT DISTINCT sclass FROM student";
$result= mysqli_query ($conn, $sql) or die('Query Unsuccessful');

while ($row= mysqli_fetch_assoc($result)) {
?>

          <option value="<?php echo $row['sclass']?>"><?php echo $row['sclass']?>  </option>
<?php } ?>
      
 </datalist>

    </div>

    <div class="col col-sm">
        <label for="phone" class="form-label fw-bold">Phone Number</label>
        <input type="tel" name="sphone" class="form-control" id="phone" maxlength="12" placeholder="0000-0000000">
    </div>
</div>


<div class="row mt-4 mb-4 text-center">
    <div class="col">
        <button type="submit" class="btn btn-primary"> Save Record</button>
    </div>
</div>

</div>
</form>
    
</body>
</html>





<?php
if ($_SERVER["REQUEST_METHOD"] == "POST") {

$name= $_POST['sname'];
$address=$_POST['saddress'];
$class= $_POST['sclass'];
$phone= $_POST['sphone'];

$conn= mysqli_connect('localhost','root','','crud') or die('Connection Failed');


$sql = "INSERT INTO student(sname, saddress, sclass,  sphone) 
VALUES ('{$name}','{$address}','{$class}','{$phone}')";

$result= mysqli_query ($conn, $sql) or die('Query Unsuccessful');



header("Location: http://localhost/crud/index.php");

mysqli_close($conn);
}
?>