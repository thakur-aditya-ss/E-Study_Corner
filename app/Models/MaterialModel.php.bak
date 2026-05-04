<?php
namespace App\Models;
use CodeIgniter\Model;
class MaterialModel extends Model
{
	public $materialid;
    public $subject;
	public $title;
	public $description;
	public $upload_dt;
    public $filename;
	protected $db;
	public function __construct()
	{
		//Loading database configuration
		$this->db=\config\Database::connect();
	}
	public function savematerial()
	{
		try
		{
			$mycmd="Insert into studymaterial(title,description,subject,filename) values('$this->title','$this->description','$this->subject','$this->filename')";
			$this->db->query($mycmd);
			return true;
		}
		catch(Exception $e)
		{
			return false;
		}
		
	}
public function showstudyMaterial()
{
	$mycmd="select *from studymaterial order by materialid desc";
	$res=$this->db->query($mycmd);
	$result=$res->getResultArray();
	return $result;
}
	
}
?>