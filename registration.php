<?php
$success = "";
$error = "";
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name = $_POST["name"];
    $email = $_POST["email"];
    $password = $_POST["password"];
    $confirm_password = $_POST["confirm_password"];
    if (empty($name) || empty($email) || empty($password) || empty($confirm_password)) {
        $error = "All fields are required!";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = "Invalid email format!";
    } elseif ($password != $confirm_password) {
        $error = "Passwords do not match!";
    } elseif (strlen($password) < 8) {
        $error = "Password must be at least 8 characters!";
    } else {
        $file = "user.json";
        if (!file_exists($file)) {
            file_put_contents($file, json_encode(["users" => []], JSON_PRETTY_PRINT));
        }
        if (!is_writable($file)) {
            $error = "File exists but is not writable!";
        } else {
            $data = file_get_contents($file);
            $users = json_decode($data, true);
            if (!is_array($users)) {
                $users = ["users" => []];
            }
            $users["users"][] = [
                "name" => $name,
                "email" => $email,
                "password" => password_hash($password, PASSWORD_DEFAULT)
            ];
            if (file_put_contents($file, json_encode($users, JSON_PRETTY_PRINT))) {
                $success = "Registration Successful!";
            } else {
                $error = "Could not save user data!";
            }
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
	<head>
	    <title>SIMPLE REGISTRATION</title>
	    <link rel="stylesheet" type="text/css" href="style.css">
	</head>
	<body>
		<h2>User Registration</h2>
		<?php
		if (!empty($error)) {
		    echo "<p style='color: red;'>$error</p>";
		} elseif (!empty($success)) {
		    echo "<p style='color: green;'>$success</p>";
		}
		?>
		<form method="POST" action="">
			<label>Name:</label>
			<input type="text" name="name"><br>
			<label>Email:</label>
			<input type="text" name="email"><br>
			<label>Password:</label>
			<input type="password" name="password"><br>
			<label>Confirm Password:</label>
			<input type="password" name="confirm_password"><br>
			<input type="submit" value="Register">
		</form>
	</body>
</html>
