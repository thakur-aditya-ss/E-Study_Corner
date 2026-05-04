<?php
namespace App\Models;
use CodeIgniter\Model;
use Exception;
class EmailSender extends Model
{
	public function sendemail($sendto,$subject,$message)
	{
        $email = \Config\Services::email();
        $email->setFrom('drishtisinghrajpoot8960gmail.com', 'E-StudyCorner');
        $email->setTo($sendto);
        $email->setSubject($subject);
        $email->setMessage($message);
        $res=$email->send();
		return $res;
	}
}
?>