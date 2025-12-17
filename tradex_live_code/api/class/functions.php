<?php 
	/*
		1) Version : 1.0
		2) File Created By : CHANCHALA SHIVA PRASAD(prasad.shiva2408@gmail.com,shivach.versatilemobitech@gmail.com)
		3) File Created ON : 28/01/2020
		4) File Modified By : 
		5) File Modified ON :
	*/
	
	class functions
	{
		public function checkUser($email,$con)
		{
			$sql1 = "select count(*) from users where email = '".$email."'";
			$recordSet1 = mysqli_query($con,$sql1);
			while($row1 = mysqli_fetch_array($recordSet1))
			{
				$count1 = $row1[0];
			}
			if($count1 > 0)
			{
				return true;
			}
			else
			{
				return false;
			}
		}
		
		
		public function insertUser($firstName,$lastName,$mobile,$email,$password,$image,$con)
		{
			$sql2 = "insert into users(first_name,last_name,mobile,email,password,image,created_at) values ('".$firstName."','".$lastName."','".$mobile."','".$email."','".$password."','".$image."',now())";
			$rowsAffected2 = mysqli_query($con,$sql2);
			if($rowsAffected2 > 0)
			{
				return true;
			}
			else
			{
				return false;
			}
			
		}
	}

?>