<?php
namespace App\Controllers;
use App\Models\UserModel;
class User extends BaseController
{
	protected $db;
	
	public function __construct()
	{
		$this->db = \Config\Database::connect();
		$this->validation = \Config\Services::validation();
		$this->session = \Config\Services::session();
		$this->user_model = new UserModel();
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
			 $this->validation->setRule('first_name','First Name','required|trim');
			 $this->validation->setRule('middle_name','Middle Name','trim');
			 $this->validation->setRule('last_name','Last Name','trim');
			 $this->validation->setRule('email','email','required|trim|valid_email');
			 $this->validation->setRule('mobile_no','mobile Number','required|trim|numeric|min_length[10]');
			 $this->validation->setRule('dob','email','required|trim');
			 $this->validation->setRule('joining_date','Joining Date','required|trim');
			 $this->validation->setRule('address','Address','required|trim|min_length[10]');
			 $this->validation->setRule('bank_name','Bank Name','required|trim');
			 $this->validation->setRule('ifsc_code','IFSC Code','required|trim|min_length[10]');
			if( $this->validation->withRequest($this->request)->run() == FALSE)
			{
				$this->session->set('successMessage','<span style="color:red">Please correct all errors!</span>');
			}
			else
			{
				//echo "success";die;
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
			//$builder = $this->db->table("user");
			//$builder->insert($regArr);
		
			$lastId = $this->user_model->insert_last_id($regArr);
				//echo $this->db->getLastQuery();die;
			if($lastId)
			{
				$user_detail = $this->user_model->getUserDetail($lastId);
				$num_id = date("ymd",strtotime($user_detail['create_at']));
				$app_no = sprintf("%06s",$lastId);
				$app_id = $num_id.$app_no;
				
				//echo $app_id;die;
				$builder = $this->db->table("user");
				$builder->where('id',$lastId);
				$builder->update(['user_id' => $app_id]);
				//echo $this->db->getLastQuery();die;
				session()->setflashdata('successMessage1','<span style="color:green">User created successfully !</span>');
				redirect ('user/registration');
				
			}
			
			}
			
		
			
		}
		$data['validation'] = $this->validation;
		//$data['session'] = $this->session;
		
		echo view('user/header');
        echo view('user/menu');
		echo view('user/registration_form', $data);
	}
}
