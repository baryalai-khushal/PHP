<?php
require_once __DIR__.'/../shared/bootstrap.php';
function registrationForm(array $fields, bool $redirectAfter=false): void {
    $values=[]; $errors=[];
    foreach($fields as $key=>$type) $values[$key]=input($key);
    $skills=$_POST['skills']??[]; $allowedSkills=['PHP','MySQL','HTML','CSS','JavaScript'];
    if(!is_array($skills)||array_diff($skills,$allowedSkills)) { $skills=[]; $errors['skills']='Choose valid skills.'; }
    if(isPost()) {
        verifyCsrf();
        foreach($fields as $key=>$type) {
            $value=$values[$key];
            if($type==='skills') continue;
            if($value==='') $errors[$key]='This field is required.';
            elseif(strlen($value)>150) $errors[$key]='Use at most 150 characters.';
            elseif($type==='email'&&!filter_var($value,FILTER_VALIDATE_EMAIL)) $errors[$key]='Enter a valid email.';
            elseif($type==='number'&&(filter_var($value,FILTER_VALIDATE_INT)===false||(int)$value<1||(int)$value>120)) $errors[$key]='Enter a whole number from 1 to 120.';
            elseif($type==='semester'&&!in_array($value,array_map('strval',range(1,8)),true)) $errors[$key]='Choose semester 1–8.';
            elseif($type==='gender'&&!in_array($value,['Male','Female'],true)) $errors[$key]='Choose a valid gender.';
            elseif($type==='department'&&!in_array($value,['SE','IT','CS'],true)) $errors[$key]='Choose a valid department.';
            elseif($type==='course'&&!in_array($value,['PHP','Database','JavaScript'],true)) $errors[$key]='Choose a valid course.';
        }
        if(!$errors&&$redirectAfter) { $_SESSION['registration']=$values+['selected_skills'=>$skills]; redirect('success.php'); }
    }
    errors($errors);
    if(isPost()&&!$errors) { echo '<div class="success">Registration submitted successfully.</div>'; $rows=[]; foreach($values as $k=>$v) if($k!=='password')$rows[]=[$k,$k==='skills'?implode(', ',$skills):$v]; table(['Field','Submitted value'],$rows); }
    echo '<form method="post">'; csrfField();
    foreach($fields as $key=>$type) {
        $label=ucwords(str_replace('_',' ',$key)); $value=$values[$key];
        if($type==='semester')selectField($key,$label,array_combine(range(1,8),range(1,8)),$value);
        elseif($type==='department')selectField($key,$label,['SE'=>'Software Engineering','IT'=>'Information Technology','CS'=>'Computer Science'],$value);
        elseif($type==='course')selectField($key,$label,['PHP'=>'PHP','Database'=>'Database','JavaScript'=>'JavaScript'],$value);
        elseif($type==='gender') { echo '<fieldset><legend>Gender</legend>'; foreach(['Male','Female'] as $v)echo '<label><input type="radio" name="gender" value="'.$v.'" '.($v===$value?'checked':'').' required>'.$v.'</label>'; echo '</fieldset>'; }
        elseif($type==='skills') { echo '<fieldset><legend>Skills / interests</legend>'; foreach($allowedSkills as $v)echo '<label><input type="checkbox" name="skills[]" value="'.$v.'" '.(in_array($v,$skills,true)?'checked':'').'>'.$v.'</label>'; echo '</fieldset>'; }
        else field($key,$label,$type,$type==='password'?'':$value);
    }
    echo '<button>Submit registration</button></form>';
}
