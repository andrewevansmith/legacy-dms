<!DOCTYPE html>
<html lang="en">
<head>
    <meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
    <!--[if lt IE 9]>
    <script src="http://html5shiv.googlecode.com/svn/trunk/html5.js"></script>
    <![endif]-->
	<title></title>
    <link rel="stylesheet" type="text/css" href="css/reset.css" media="screen" />
    <link rel="stylesheet" type="text/css" href="css/style.css" media="screen" />
    <script type="text/javascript" src="js/jquerytools.js"></script> 
	<script type="text/javascript" src="js/tooltip.js"></script>
	<script type="text/javascript" src="js/si.files.js"></script>

</head> 
 
<body onLoad="SI.Files.stylizeAll();"> 
 
<div class="rsbox">
<h1>Sign Up</h1>
<div class="rsform">
<form action="#" method="post" 
ENCTYPE="multipart/form-data"  id="signup">
    <ol>
    
    	<li><label for="name">Full Name</label>
        <input name="name" type="text" placeholder="John Doe"  title="Tell us your first and last name." /></li>
        
        <li><label for="email">Email Address</label>
        <input name="email" type="email" placeholder="john@doe.com" title="This will be your username." /></li>
		
        <li>
				<input type="file" name="file" title="Let us see you! :)" />
				<input type='hidden' name='MAX_FILE_SIZE' value='10000000000000000' />
				<input type="hidden" name="uploaded" value="1" /> 
		</li>
        
        <li><label for="pwd">Password</label>
        <input name="pwd" type="password" placeholder="john@doe.com" title="Must be at least 5 characters." /></li>
        
        <li><label for="pwd-confirm">Confirm Password</label>
        <input name="pwd-confirm" type="password" placeholder="john@doe.com" title="Passwords must match!" /></li>
        
        <li><button name="signupsubmit" type="submit" title="By submitting you are accepting that we 
        can use your information for whatever the heck we want.  Even enslaving babies.">Submit</button></li>
        
    </ol>
</form>
</div>
</div>
</body>
</html>

<?php

if (isset($_POST['signupsubmit']))
{ 
	include "src/misc/accessor.php";
	include "src/form/img.php";
	include "src/conn.php";
	$usr_fullname = $_POST['name'];
	$usr_email = $_POST['email'];
	$usr_password = $_POST['pwd'];
	$usr_photo = process_image_input($_FILES['file']);
	$result = mysql_query("
	INSERT INTO user (usr_fullname, usr_email, usr_password, usr_photo)
	VALUES ('$usr_fullname', '$usr_email', '$usr_password', '$usr_photo')
	") or die('Query failed. Error generated: ' . mysql_errno() . ' &mdash; ' . mysql_error()); 
	if ($result) {
		echo "IT WORKED!";
	}
} 


?>



