<?php
include 'connection.php';
	
$name = $_POST['name'];
$email = $_POST['email'];
$status = $_POST['attending'];
$item = $_POST['item'];
$id = (int) $_POST['id'];


// Create connection
$conn = new mysqli($servername, $username, $password, $dbname);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
} 


    // do something
			// $sql = "UPDATE guest_list SET name=?, email=?, status=?, item=? WHERE ID=?";
			// $statement = $conn->prepare($sql);

// $statement->bind_param('ssisi',$name,$email,$status,$item,$id);
			$results = $conn->query("UPDATE guest_list SET name='".$name."', email='".$email."', status='".$status."', item='".$item."' WHERE ID='".$id."'");

			if ($results) {
			    $response = array('message'=>"Your RSVP has been saved!", 'name'=>$name, 'email'=>$email, 'status'=>$status, 'id'=>$id, 'item'=>$item);
			} else {
			    $response = array('message'=>("Error: " . $sql . "<br>" . $conn->error));
			}
		 

echo json_encode($response);		
$conn->close();
?>
