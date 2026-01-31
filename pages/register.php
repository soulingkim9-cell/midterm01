
<?php
$nameErr = $usernameErr = $passwdErr = '';
$name = $username = '';

if (isset($_POST['name'], $_POST['username'], $_POST['passwd'], $_POST['confirmPasswd'])) {
    $name = trim($_POST['name']);
    $username = trim($_POST['username']);
    $passwd = trim($_POST['passwd']);
    $confirmPasswd =  trim($_POST['confirmPasswd']);
    if (empty($name)) {
        $nameErr = 'please input name!';
    }  
    if (empty($username)) {
        $usernameErr = 'please input username!';
    }
    if (empty($passwd)) {
        $passwdErr = 'please input password!';
    }
    // if(strlen($passwd)>25||strlen($passwd)<6||)
    if ($passwd !== $confirmPasswd){
        $passwdErr = 'password does not match!';
    }
    
    if (usernameExists($username)) {
    $usernameErr = 'Please choose another username!';
  }
  if (empty($nameErr) && empty($usernameErr) && empty($passwdErr)) {
    if (registerUser($name, $username, $passwd)) {
     echo '<div class="alert alert-success" role="alert">
     Registration successful! You can now <a href="?page=login" class="alert-link"
      >login here</a>.</div>';
    } else {
      echo '<div class="alert alert-danger" role="alert">
      Registration failed! Please try again later.</div>';
    }
  }
}

?>




<form method="post" action="" class="col-md-8 col-lg-6 mx-auto">

    <h3>Register Page</h3>

    <!-- Name -->
    <div class="mb-3">
        <label class="form-label">Name</label>
        <input
            type="text"
            name="name"
            value="<?php echo htmlspecialchars($name); ?>"
            class="form-control <?php echo !empty($nameErr) ? 'is-invalid' : ''; ?>">
        <div class="invalid-feedback">
            <?php echo $nameErr; ?>
        </div>
    </div>

    <!-- Username -->
    <div class="mb-3">
        <label class="form-label">Username</label>
        <input
            type="text"
            name="username"
            value="<?php echo htmlspecialchars($username); ?>"
            class="form-control <?php echo !empty($usernameErr) ? 'is-invalid' : ''; ?>">
        <div class="invalid-feedback">
            <?php echo $usernameErr; ?>
        </div>
    </div>

    <!-- Password -->
    <div class="mb-3">
        <label class="form-label">Password</label>
        <input
            type="password"
            name="passwd"
            class="form-control <?php echo !empty($passwdErr) ? 'is-invalid' : ''; ?>">
        <div class="invalid-feedback">
            <?php echo $passwdErr; ?>
        </div>
    </div>

    <!-- Confirm Password -->
    <div class="mb-3">
        <label class="form-label">Confirm Password</label>
        <input
            type="password"
            name="confirmPasswd"
            class="form-control <?php echo !empty($confirmPasswdErr) ? 'is-invalid' : ''; ?>">
        <div class="invalid-feedback">
            <?php echo $confirmPasswdErr; ?>
        </div>
    </div>

    <button type="submit" class="btn btn-primary">Submit</button>

</form>







