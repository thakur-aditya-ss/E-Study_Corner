<?php
namespace App\Models;
use CodeIgniter\Model;
class UploadModel extends Model
{
	public $uploadid;
	public $title;
	public $description;
	public $userid;
	public $filename;
	public $upload_dt;
	protected $db;
	public function __construct()
	{
		//Loading database configuration
		$this->db=\Config\Database::connect();
	}
	public function saveUpload()
	{
		try
		{
			$mycmd="Insert into upload(title,description,userid,filename)values('$this->title','$this->description','$this->userid','$this->filename')";
			$this->db->query($mycmd);
			return true;
		}
		catch(Exception $e)
		{
			return false;
		}
	}
		public function showAllAssignment()
	{
		$cmd="select *from upload order by uploadid desc";
		$res=$this->db->query($cmd);
		$result=$res->getResultArray();
		return $result;
	}
		public function saveadminassign()
	{
		try
		{
			$mycmd="Insert into adminassign(title,description,userid,filename)values('$this->title','$this->description','$this->userid','$this->filename')";
			$this->db->query($mycmd);
			return true;
		}
		catch(Exception $ex)
		{
			return false;
		}
	}
	public function showadminassign()
	{
		$cmd="select *from adminassign order by uploadid desc";
		$res=$this->db->query($cmd);
		$result=$res->getResultArray();
		return $result;
	}
}
?>