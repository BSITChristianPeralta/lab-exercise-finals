<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

// Handle JSON POST login request
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    header('Content-Type: application/json');

    $data = json_decode(file_get_contents("php://input"), true);
    $username = $data['username'] ?? '';
    $password = $data['password'] ?? '';

    // Simple credential check
    if ($username === 'christian' && $password === '1234') {
        $response = [
            'status' => 'success',
            'message' => 'Login successful, ' . htmlspecialchars($username) . '!'
        ];
    } else {
        $response = [
            'status' => 'error',
            'message' => 'Invalid username or password.'
        ];
    }

    echo json_encode($response);
    exit; // IMPORTANT: stops further HTML output
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Lab 5 - Login</title>
<style>
body {
    font-family: Arial, sans-serif;
    background-color: #f5f5f5;
    display: flex;
    flex-direction: column;
    align-items: center;
    margin-top: 80px;
}

form {
    background: white;
    padding: 25px;
    border-radius: 8px;
    box-shadow: 0 0 10px rgba(0,0,0,0.1);
    width: 300px;
}

label { display: block; margin-top: 10px; }
input { width: 100%; padding: 8px; margin-top: 5px; }
button {
    width: 100%;
    padding: 10px;
    margin-top: 15px;
    background-color: #4CAF50;
    color: white;
    border: none;
    border-radius: 4px;
}
button:hover { background-color: #45a049; cursor: pointer; }
#response { margin-top: 20px; font-weight: bold; text-align: center; }
</style>
</head>
<body>
<h1>Login Form</h1>
<form id="loginForm">
    <label for="username">Username:</label>
    <input type="text" id="username" name="username" required>

    <label for="password">Password:</label>
    <input type="password" id="password" name="password" required>

    <button type="submit">Login</button>
</form>

<div id="response"></div>

<script>
document.getElementById('loginForm').addEventListener('submit', function(e) {
    e.preventDefault();

    const username = document.getElementById('username').value.trim();
    const password = document.getElementById('password').value.trim();
    const responseDiv = document.getElementById('response');

    fetch('lab5.php', {
        method: 'POST',
        headers: { 'Content-Type': 'application/json' },
        body: JSON.stringify({ username, password })
    })
    .then(res => res.json())
    .then(data => {
        responseDiv.innerHTML = `<p style="color:${data.status==='success'?'green':'red'}">${data.message}</p>`;

        // Optional: redirect if login is successful and dashboard.php exists
        if (data.status === 'success') {
            setTimeout(() => {
                window.location.href = 'dashboard.php'; // make sure dashboard.php exists
            }, 1500); // 1.5 seconds delay so user sees message
        }
    })
    .catch(err => {
        responseDiv.innerHTML = `<p style="color:red">Error: ${err.message}</p>`;
        console.error(err);
    });
});
</script>
</body>
</html>
