<?php
namespace App\Controllers;
use App\Models\StudentModel;
use App\Models\EnquiryModel;
use App\Models\EmailSender;
use App\Models\notificationModel;

class General extends BaseController
{
    public function index()
    {
		$nf=new notificationModel();
		$result['res']=$nf->getallnotification();
		echo view('common/header');
        echo view('index',$result);
		echo view('common/footer');
    }
	  public function vision()
    {
		echo view('common/header');
        echo view('VM');
		echo view('common/footer');
    }
	 public function developer()
    {
		echo view('common/header');
        echo view('developer');
		echo view('common/footer');
    }
	  public function benefits()
    {
		echo view('common/header');
        echo view('benefits');
		echo view('common/footer');
    }
	 public function newstudent()
    {
		echo view('common/header');
        echo view('new_student');
		echo view('common/footer');
    }
		  public function contact()
    {
		echo view('common/header');
        echo view('contact');
		echo view('common/footer');
    }
	  public function login()
    {
		echo view('common/header');
        echo view('login');
		echo view('common/footer');
    }
	public function processlogin()
	{
		$uid=$this->request->getVar("userid");
		$pass=$this->request->getVar("pass");
	    $utype=$this->request->getVar("utype");
		$sm=new StudentModel();
		$result=$sm->Validatelogin($uid,$pass,$utype);
		$msg="";
		if($result==true)
		{
			//Loading session helper
			$ses=session();
			if($utype=="STUDENT")
			{
				$ses->set("userid",$uid);
				return redirect()->to(base_url('student/dashboard'));
			}
			else
			{
				$ses->set("adminid",$uid);
				return redirect()->to(base_url('admin/dashboard'));
			}
		}
		else
		{
			$msg="Invalid userid or password.";
		}
		return redirect()->to(base_url('login'))->with("message",$msg);
	}
	public function saveenquiry()
	{
		$em=new EnquiryModel();
		$em->Name=service('request')->getVar("Name");
		$em->Email=service('request')->getVar("Email");
		$em->MobNo=service('request')->getVar("MobNo");
		$em->Message=service('request')->getVar("Message");
		$res="";
		try
		{
			//database
			$em->SaveEnquiry();
			$res="SUCCESS";
		}
		catch(Exception $ex)
		{
			$res="FAIL";
		}
		return json_encode($res);
	}
	public function verifyemail()
	{
		$userid=service('request')->getVar("uid");
		$sm=new StudentModel();
		$res=$sm->verifyemail($userid);
		return json_encode($res);
		
	}
	public function verifyotp()
	{
		$userid=service('request')->getVar("uid");
		$code=service('request')->getVar("code");
		$sm=new StudentModel();
		$res=$sm->verifymyotp($userid,$code);
		return json_encode($res);
		
	}
		public function newpass()
	{
		$userid=service('request')->getVar("uid");
		$npass=service('request')->getVar("npass");
		$sm=new StudentModel();
		$res=$sm->setnewpassword($userid,$npass);
		return json_encode($res);
		
	}
	  public function saveragistration()
    {
		$msg="";
		//To verify Google Captcha
		$resp=$this->request->getVar('g-recaptcha-response');
		$mykey='6LdELbEhAAAAAJk340RD92obAQCE5TXwssZZprXk';
		$apiurl="https://www.google.com/recaptcha/api/siteverify?secret=".$mykey."&response=".$resp;
		//Sending request to verify captcha status
		$result=file_get_contents($apiurl);
		//Decoding JSON response
		$r=json_decode($result);
		if($r->success)
		{
			//To upload file in server on valid recaptcha
			$file=$this->request->getFile('Photo');
			if($file->isValid())
			{
				$ext=$file->getClientExtension();
				$ext=strToUpper($ext);
				$fname=$file->getRandomName();
				$dt=date("ddmmYY");
				$finelName=$dt."_".$fname;
				$allowedExt=array('JPG','PNG',"JPEG");
				$n=array_search($ext,$allowedExt);
				if($n!==false)
				{
					//Saving file in server
					$file->move('./public/userpics/',$finelName);
					//To encrypt password for security
					//Loading encryption library..
					$encrypter=\Config\Services::encrypter();
					$pwd=$this->request->getVar('Pass');
					$encr_pwd= bin2hex($encrypter->encrypt($pwd));
					$sm=new StudentModel(); //Creation object of model
					//Reading values from webform
					$sm->name=$this->request->getVar('Name');
					$sm->gender=$this->request->getVar('Gender');
					$sm->course=$this->request->getVar('Course');
					$sm->year=$this->request->getVar('Year');
					$sm->college=$this->request->getVar('College');
					$sm->emailid=$this->request->getVar('Email');
					$sm->contactno=$this->request->getVar('Contact');
					$sm->photo=$finelName;
					$sm->pass=$encr_pwd;
					$result=$sm->AddNewStudent();
					if($result==true)
					{
						//Setting login information
						$result =$sm->SetLoginInfo($sm->emailid,$encr_pwd,"STUDENT");
						if($result==true)
						{
							$msg="Congratulation!! you are registered successfully.";
						}
						else
						{
							$msg="Sorry! due to some technical issue; we are unable to register.";
						}
					}
					else
					{
						$msg="Sorry! we are unable to register this user.";
					}
				}
				else
				{
					$msg="Please choose a valid image file.";
				}
			}
			else 
				$msg="Please choose a picture.";
			
		}
		else
				$msg="Please use google re-captcha.";
			
		return redirect()->to(base_url("newstudent"))->with("message",$msg);
	}
}


?>