<?php
namespace App\Controllers;
use App\Models\StudentModel;
use App\Models\FeedbackModel;
use App\Models\UploadModel;
use App\Models\materialmodel;
class student extends BaseController
{
	private $ses;
	private $uid;
	private $sm;
	public function __construct()
	{
		//loading session helper
		$this->ses=session();
		$this->uid=$this->ses->get("userid");
		$this->sm=new StudentModel();
	}
	public function logout()
{
        $session = session();
        $session->destroy();
        return redirect()->to('/');	
}
	function validateUser()
	{
		if($this->uid==null)
		{
			return redirect()->to(base_url("login"))->with("message","You are not authorize to open that page.Please do your login.");
	}
	$r=$this->sm->getPicAndName($this->uid);
	$this->ses->set("photo",$r->photo);
	$this->ses->set("name",$r->name);
}

	public function dashboard()
	{
	    $this->validateUser();
		echo view('common/userheader');
        echo view('student/dashboard');
		echo view('common/userfooter');
	}
	public function feedback()
	{
	    $this->validateUser();
		echo view('common/userheader');
        echo view('student/feedback');
		echo view('common/userfooter');
	}
	public function savefeedback()
	{
		$fm=new FeedbackModel();
		$fm->topic=$this->request->getVar("feedtopic");
		$fm->message=$this->request->getVar("feedmsg");
		$fm->userid=$this->ses->get("userid");
		$status=$fm->saveFeedback();
		$msg="";
		if($status==true)
			$msg="Thanks for your valuable feedback.";
		else
			$msg="Sorry! We are unable to save your feedback.";
		return redirect()->to(base_url("student/feedback"))->with("message",$msg);
	}
	public function saveupload()
	{
		$msg="";
		$file=$this->request->getFile("upfile");
		if($file->isValid())
		{
			try
			{
				$fname=$file->getRandomName();
				$dt=date("ddmmYY");
				$finelName=$dt."_".$fname;
				//Saving file in server
				$file->move('./public/UserUpload/',$finelName);
				$um=new UploadModel();
				$um->title=$this->request->getVar("uptopic");
				$um->description=$this->request->getVar("updesc");
				$um->userid=$this->ses->get("userid");
				$um->filename=$finelName;
				$status=$um->saveUpload();
				if($status==true)
					$msg="Your file is uploaded successfully.";
				else
				$msg="Sorry! We are unable to upload file.";
			}
			catch(Exception $e)
			{
				$msg="Sorry! We are unable to upload you file.";
			}
		}
		else
			$msg="Please choose a file to upload.";
		return redirect()->to(base_url("student/upload"))->with("message",$msg);
	}
			
	public function myprofile()
	{
	    $this->validateUser();
		$result['row']=$this->sm->loadprofile($this->uid);
		echo view('common/userheader');
        echo view('student/myprofile',$result);
		echo view('common/userfooter');
	}
		public function saveprofile()
	{
	    $this->validateUser();
		$this->sm->name=$this->request->getVar('txtname');
		$this->sm->gender=$this->request->getVar('gender');
		$this->sm->college=$this->request->getVar('College');
		$this->sm->course=$this->request->getVar('Course');
		$this->sm->year=$this->request->getVar('Year');
		$this->sm->contactno=$this->request->getVar('Contactno');
		$file=$this->request->getFile("usernpic");
		$msg="";
				if($file->isValid())
		{
				$fname=$file->getRandomName();
				$dt=date("ddmmYY");
				$finelName=$dt."_".$fname;
				//Saving file in server
				$file->move('./public/userpics/',$finelName);
				$this->sm->photo=$finelName;
	}
$result=$this->sm->savemyprofile($this->uid);
if($result==true)
$msg="Your profile updated successfully.";
else
$msg="Sorry! unable to update your profile.";
return redirect()->to(base_url('student/myprofile'))->with("msg",$msg);
	}	
	public function changepass()
	{
	    $this->validateUser();
		echo view('common/userheader');
        echo view('student/changepass');
		echo view('common/userfooter');
	}

	public function download()
	{
	    $vaup=new UploadModel();
		$result['res']=$vaup->showadminassign();
		echo view('common/userheader');
        echo view('student/download',$result);
		echo view('common/userfooter');
	}
	public function upload()
	{
	    $this->validateUser();
		echo view('common/userheader');
        echo view('student/upload');
		echo view('common/userfooter');
	}
	public function discussion()
	{
	    $this->validateUser();
		echo view('common/userheader');
        echo view('student/discussion');
		echo view('common/userfooter');
	}
	public function study()
	{
	    $this->validateUser();
		$sm=new materialmodel();
		$result['res']=$sm->showstudymaterial();
		echo view('common/userheader');
        echo view('student/study',$result);
		echo view('common/userfooter');
	}
	public function UpdatePass()
	{
		$sm=new StudentModel();
		$pass=$this->request->getVar("oldpass");
		$newpass=$this->request->getVar("newpass");
		$confpass=$this->request->getVar("confpass");
		$r="";
		if($newpass==$confpass)
		{
			$r=$sm->changeMyPassword($this->uid,$pass,$newpass);
		}
		else
		{
			$r="New password and confirm password must be same.";
		}
		return redirect()->to(base_url('student/changepass'))->with("msg",$r);
	}
	public function downmaterial()
	{
		$filename=$this->request->getVar("fname");
		return $this->response->download('./public/material/'.$filename,null);
	}	
	public function downadmintask()
	{
		$filename=$this->request->getVar("fname");
		return $this->response->download('./public/admintask/'.$filename,null);
	}	
}
	?>
