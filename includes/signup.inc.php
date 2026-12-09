<?php
if(isset($_POST['signup-submit'])){

	require 'dbh.inc.php';

	$username=$_POST['uid'];
	$email=$_POST['mail'];
	$password=$_POST['pwd'];
	$passwordRepeat=$_POST['pwd-repeat'];
	$phone=$_POST['phn'];

	if(empty($username) || empty($email) || empty($password) || empty($passwordRepeat) || empty($phone) ){
		header("Location: ../pro_signup.php?error=emptyfields&uid=".urlencode($username)."&mail=".urlencode($email));
		exit();

	}
	else if(!filter_var($email, FILTER_VALIDATE_EMAIL) && !preg_match("/^[a-zA-Z0-9]*$/", $username)){
		header("Location: ../pro_signup.php?error=invalidmailuid");
		exit();	

	}
	else if(!filter_var($email, FILTER_VALIDATE_EMAIL)){
		
		exit();
	}
	else if(!preg_match("/^[a-zA-Z0-9]*$/", $username)){
		header("Location: ../pro_signup.php?error=invaliduid&mail=".urlencode($email));	
		exit();
	}
	else if($password !== $passwordRepeat){
		header("Location: ../pro_signup.php?error=passwordcheck&uid=".urlencode($username)."&mail=".urlencode($email));	
		exit();
	}
	else{
		$sql = "SELECT uidUsers	FROM users WHERE uidUsers=?";
		$stmt = mysqli_stmt_init($conn);
		if(!mysqli_stmt_prepare($stmt,$sql)){
			header("Location: ../pro_signup.php?error=sqlerror");	
		exit();

		}

	
	else{
		mysqli_stmt_bind_param($stmt,"s",$username);
		mysqli_stmt_execute($stmt);
		mysqli_stmt_store_result($stmt);
		$resultCheck = mysqli_stmt_num_rows($stmt);
		if($resultCheck > 0){
			header("Location: ../pro_signup.php?error=usertaken&mail=".urlencode($email));
		}
		else{
		$sql= "INSERT INTO users (uidusers,emial,pwdusers,phnuser )  values (?, ?, ?, ?)";
		if(!mysqli_stmt_prepare($stmt,$sql)){
			header("Location: ../pro_signup.php?error=sqlerror");	
		exit();

		}
		else{
			$hashedPwd = password_hash($password, PASSWORD_DEFAULT);
			mysqli_stmt_bind_param($stmt,"sssi",$username,$email,$hashedPwd,$phone);
		mysqli_stmt_execute($stmt);
		header("Location: ../login.php?signup=success");	
		exit();
		

		}


	}

	}




}
msqli_stmt_close($stmt);
mysqli_close($conn);

}
else{
	header("Location: ../pro_signup.php");	
		exit();

}