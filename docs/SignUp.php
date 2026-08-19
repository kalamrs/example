<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sign Up Form</title>
    <style>
        body {
            background:url(images/koffalogo.png);
            background-size: cover;
            display: flex;
            flex-direction: column;
            justify-content: center;
            align-items: center;
            height: 100vh;
            font-family: Arial, sans-serif;
        }
        .signUpContainer {
            background: white;
            padding: 20px;
            border-radius: 12px;
            box-shadow: 0 4px 10px rgba(0, 0, 0, 0.1);
            width: 400px;
            text-align: center;
        }
        .signUpContainer h2 {
            margin-bottom: 20px;
        }
        .inputs {
            margin: 15px;
            text-align: left;
        }
        label {
            display: block;
            justify-self: left;
            margin-left: 25px;
            font-size: 14px;
            margin-bottom: 5px;
        }
        input {
            width: 80%;
            margin: 10px;
            padding: 10px;
            text-align: left;
            border: 1px solid gray;
            border-radius: 8px;
            font-size: 14px;
        }
        .signUpbtn {
            width: 50%;
            padding: 10px;
            background-color: #01F9C6;
            color: white;
            border: none;
            border-radius: 8px;
            font-size: 16px;
        }
        .signUpbtn:hover {
            background-color: #1fff88;
        }
    </style>
</head>
<body>
<?php
if (isset($_GET['error'])) {
    echo "<p style='color: black;'>" . htmlspecialchars($_GET['error']) . "</p>";
}
?>
    <div class="signUpContainer">
        <h2>Sign Up</h2>
        <form class="signUpForm" action="eggrafi.php" method="post">
            
                <label for="firstName">First Name</label>
                <input type="text" id="firstName" name="firstName" required>
            
            
                <label for="lastName">Username</label>
                <input type="text" id="lastName" name="lastName" required>
            
            
                <label for="email">Email</label>
                <input type="email" id="email" name="email" required>
            
            
                <label for="username">Username</label>
                <input type="text" id="username" name="username" required>
            
            
                <label for="password">Password</label>
                <input type="password" id="password" name="password" required>
           
            <button type="submit" class="signUpbtn" name="submit" >Sign Up</button>
        </form>
    </div>
</body>
</html>
