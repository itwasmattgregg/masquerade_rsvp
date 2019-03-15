<?php
include 'connection.php';
	
$email = $_POST['email'];


// Create connection
$conn = new mysqli($servername, $username, $password, $dbname);
// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
} 
$query = mysqli_query($conn, "SELECT * FROM guest_list WHERE email='".$email."'");
$row = mysqli_fetch_assoc($query);


    if(mysqli_num_rows($query) == 0){
    	$response = array('message'=>"Not Assigned");
		}else{
			$response = array('message'=>"success", 'id'=>$row['id'], 'name'=> $row['name'], 'email'=>$row['email'], 'status'=>$row['status'], 'item'=>$row['item']);
		}



echo json_encode($response);	
$conn->close();
?>
