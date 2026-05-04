<?php
namespace App\Models;
use CodeIgniter\Model;
use Exception;
class notificationModel extends Model
{
	public $notificationid;
	public $message;
	public $notification_dt;
    protected $db;
	public function __construct()
	{
		//Loading database Configuration
		$this->db=\config\Database::connect();
	}
	public function SaveNotification()
	{
		$mycmd="Insert into notification (message) values('$this->message')";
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
	public function getallnotification()
	{
		$cmd="select *from notification order by notificationid limit 5";
		$res=$this->db->query($cmd);
		$result=$res->getResultArray();
		return $result;
	}
}
?>