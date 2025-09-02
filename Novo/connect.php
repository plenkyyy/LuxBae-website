<?php
	$firstName = $_POST['firstName'];
	$lastName = $_POST['lastName'];
	$gender = $_POST['gender'];
	$email = $_POST['email'];
	$password = $_POST['password'];
	$number = $_POST['number'];

	//Povezivanje s bazom
	$conn = new mysqli('localhost','root','','test');
	if($conn->connect_error){
		echo "$conn->connect_error";
		die("Connection Failed : ". $conn->connect_error);
	} else {
		$stmt = $conn->prepare("insert into registration(firstName, lastName, gender, email, password, number) values(?, ?, ?, ?, ?, ?)");
		$stmt->bind_param("sssssi", $firstName, $lastName, $gender, $email, $password, $number);
		$stmt->execute();
		echo "<h2>Dobrodošli $firstName, uspješno ste se registrirali.</h2>";
		echo '<br>'; 
        echo '<a href="main.html" class="btn btn-primary">Povratak na glavnu stranicu</a>';
		$stmt->close();
		$conn->close();
	}
?>