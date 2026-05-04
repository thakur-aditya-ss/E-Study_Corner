<?php
namespace App\Models;
use CodeIgniter\Model;
class FeedbackModel extends Model
{
	public $feedbackid;
	public $topic;
	public $message;
	public $userid;
	public $feedback_dt;
	protected $db;
	public function __construct()
	{
		//Loading database configuration
		$this->db=\Config\Database::connect();
	}
	public function saveFeedback()
	{
		try
		{
		
		$mycmd="Insert into feedback(topic,massage,userid)values('$this->topic','$this->message','$this->userid')";
		$this->db->query($mycmd);
		return true;
		}
		catch(Exception $e)
		{
			return false;
		}
	}
	public function showAllFeedback()
	{
		$cmd="select *from feedback order by feedbackid desc";
		$res=$this->db->query($cmd);
		$result=$res->getResultArray();
		return $result;
	}	
}
?>