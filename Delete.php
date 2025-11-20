<?php
if ($_SERVER["REQUEST_METHOD"] == "GET") {

$stu_id=$_GET['id'];     //index.php (delete button id)

$conn = mysqli_connect('localhost','root','','crud') or die('Connection Failed');

$sql = "DELETE FROM student WHERE sid={$stu_id}";  
$result = mysqli_query($conn, $sql) or die('Query Unsuccessful');


header("Location: http://localhost/crud/index.php");

mysqli_close($conn);


}



?>