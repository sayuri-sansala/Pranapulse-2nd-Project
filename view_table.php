<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>View_reviews</title>
    <link rel="stylesheet" href="view1.css">
</head>
<body>
    <h4>Rivews</h4>
<table>
            <thead>
                <tr>
                    <th>id</th>  
                    <th>rating</th>
                    <th>name</th>
                    <th>comment</th>
                    <th>image</th>
                    <th>action</th>
                    
                </tr>
            </thead>
            <tbody>
                <tr>
                <?php
include_once("db_connect.php");

// Fetch data from the database
$query = "SELECT * FROM ratings"; 
$result = mysqli_query($conn, $query);

     
          
          if ($result-> num_rows>0) {
              while ($row = mysqli_fetch_array($result)) {
                  $id = $row["id"]; 
                  $rating = $row["rating"]; 
                  $name = $row["name"]; 
                  $comment = $row["comment"]; 
                  $image = $row["image"]; 
                   
                
                  $imageUrl = "uploads/" .$image;  

                    echo "<tr>
                       
                           
                                <td>" . htmlspecialchars($row['id']) ."</td> 
                                <td><h3>" . htmlspecialchars($row['rating']) . "</td>
                                <td>" . htmlspecialchars($row['name']) ."</td>   
                                <td>" . htmlspecialchars($row['comment']) . "</td>
                                 <td><img src='" . htmlspecialchars($row['image']) . "' style='width: 100%;'></td>
                               
                            
                                   <td> <button class='delete-btn'><a href='delete.php?id=" .$row['id']."'onclick=\"return confirm ('Are you sure you want to delete this user?');\">Delete</a></button></td>
                                    
                           
                      
                    </tr>";

                }
            }
            ?>
            </tr>
            </tbody>
        </table>
    
</body>
</html>
</body>
</html>