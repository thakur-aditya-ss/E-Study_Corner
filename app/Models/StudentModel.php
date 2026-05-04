<?php
namespace App\Models;
use CodeIgniter\Model;
use App\Models\EmailSender;
class StudentModel extends Model
{
	public $name;
    public $gender;
	public $course;
    public $year;
	public $college;
	public $photo;
    public $emailid;
    public $contactno;
	public $pass;
	public $reg_date;
	protected $db;
	public function __construct()
	{
		//Loading database configuration
			$this->db=\Config\Database::connect();
	}
	public function AddNewStudent()
	{
		try
		{
			$mycmd="Insert into student_master(name,gender,course,year,college,photo,emailid,contactno,pass) values('$this->name','$this->gender','$this->course','$this->year','$this->college','$this->photo','$this->emailid','$this->contactno','$this->pass')";
			$this->db->query($mycmd); //Executing command
			return true;
		}
		catch(Exception $ex)
		{
			return false;
		}
	}
	public function SetLoginInfo($uid,$pass,$utype)
	{
		try
		{
			$mycmd="insert into login values('$uid','$pass','$utype')";
			$this->db->query($mycmd);
			return true;
		}
		catch(Exception $ex)
		{
			return false;
		}
	}
	public function Validatelogin($uid,$pass,$type)
	{
		try
		{
			$mycmd="select *from login where userid='$uid' and utype='$type'";
			$r=$this->db->query($mycmd);
			$result=$r->getRow();
			if($result!=null)
			{
				$encrpass=$result->pass;
				$encrypter=\Config\Services::encrypter();
				$ps=$encrypter->decrypt(hex2bin($encrpass));
				if($pass==$ps)
					return true;
				else
					return false;
			}
			else
			{
				return false;
			}
		}
		catch(Exception $ex)
			{
		    return false;
			}
		
		}
	
		public function getPicAndName($uid)
		{
			$mycmd="Select photo,name from student_master where emailid='$uid'";
			$r=$this->db->query($mycmd);
			$result=$r->getRow();
			return $result;
		}
		public function changeMyPassword($uid,$pass,$newpass)
		{
			try
		{
			$msg="";
			$mycmd="select *from login where userid='$uid'";
			$r=$this->db->query($mycmd);
			$result=$r->getRow();
			if($result!=null)
			{
				$encrpass=$result->pass;
				$encrypter=\Config\Services::encrypter();
				$ps=$encrypter->decrypt(hex2bin($encrpass));
				if($pass==$ps)
				{
				$epass=bin2hex($encrypter->encrypt($newpass));
				$mycmd="Update login set pass='$epass' where userid='$uid'";
				$this->db->query($mycmd);
				$msg="Your password changed successfully.";
				}
				else
				{
					$msg="Invalid current password.";
				}
			}
			else
			{
				$msg="Sorry! unable to update password.";
			}
		}
		
			catch(Exception $e)
			{
				$msg="Sorry! due to some technical errors; we are unable to update password.";
				}
				return $msg;
	}
	//changeadmin password start
   public function changeadminPassword($uid,$pass,$newpass)
   {
    try
    {
        $msg="";
        $mycmd="select *from login where userid='$uid'";
        $r=$this->db->query($mycmd);
        $result=$r->getRow();
        if($result!=null)
        {
            $encrpass=$result->pass;
            $encrypter=\Config\Services::encrypter();
            $ps=$encrypter->decrypt(hex2bin($encrpass));
            if($pass==$ps)
            {
            $epass=bin2hex($encrypter->encrypt($newpass));
            $mycmd="update login set pass='$epass' where userid ='$uid'";
            $this->db->query($mycmd);
            $msg="your password changed successfully";
            }
            else
            {
                $msg="Invalid current password";
            }
         }
   else
   {
    $msg="Sorry! unable to update password.";
   }
}
catch(Exception $e)
{
    $msg="Sorry! due to some technical errors wre are unable to upldate password";
}
return $msg;
   //changeadmin password end
}
	public function loadprofile($uid)
	{
		$mycmd="select *from student_master where emailid='$uid'";
		$r=$this->db->query($mycmd);
		$res=$r->getRow();
		return $res;
	}
	public function savemyprofile($uid)
	{
		if($this->photo!=null)
		{
		$mycmd="Update student_master set name='$this->name',gender='$this->gender',course='$this->course',year='$this->year',contactno='$this->contactno',photo='$this->photo'where emailid='$uid'";
	}
	else
	{
		$mycmd="Update student_master set name='$this->name',gender='$this->gender',course='$this->course',year='$this->year',contactno='$this->contactno'where emailid='$uid'";
	}
	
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
	public function showAllStudent()
	{
		$cmd="select *from student_master order by emailid desc";
		$res=$this->db->query($cmd);
		$result=$res->getResultArray();
		return $result;
	}
	public function verifyemail($email)
	{
		$mycmd="select *from student_master where emailid='$email'";
		$r=$this->db->query($mycmd);
		$res=$r->getRow();
        if($res!=null)
		{				
$otp= mt_rand(1000,9999);
$es=new EmailSender();
$res=$es->sendemail($email,"OTP from E-StudyCorner","Hi $res->name , Your OTP to create a new password is: $otp , Please don't share this OTP with anyone. Thanks");
$mycmd="insert into forgetpassword(userid,code,isused) values('$email','$otp','0')";
$r=$this->db->query($mycmd);
return "SUCCESS";
		}
		else
			return "FAIL";
    }
	public function verifymyotp($uid,$code)
	{
		$mycmd="select *from forgetpassword where userid='$uid' order by date_time desc limit 1";
		$r=$this->db->query($mycmd);
		$res=$r->getRow();
		$msg="";
		if($res!=null)
		{
			if($res->code==$code)
				$msg="SUCCESS";
			else
				$msg="FAIL";
		}
		else
			$msg="FAIL";
		return $msg;
		}
		public function setnewpassword($userid,$npass)
		{
			try
			{
				$encrypter=\Config\Services::encrypter();
				$encr_pwd= bin2hex($encrypter->encrypt($npass));
				$mycmd="update login set pass='$encr_pwd' where userid='$userid'";
				$r=$this->db->query($mycmd);
				$mycmd="update forgetpassword set issued='1' where userid='$userrid'";
				$r->$this->db->query($mycmd);
				return "SUCCESS";
			}
			catch(Exception $e)
			{
				return "FAIL";
			}
		}
	}						
?>