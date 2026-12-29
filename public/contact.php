<?php
declare(strict_types=1);
require dirname(__DIR__).'/src/bootstrap.php';
function fail_form(string $message): never { $_SESSION['flash']=['message'=>$message,'type'=>'danger']; header('Location: /#contact',true,303); exit; }
if($_SERVER['REQUEST_METHOD']!=='POST'){header('Allow: POST');http_response_code(405);exit('Method not allowed');}
if(!verify_csrf($_POST['csrf_token']??null)) fail_form('Your form session expired. Please try again.');
if(!empty($_POST['website']??'')){$_SESSION['flash']=['message'=>'Thanks, your message has been received.','type'=>'success'];header('Location: /#contact',true,303);exit;}
if(!rate_limit_allows($pdo,client_ip())){http_response_code(429);fail_form('Too many messages. Please wait 15 minutes and try again.');}
$name=trim((string)($_POST['name']??''));$email=trim((string)($_POST['email']??''));$subject=trim((string)($_POST['subject']??''));$message=trim((string)($_POST['message']??''));
if($name===''||mb_strlen($name)>120||!filter_var($email,FILTER_VALIDATE_EMAIL)||mb_strlen($email)>190||$subject===''||mb_strlen($subject)>180||$message===''||mb_strlen($message)>5000) fail_form('Please check the fields and try again.');
try{
 $stmt=$pdo->prepare('INSERT INTO contact_messages(name,email,subject,message,ip_hash) VALUES(?,?,?,?,?)');$stmt->execute([$name,$email,$subject,$message,hash_hmac('sha256',client_ip(),getenv('APP_KEY')?:'replace-this-app-key')]);
 $to=getenv('MAIL_TO')?:getenv('PORTFOLIO_EMAIL');
 if($to&&filter_var($to,FILTER_VALIDATE_EMAIL)&&is_file(dirname(__DIR__).'/vendor/autoload.php')){
  require_once dirname(__DIR__).'/vendor/autoload.php';
  $mailer=new PHPMailer\PHPMailer\PHPMailer(true);$mailer->isSMTP();$mailer->Host=getenv('SMTP_HOST')?:'localhost';$mailer->Port=(int)(getenv('SMTP_PORT')?:587);$mailer->SMTPAuth=(bool)getenv('SMTP_USER');
  if($mailer->SMTPAuth){$mailer->Username=getenv('SMTP_USER');$mailer->Password=getenv('SMTP_PASSWORD')?:'';}
  $mailer->SMTPSecure=getenv('SMTP_ENCRYPTION')?:PHPMailer\PHPMailer\PHPMailer::ENCRYPTION_STARTTLS;
  $mailer->setFrom(getenv('SMTP_FROM')?:$to,getenv('PORTFOLIO_NAME')?:'Portfolio');$mailer->addAddress($to);$mailer->addReplyTo($email,$name);$mailer->Subject='Portfolio inquiry: '.$subject;$mailer->Body="Name: $name\nEmail: $email\n\n$message";$mailer->send();
 } elseif($to&&filter_var($to,FILTER_VALIDATE_EMAIL)) @mail($to,'Portfolio inquiry: '.str_replace(["\r","\n"],'',$subject),"From: $name <$email>\n\n$message",'Reply-To: '.str_replace(["\r","\n"],'',$email));
 $_SESSION['flash']=['message'=>'Thanks — your message is on its way.','type'=>'success'];
}catch(Throwable $exception){error_log('Contact submission failed: '.$exception->getMessage());fail_form('We could not save your message. Please email directly instead.');}
header('Location: /#contact',true,303);exit;
