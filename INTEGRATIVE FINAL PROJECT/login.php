<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>INTEGRATIVE PROGRAMMING</title>
  <link rel="stylesheet" href="login.css">
</head>
<body>
  <div class="both-body">

    <!-- LEFT BODY -->
    <div class="left-body">
      <div class="left-body-inside-container">
        <div class="left-body-header">
          <h1>DUMMYJSON APP</h1>
        </div>
        <div class="left-body-header-txt">
          A PHP app that integrates API data<br>live from the DummyJSON API.
        </div>
        <div class="line"></div>
        <div class="left-body-footer">
          <div class="developed-by">
            <div class="developed-by-header">Developed by</div>
            <div class="developed-by-name">DUO CUP</div>
          </div>
          <div class="team">
            <div class="team-header">Team</div>
            <div class="team-name1">Nelly Mercado, IT Student</div>
            <div class="team-name2">Kyle Cabrera, IT Student</div>
          </div>
        </div>
      </div>
    </div>

    <!-- RIGHT BODY -->
    <div class="right-body">
      <div class="form-box">
        <div class="right-body-header">
          <h1>Welcome back</h1>
        </div>
        <div class="right-body-txt">
          Please enter your details to sign in
        </div>

        <form method="POST" class="form">
          <div class="form-group">
            <label for="form1-input">Username or Email Address</label>
            <input type="text" name="login" placeholder="kyle@email.com" id="form1-input">
          </div>
          <div class="form-group">
            <label for="form2-input">Password</label>
            <input type="password" name="password" placeholder="••••••••" id="form2-input">
          </div>
          <button type="submit" class="form-btn">Sign In</button>
        </form>

        <div class="register">
          Don't have an account? <a href="">Register here</a>
        </div>
      </div>
    </div>

  </div>
</body>
</html>