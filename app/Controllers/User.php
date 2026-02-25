<?php

namespace App\Controllers;
class User extends BaseController
{
	protected $db;
	
	public function __construct()
	{
		$this->db = \Config\Database::connect();
		
		 helper("form");
	}
    public function index()
    {
		 echo view('user/header');
        echo view('user/menu');
		echo view('user/');
        //return view('welcome_message');
    }
	public function registration()
	{
		$create_at = date("Y-m-d H:i:s");
		if($_POST)
		{
			$postedArr = $this->request->getPost();
			$regArr = array(
				'first_name'			=>	$postedArr['first_name'],
				'middle_name'			=>	$postedArr['middle_name'],
				'last_name'				=>	$postedArr['last_name'],
				'email'					=>	$postedArr['email'],
				'mobile_no'				=>	$postedArr['mobile_no'],
				'date_of_birth'			=>	$postedArr['dob'],
				'address'				=>	$postedArr['address'],
				'joining_date'			=>	$postedArr['joining_date'],
				'bank_name'				=>	$postedArr['bank_name'],
				'account_no'			=>	$postedArr['account_no'],
				'ifsc_code'				=>	$postedArr['ifsc_code'],
				'role'					=>	'employee',
				'status'				=>	'active',
				'login_id'			    =>	$postedArr['login_id'],
				'create_at'				=>	$create_at
			);
			$builder = $this->db->table("user");
			$builder->insert($regArr);
			echo $this->db->getLastQuery();die;
			 
			
		}
		
		echo view('user/header');
        echo view('user/menu');
		echo view('user/registration_form');
	}
}
