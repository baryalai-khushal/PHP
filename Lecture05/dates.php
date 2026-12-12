<?php
function parseAppointment(string $date,string $time,string $timezone='Asia/Kabul'): ?DateTimeImmutable {
    $raw=$date.' '.$time; $value=DateTimeImmutable::createFromFormat('!Y-m-d H:i',$raw,new DateTimeZone($timezone)); $errors=DateTimeImmutable::getLastErrors();
    return $value&&($errors===false||(!$errors['warning_count']&&!$errors['error_count']))&&$value->format('Y-m-d H:i')===$raw?$value:null;
}
function isFutureDate(DateTimeInterface $date): bool { return $date>new DateTimeImmutable(); }
function formatAppointment(DateTimeInterface $date): string { return $date->format('l, F j, Y h:i A T'); }
function daysUntil(DateTimeInterface $date): string { return (new DateTimeImmutable())->diff($date)->format('%a days %h hours %i minutes'); }
function bookingForm(bool $event=false,bool $simple=false): void {
    $errors=[]; $file=__DIR__.'/../storage/'.($event?'events':'bookings').'.txt';
    $fields=$simple?[]:($event?['event_title','organizer']:['name','email']);
    if(isPost()) {
        verifyCsrf(); $record=[];
        foreach($fields as $f) { $record[$f]=input($f); if($record[$f]===''||strlen($record[$f])>150)$errors[$f]='Required, maximum 150 characters.'; }
        if(in_array('email',$fields,true)&&!filter_var(input('email'),FILTER_VALIDATE_EMAIL))$errors['email']='Enter a valid email.';
        $date=parseAppointment(input('date'),input('time'));
        if(!$date)$errors['date']='Enter a valid date and time.'; elseif(!isFutureDate($date))$errors['date']='Choose a future appointment.';
        if(!$errors) { appendRecord($file,$record+['datetime'=>$date->format(DATE_ATOM)]); redirect('index.php'); }
    }
    errors($errors); echo '<form method="post">'; csrfField(); foreach($fields as $f)field($f,ucwords(str_replace('_',' ',$f)),$f==='email'?'email':'text',input($f)); field('date','Date','date',input('date')); field('time','Time (Asia/Kabul)','time',input('time')); echo '<button>Save</button></form>';
    $records=readRecords($file); usort($records,fn($a,$b)=>strcmp($a['datetime'],$b['datetime']));
    foreach($records as $record) { $date=new DateTimeImmutable($record['datetime']); echo '<article><h2>'.e($record['event_title']??$record['name']??'Appointment').'</h2><p>'.e(formatAppointment($date)).'</p><p>'.e($date->format('Y-m-d H:i P')).'</p><p>'.e(isFutureDate($date)?daysUntil($date).' remaining':'Event passed').'</p><p>'.e($record['organizer']??$record['email']??'').'</p></article>'; }
}
