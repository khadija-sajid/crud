<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Student Records</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            background-color: white;
            padding: 20px;
        }
        .table-container {
            background-color: skyblue;
            padding: 20px;
            border-radius: 12px;
        }
        h2 {
            background-color: blue;
            color: white;
            padding: 10px;
            border-radius: 8px;
            text-align: center;
        }
        a {
            text-decoration:none;
            border-radius: 8px;
            text-align: center;
        }
    </style>
</head>
<body>

<div class="table-container">
    <h2>Student Records</h2>
    <a href="./create_insert.php" class="btn btn-success mb-3">➕ Add New Student</a>

    <?php
    $conn = mysqli_connect('localhost','root','','crud') or die('Connection Failed');

    // Pagination
    $limit = 5; // show 5 records per page
    $page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
    $offset = ($page - 1) * $limit;

    // Total records
    $total_sql = "SELECT COUNT(*) as total FROM student";
    $total_result = mysqli_query($conn, $total_sql);
    $total_row = mysqli_fetch_assoc($total_result);
    $total_records = $total_row['total'];
    $total_pages = ceil($total_records / $limit);

    // current page  Fetch records 
    $sql = "SELECT * FROM student LIMIT $limit OFFSET $offset";  
    $result = mysqli_query($conn, $sql) or die('Query Unsuccessful');

    if (mysqli_num_rows($result) > 0) {
        echo "<table class='table table-bordered table-striped text-center'>";
        echo "<thead class='table-dark'>
                <tr>
                    <th>ID</th>
                    <th>Name</th>
                    <th>Address</th>
                    <th>Class</th>
                    <th>Phone</th>
                    <th>Action</th>
                </tr>
              </thead>";
        echo "<tbody>";
        while ($row = mysqli_fetch_assoc($result)) {
            echo "<tr>
                    <td>{$row['sid']}</td>
                    <td>{$row['sname']}</td>
                    <td>{$row['saddress']}</td>
                    <td>{$row['sclass']}</td>
                    <td>{$row['sphone']}</td>
                    <td>
                        <a href='./update.php?id={$row['sid']}' class='btn btn-primary'>Edit</a>
                        <a href='./Delete.php?id={$row['sid']}' class='btn btn-danger'>Delete</a>
                    </td>
                  </tr>";
        }
        echo "</tbody>";
        echo "</table>";
    } else {
        echo "<h3 class='text-center'>No record found</h3>";
    }
    ?>

    <!-- Pagination Links -->
    <div class="text-center mt-3">
        <?php
        if($total_pages > 1){
            // Previous button
            if($page > 1){
                echo '<a href="?page='.($page-1).'" class="btn btn-outline-primary  m-1">Prev</a>';
            }

            // Page numbers
            for($i = 1; $i <= $total_pages; $i++){
                if($i == $page){
                    echo '<span class="btn btn-primary  m-1">'.$i.'</span>';
                } else {
                    echo '<a href="?page='.$i.'" class="btn btn-outline-primary  m-1">'.$i.'</a>';
                }
            }

            // Next button
            if($page < $total_pages){
                echo '<a href="?page='.($page+1).'" class="btn btn-outline-primary  m-1">Next</a>';
            }
        }
        
        ?>

    </div>

</div>

<?php mysqli_close($conn); ?>

</body>
</html>