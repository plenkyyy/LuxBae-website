<?php
    $email = $_POST['email'];
    $password = $_POST['password'];
    
    $con = new mysqli("localhost", "root", "", "test");
    if($con->connect_error) {
        die("Failed to connect : ".$con->connect_error);
    } else {
        $stmt = $con->prepare("select * from registration where email = ?");
        $stmt->bind_param("s", $email);
        $stmt->execute();
        $stmt_result = $stmt->get_result();
        if ($stmt_result->num_rows > 0) {
            $data = $stmt_result->fetch_assoc();
            if ($data['password'] === $password) {
                echo "<h2>Dobar dan, uspješno ste se prijavili</h2>";
                echo $email;
                echo '<br>'; 
                echo '<a href="main.html" class="btn btn-primary">Povratak na glavnu stranicu</a>';
            } else {
                echo "<h2>Netočni email ili lozinka</h2>";
            }
        } else {
            echo "<h2>Netočni email ili lozinka</h2>";
        }
    }
    echo'<br>';
    echo '<a href="login.html">Odjavi se</a>'
?>