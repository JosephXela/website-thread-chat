<?php 
	session_start();
 ?>
<!DOCTYPE html>
<html>
<head>
	<meta charset="utf-8">
	<meta name="viewport" content="width=device-width, initial-scale=1">
    <link rel="stylesheet" href="style.css"/>
	<title>Login</title>
</head>
<body id="bodyIndex">
	<div id="login">
		<div id="blankSpaceLogin">
			<div id='headerBlankSpaceLogin'>
				<h1>Welcome!</h1>
			</div>
		</div>
		<div id="formLogin">
			<div id='headerLogin'>
				<h1>Login</h1>
				<p>Please enter your details.</p>
			</div>
			<form method="post" enctype="multipart/form-data" action="login_proses.php">
				<div class="controlLogin">
					<input type="text" name="username" required placeholder="username">
				</div>
				<div class="controlLogin">
					<input type="password" name="password" required placeholder="password">
				</div>
				<div id="submitLogin">
		        	<input type="submit" name="submit" value="Login">
				</div>
			</form>
		</div>
	</div>
</body>
</html>