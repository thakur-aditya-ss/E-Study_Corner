<?php
namespace App\Controllers;
use App\Models\StudentModel;
use App\Models\EnquiryModel;
use App\Models\FeedbackModel;
use App\Models\UploadModel;
use App\Models\MaterialModel;
use App\Models\notificationModel;
use App\Models\EmailSender;
use CodeIgniter\Controller;

class admin extends BaseController
{ 
    private $ses;
	private $uid;
	private $sm;
	public function __construct()
	{
		//loading session helper
		$this->ses=session();
		$this->uid=$this->ses->get("adminid");
		$this->sm=new studentmodel();
		
	}
    public function dashboard()
    {   $this->validateUser();
		echo view('common/adminheader');
        echo view('admin/dashboard');
		echo view('common/adminfooter');
    }
	public function download()
    {    
	      $this->validateUser();
		echo view('common/adminheader');
        echo view('admin/download');
		echo view('common/adminfooter');
    }
	public function studymaterial()
    {
		  $this->validateUser();
		echo view('common/adminheader');
        echo view('admin/studymaterial');
		echo view('common/adminfooter');
    }
	public function savestudymaterial()
	{
		$sm=new MaterialModel();
		$sm->title=$this->request->getVar("title");
		$sm->subject=$this->request->getVar("subject");
		$sm->description=$this->request->getVar("uploaddesc");
		$ses=session();
		$sm->materialid=$ses->get("materialid");
		$file=$this->request->getFile('materialfile');
		$msg="";
			if($file->isValid())
			{
				$ext=$file->getClientExtension();
				$ext=strToUpper($ext);
				$fname=$file->getRandomName();
				$dt=date("ddmmYY");
				$finelName=$dt."_".$fname;
				$file->move('./public/material/',$finelName);
				$sm->filename=$finelName;
				$r=$sm->saveMaterial();
				if($r==true)
					$msg="Your material uploaded successfully.";
				else
					$msg="Sorry! unable to upload your material.";
			}
			else
				$msg="Please choose a file to upload.";
			return redirect()->to(base_url('admin/studymaterial'))->with("message",$msg);
	}
		public function changepass()
    {
		  $this->validateUser();
		echo view('common/adminheader');
        echo view('admin/changepass');
		echo view('common/adminfooter');
    }
	// admin updatechangepassword

    public function UpdateAdminPass()
    {
        $sm=new studentmodel();
        $pass=$this->request->getVar("oldpass");
        $newpass=$this->request->getVar("newpass");
        $confpass=$this->request->getVar("confpass");
        $r="";
        if($newpass==$confpass)
        {
           $r=$sm->changeadminPassword($this->uid,$pass,$newpass);
        }
        else
        {
            $r="New password and confirm new password must be same.";
        }
        return redirect()->to(base_url('admin/changepass'))->with("msg",$r);
    }
	public function viewenquiry()
	{
		//$this->validateUser();
		$em=new EnquiryModel();
		$result['res']=$em->showAllEnquiry();
		echo view('common/adminheader');
        echo view('admin/viewenquiry',$result);
		echo view('common/adminfooter');
	}
		
		public function savepass()
    {
		echo view('common/adminheader');
        echo view('admin/savepass');
		echo view('common/adminfooter');
    }
		public function events()
    {
		  $this->validateUser();
		echo view('common/adminheader');
        echo view('admin/events');
		echo view('common/adminfooter');
    }
	public function savenotification()
	{
		$sm=new notificationModel();
		$sm->message=$this->request->getVar('notify');
		$status=$sm->savenotification();
		$msg="";
		if($status==true)
			$msg="Notification is added";
		else
			$msg="Sorry notification is not added";
		return redirect()->to(base_url('admin/events'))->with("message",$msg);
	}
		
		public function saveevents()
    {
		echo view('common/adminheader');
        echo view('admin/saveevents');
		echo view('common/adminfooter');
    }
		public function viewquery()
    {
		echo view('common/adminheader');
        echo view('admin/viewquery');
		echo view('common/adminfooter');
    }
		public function viewstudents()
    {
		$vs=new StudentModel();
		$result['res']=$vs->showAllStudent();
		echo view('common/adminheader');
        echo view('admin/viewstudents',$result);
		echo view('common/adminfooter');
    }
		public function viewfeedbacks()
    {
		$fb=new FeedbackModel();
		$result['res']=$fb->showAllFeedback();
		
		echo view('common/adminheader');
        echo view('admin/viewfeedbacks',$result);
		echo view('common/adminfooter');
    }
	function validateUser()
	{
		if($this->uid==null)
		{
			return redirect()->to(base_url("login"))->with("message","You are not authorize to open that page.Please do your login.");
	}
	
}
	public function uploadassignment()
    {
		echo view('common/adminheader');
        echo view('admin/uploadassignment');
		echo view('common/adminfooter');
    }
	public function saveadminupload()
	{
		$msg="";
		$file=$this->request->getFile("upfile");
		echo $file;
		if($file->isValid())
		{
			try
			{
				$fname=$file->getRandomName();
				$dt=date("ddmmYY");
				$finelName=$dt."_".$fname;
				//Saving file in server
				$file->move('./public/admintask/',$finelName);
				$um=new UploadModel();
				$um->title=$this->request->getVar("uptopic");
				$um->description=$this->request->getVar("uodesc");
				$um->userid=$this->ses->get("userid");
				$um->filename=$finelName;
				$status=$um->saveadminassign();
				if($status==true)
					$msg="Your file is uploaded successfully";
				else
					$msg="Sorry! we are unable to upload file";
			}
			catch(Exception $e)
			{
				$msg="Sorry we are unable to upload your file";
			}
		}
		else
			$msg="Please choose a file to upload";
		return redirect()->to(base_url('admin/uploadassignment'))->with("msg",$msg);
	}
				
	
	public function sendsms()
    {
		echo view('common/adminheader');
        echo view('admin/sendsms');
		echo view('common/adminfooter');
    }
	public function sendemail()
    {

		echo view('common/adminheader');
        echo view('admin/sendemail');
		echo view('common/adminfooter');
    }
	public function sendnow()
    {
		$sendto=$this->request->getVar("sendto");
		$subject=$this->request->getVar("subject");
        $message=$this->request->getVar("message");
			$es=new EmailSender();
		$result=$es->sendemail($sendto,$subject,$message);
		$msg="";
		if($result==true)
			$msg="Email send successfully.";
		else
			$msg="Sorry! unable to send email.";
		return redirect()->to(base_url("admin/sendemail"))->with("msg",$msg);
	}
		public function assignment()
    {
		$um=new UploadModel();
		$result['res']=$um->showAllAssignment();
		echo view('common/adminheader');
        echo view('admin/assignment',$result);
		echo view('common/adminfooter');
    }	
public function logout()
{
        $session = session();
        $session->destroy();
        return redirect()->to('login');	
}
}
?>