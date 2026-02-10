<?php
$xml= simplexml_load_file('r_data.xml');
echo"<h2>Employee information</h2>";
$list=$xml->record;
for($i=0;$i<count($list); $i++ )
    {
        echo "employee id : {$list[$i]->attributes()->emp_id}<br>";
        echo "employee name : {$list[$i]->name}<br>";
        echo "employee position : {$list[$i]->position}<br><br>";    
    }
?>