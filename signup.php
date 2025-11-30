<!DOCTYPE html>
    <html lang="en">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <link rel="stylesheet" href="signup.css">
        <title>login</title>
    </head>
    <body>
        <div class="container">
            <h2>signup</h2>
    <form action="signupinc.PHP" method="POST">
            <label for="username">username:</label><input type="text" name="username" id="username" required><br>
            <label for="password">password:</label><input type="password" name="password" id="password" required><br>
            <button class="animated-button" type="submit" name="submit">
  <svg viewBox="0 0 24 24" class="arr-2" xmlns="http://www.w3.org/2000/svg">
    <path
      d="M16.1716 10.9999L10.8076 5.63589L12.2218 4.22168L20 11.9999L12.2218 19.778L10.8076 18.3638L16.1716 12.9999H4V10.9999H16.1716Z"
    ></path>
  </svg>
  <span class="text">SIGNUP</span>
  <span class="circle"></span>
  <svg viewBox="0 0 24 24" class="arr-1" xmlns="http://www.w3.org/2000/svg">
    <path
      d="M16.1716 10.9999L10.8076 5.63589L12.2218 4.22168L20 11.9999L12.2218 19.778L10.8076 18.3638L16.1716 12.9999H4V10.9999H16.1716Z"
    ></path>
  </svg>
</button><a class="menu__link" href="login.php">already have an account?</a>
        </form>
        </div>
    </body>
    </html>