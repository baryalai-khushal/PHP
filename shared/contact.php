<?php
function contactForm(): void {
    $errors=[]; $message=''; $limits=['name'=>100,'email'=>150,'subject'=>150,'message'=>3000];
    if(isPost()) {
        verifyCsrf(); $values=[];
        foreach($limits as $key=>$limit) { $values[$key]=input($key); if($values[$key]===''||strlen($values[$key])>$limit)$errors[$key]='Required; maximum '.$limit.' characters.'; }
        if(!filter_var(input('email'),FILTER_VALIDATE_EMAIL)||preg_match('/[\r\n]/',input('email')))$errors['email']='Enter a valid email address.';
        if(preg_match('/[\r\n]/',input('subject')))$errors['subject']='Subject must be one line.';
        if(!$errors) {
            $to=getenv('MAIL_TO'); $from=getenv('MAIL_FROM');
            if(!$to||!$from||!filter_var($to,FILTER_VALIDATE_EMAIL)||!filter_var($from,FILTER_VALIDATE_EMAIL)||preg_match('/[\r\n]/',$from.$to)) {
                error_log(date(DATE_ATOM)." Mail transport not configured\n",3,__DIR__.'/../storage/errors.log'); $message='Mail is unavailable. Please try again later.';
            } else {
                $body="From: ".$values['name']."\nReply email: ".$values['email']."\n\n".$values['message'];
                $sent=@mail($to,$values['subject'],$body,['From'=>$from,'Reply-To'=>$values['email']]);
                $message=$sent?'Message accepted by the mail server.':'Message could not be sent. Please try again later.';
                if(!$sent)error_log(date(DATE_ATOM)." Mail delivery failed\n",3,__DIR__.'/../storage/errors.log');
            }
        }
    }
    errors($errors); if($message)echo '<p>'.e($message).'</p>';
    echo '<form method="post">'; csrfField(); foreach(['name','email','subject'] as $k)field($k,ucfirst($k),$k==='email'?'email':'text',input($k)); echo '<label>Message<textarea name="message" required maxlength="3000">'.e(input('message')).'</textarea></label><button>Send message</button></form>';
}
