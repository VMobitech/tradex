<?php
	/*
	1)Version : 1.0
	
	2)File Created By : Mr.Shiva Prasad 
	
	3)File Created On : 04/09/2019
	
	4)File Modified By : 
	
	5)File Modified On : 
	*/	
	
	/*
	Functions
	(1.0)public function getConnection()--Returns ResourceId Or False
	(1.0)public function selectDatabase()--Returns True Or False
	*/	
	
	class dbConnection
	{//Class 'dbConnection' Opens Here
		
		//Declaring Variables
		private $server = "localhost";
		private $userName = "tradex_market";
		private $password = "Versatile@123";
		private $database = "tradex_sale"; 
		
		//Defining Member Functions
		
		//(1.0)public function getConnection()--Returns ResourceId Or False
		public function getConnection()
		{//Function 'getConnection'	Opens Here
		
			$con = mysqli_connect($this->server,$this->userName,$this->password,$this ->database);
			return $con;
			
		}//Function 'getConnection'	Closes Here
		
		
				
	}//Class 'dbConnection' Closes Here
?>