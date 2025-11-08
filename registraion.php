<?php
// Database connection settings
$host = '127.0.0.1';  // MySQL is running on localhost
$dbname = 'mypetrol';  // Your database name
$username = 'root';    // Default username in XAMPP MySQL is 'root'
$password = '';        // Default password is empty

// Initialize the error messages
$nameError = $emailError = $passwordError = $confirmPasswordError = "";

// Initialize the success message
$successMessage = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Get the form data
    $name = $_POST['name'];
    $email = $_POST['email'];
    $password = $_POST['password'];
    $confirmPassword = $_POST['confirm_password'];

    // Validate form data
    if (empty($name)) {
        $nameError = "Name is required";
    }

    if (empty($email)) {
        $emailError = "Email is required";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $emailError = "Invalid email format";
    }

    if (empty($password)) {
        $passwordError = "Password is required";
    }

    if ($password !== $confirmPassword) {
        $confirmPasswordError = "Passwords do not match";
    }

    // If no errors, proceed to store the data in the database
    if (empty($nameError) && empty($emailError) && empty($passwordError) && empty($confirmPasswordError)) {
        try {
            // Establish the database connection using PDO
            $pdo = new PDO("mysql:host=$host;dbname=$dbname", $username, $password);
            $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

            // Insert user data into the database
            $sql = "INSERT INTO users (name, email, password) VALUES (?, ?, ?)";
            $stmt = $pdo->prepare($sql);
            $stmt->execute([$name, $email, password_hash($password, PASSWORD_DEFAULT)]);

            // Success message
            $successMessage = "Registration successful! You can now log in.";
        } catch (PDOException $e) {
            // Error handling
            echo "Error: " . $e->getMessage();
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Registration Page</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #f4f4f4;
            margin: 0;
            padding: 0;
        }
        .container {
            max-width: 500px;
            margin: 50px auto;
            padding: 20px;
            background-color: white;
            border-radius: 8px;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
        }
        h2 {
            text-align: center;
            margin-bottom: 20px;
        }
        input[type="text"], input[type="email"], input[type="password"] {
            width: 100%;
            padding: 10px;
            margin: 10px 0;
            border: 1px solid #ddd;
            border-radius: 5px;
        }
        .error {
            color: red;
            font-size: 0.9em;
        }
        .success {
            color: green;
            font-size: 1.1em;
            text-align: center;
        }
        button {
            background-color: #4CAF50;
            color: white;
            padding: 10px 20px;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            width: 100%;
            font-size: 16px;
        }
        button:hover {
            background-color: #45a049;
        }
    </style>
</head>
<body>

<div class="container">
    <h2>Register</h2>

    <!-- Success Message -->
    <?php if ($successMessage): ?>
        <p class="success"><?php echo $successMessage; ?></p>
    <?php endif; ?>

    <!-- Registration Form -->
    <form method="POST" action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]); ?>">
        <!-- Name Field -->
        <label for="name">Full Name</label>
        <input type="text" id="name" name="name" value="<?php echo isset($name) ? $name : ''; ?>">
        <span class="error"><?php echo $nameError; ?></span>

        <!-- Email Field -->
        <label for="email">Email</label>
        <input type="email" id="email" name="email" value="<?php echo isset($email) ? $email : ''; ?>">
        <span class="error"><?php echo $emailError; ?></span>

        <!-- Password Field -->
        <label for="password">Password</label>
        <input type="password" id="password" name="password">
        <span class="error"><?php echo $passwordError; ?></span>

        <!-- Confirm Password Field -->
        <label for="confirm_password">Confirm Password</label>
        <input type="password" id="confirm_password" name="confirm_password">
        <span class="error"><?php echo $confirmPasswordError; ?></span>

        <!-- Submit Button -->
        <button type="submit">Register</button>
    </form>
</div>

</body>
</html>
