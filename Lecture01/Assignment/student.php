<?php
require_once __DIR__ . '/../../shared/bootstrap.php';
// Marks and attendance must both meet the pass requirements.
const UNIVERSITY_NAME='University Student Results';
$studentName='Baryalai Khushal'; $studentId='SE-0524'; $semester=5; $subject='Web Development II';
$records=[[$studentName,$studentId,85,90],['Ahmad','SE-0525',49,85],['Maryam','SE-0526',75,70]];
$rows=[];
foreach ($records as [$name,$id,$marks,$attendance]) {
 if ($marks>=80) $grade='A'; elseif ($marks>=70) $grade='B'; elseif ($marks>=60) $grade='C'; elseif ($marks>=50) $grade='D'; else $grade='F';
 $passed=$marks>=50 && $attendance>=75;
 $rows[]=[$name,$id,$semester,$subject,$marks,$attendance.'%',$grade,$passed?'Passed':'Failed',$attendance<75?'Attendance is insufficient':'Attendance requirement met'];
}
pageHeader('Dynamic student result card');
?>
<h2><?= e(UNIVERSITY_NAME) ?></h2><div class="table-wrap"><table><tr><?php foreach(['Student','ID','Semester','Subject','Marks','Attendance','Grade','Result','Status'] as $heading)echo '<th>'.e($heading).'</th>'; ?></tr><?php foreach($rows as $row): ?><tr class="<?= $row[7]==='Passed'?'passed':'failed' ?>"><?php foreach($row as $cell)echo '<td>'.e($cell).'</td>'; ?></tr><?php endforeach; ?></table></div>
<?php pageFooter(); ?>
