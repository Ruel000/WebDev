<!doctype html>
<html lang="en">
  <head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Switch Statement</title>
</head>
<body> 
    <h1>IfElse</h1>

<?php
    $grade = 100;

    if($grade >= 75 && $grade <= 85 ) {
        echo "You Barely Passed!";
    }elseif ($grade >= 86 && $grade <= 99 ) {
        echo "Excellent!";
    }else {
        echo "You Failed!";
    }
    

    
?>
</body>
</html>