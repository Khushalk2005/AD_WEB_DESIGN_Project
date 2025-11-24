<?php
// Database configuration
$servername = "localhost";   
$username = "root";         
$password = "";             
$dbname = "khushaldb";          

// Create connection
$conn = new mysqli($servername, $username, $password, $dbname);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
} 

echo "Connected successfully!<br>";



// 1. CREATE 

$sql_jatin = "INSERT INTO user1(name, email) VALUES('khushal', 'khushal@examplemail.com')";

if($conn->query($sql_jatin) === TRUE){
	echo "Record for 'khushal' inserted successfully.<br>";
    $newly_created_id = $conn->insert_id; 
}
else{
	echo "ERROR inserting khushal: " . $conn->error . "<br>";
}

// CREATE 
$sql_sam = "INSERT INTO user1(name, email) VALUES('samir', 'samir@examplemail.com')";

if($conn->query($sql_sam) === TRUE){
	echo "Record for 'samir' inserted successfully.<br>";
}
else{
	echo "ERROR inserting samir: " . $conn->error . "<br>";
}



// --- 2. READ 
echo " (Finding user ID $newly_created_id):<br>";


$sql_read = "SELECT id, name, email FROM user1 WHERE id = $newly_created_id";
$result = $conn->query($sql_read);

if ($result->num_rows > 0) {
    while ($row = $result->fetch_assoc()) {
        echo "Found ID: " . $row["id"] . " | Name: " . $row["name"] . " | Email: " . $row["email"] . "<br>";
    }
} else {
    echo "No result found .<br>";
}



//3. UPDATE 

$new_email = "test_updated@example1.com";
$user_id_to_update = $newly_created_id; 


$sql_update = "UPDATE user1 SET email='$new_email' WHERE id = $user_id_to_update";

if ($conn->query($sql_update) === TRUE) {
    echo "Record updated successfully! New email: $new_email<br>";
} else {
    echo "Error updating record: " . $conn->error . "<br>";
}



//4. DELETE 

$user_id_to_delete = $newly_created_id;


$sql_delete = "DELETE FROM user1 WHERE id = $user_id_to_delete";

if ($conn->query ($sql_delete) === TRUE){
	echo "Record  deleted successfully.<br>";
}
else{
	echo "Error deleting record: " . $conn->error . "<br>";
}


//  5. Close the connection 
$conn->close();
echo "Connection closed.";
?>