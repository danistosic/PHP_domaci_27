<?php
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    var_dump($_POST);
}
?>



<!DOCTYPE html>
<html lang="hr">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Registracija korisnika</title>
  <style>
    body {
      font-family: Arial, sans-serif;
      background-color: #f3f4f6;
      display: flex;
      justify-content: center;
      align-items: center;
      height: 100vh;
      margin: 0;
    }

    .form-container {
      background: white;
      padding: 30px 40px;
      border-radius: 10px;
      box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
      width: 100%;
      max-width: 400px;
    }

    .form-container h2 {
      text-align: center;
      margin-bottom: 20px;
      color: #333;
    }

    .form-group {
      margin-bottom: 15px;
    }

    label {
      display: block;
      margin-bottom: 5px;
      font-weight: bold;
    }

    input[type="text"],
    input[type="password"] {
      width: 100%;
      padding: 10px;
      border: 1px solid #ccc;
      border-radius: 5px;
      font-size: 14px;
    }

    input[type="submit"] {
      width: 100%;
      background-color: #0066b3;
      color: white;
      border: none;
      padding: 10px;
      border-radius: 5px;
      font-size: 15px;
      cursor: pointer;
    }

    input[type="submit"]:hover {
      background-color: #00549a;
    }
  </style>
</head>
<body>

  <div class="form-container">
    <h2>Registracija korisnika</h2>
    <form action="controllers/createNewUserController.php" method="post">
      <div class="form-group">
        <label for="username">Korisničko ime:</label>
        <input type="text" id="username" name="username" required>
      </div>

      <div class="form-group">
        <label for="password">Lozinka:</label>
        <input type="password" id="password" name="password" required>
      </div>

      <input type="submit" value="Registruj se">
    </form>
  </div>

</body>
</html>
