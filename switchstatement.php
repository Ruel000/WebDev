<!doctype html>
<html lang="en">
  <head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Switch Statement</title>
</head>
<body> 
    <h1>Switch Statement-Demo</h1>

    <?php
        $grade = 75;
        switch ($grade) {
            case ($grade >= 90);
                echo "Excellent!";
                break;
            case ($grade >= 85):
                echo "Good!";
                break;
            case ($grade >= 75):
                echo "Fair!";
                break;
           default:
                echo "Better Luck Next Time :{";
                break;
        }
    ?>
</body>
</html>