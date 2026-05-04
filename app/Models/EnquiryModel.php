<?php
namespace App\Models;
use CodeIgniter\Model;
class EnquiryModel extends Model
{
	public $EnquiryId;
	public $Name;
	public $Email;
	public $MobNo;
	public $Message;
	public $Enquiry_Dt;
	protected $db;
	public function __construct()
	{
		$this->db=\Config\Database::connect();
	}
	public function SaveEnquiry()
	{
		$mycmd="Insert into enquiry (name,emailid,mobileno,message) values('$this->Name','$this->Email',
		'$this->MobNo','$this->Message')";
		try
		{
			$this->db->query($mycmd);
			return true;
		}
		catch(Exception $e)
		{
			return false;
		}
	}
	public function showAllEnquiry()
	{
		$cmd="select *from enquiry order by enquiryid desc";
		$res=$this->db->query($cmd);
		$result=$res->getResultArray();
		return $result;
	}
}