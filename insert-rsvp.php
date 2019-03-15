<?php
include 'connection.php';

$name = $_POST['name'];
$email = $_POST['email'];
$status = $_POST['attending'];

// Create connection
$conn = new mysqli($servername, $username, $password, $dbname);
// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
} 

$query = mysqli_query($conn, "SELECT * FROM guest_list WHERE email='".$email."'");


if(mysqli_num_rows($query) > 0){

    $response = array('message'=>"Assigned");
}else{
    // do something
			$date = date('Y/m/d H:i:s', time());
			$sql = "INSERT INTO guest_list (name, email, status,created)
			VALUES (?, ?, ?, ?)";

			if (!($stmt = $conn->prepare($sql))){
				
			}
			if (!$stmt->bind_param("ssss", $name, $email, $status, $date)) {
    
			}

if (!$stmt->execute()) {
   $response = array('message'=>("Execute failed: (" . $stmt->errno . ") " . $stmt->error));

}
else{
	$id = $conn->insert_id;
	$response = array('message'=>"success", 'id'=>$id, 'name'=> $name, 'email'=>$email, 'status'=>$status);
}

		 }
echo json_encode($response);		
$conn->close();
?>
