<?php 
namespace App\Models;
use CodeIgniter\Model;
class UserModel extends Model{
	//$userModel = model('UserModel');
	protected $table = 'user';
	protected $allowedFields = [
    'first_name',
    'middle_name',
    'last_name',
    'email',
    'mobile_no',
    'date_of_birth',
    'address',
    'joining_date',
    'bank_name',
    'account_no',
    'ifsc_code',
    'role',
    'status',
    'login_id',
    'create_at',
];
public function insert_last_id($param)
{
	$this->insert($param);
	//echo $this->db->getLastQuery();die;
	$last_id = $this->getInsertID();
     return $last_id; 
	 
}
public function getUserDetail($user_id)
{
	return $this->find($user_id);
	
}
	
}


?>