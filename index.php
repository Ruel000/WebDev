<!doctype html>
<html lang="en">
  <head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>PHP</title>
</head>
<body>
  <h1>Welcome To PHP<h1>
  <ul>
    <li><a href = "ifstatement.php">If Statement</a></li>
    <li><a href = "switchstatement.php">Switch Statement</a></li>
    <li><a href = "Whileloop.php">While Loop</a></li>
    <li><a href = "forloop.php">For Loop</a></li>
    <li><a href = "Array.php" >Array</a></li>
    <li><a href = "StoryBook.php" >StoryBook</a></li>

    <?php

      $cars = [
         ["Volvo", 22, 18],
         ["BMW", 15, 13],
         ["Saab", 5, 2],
         ["Land Rover", 17, 15]
                                ];
          echo $cars[1][2]; // Volvo
    ?>

</ul>
</body>

</html>

    

  