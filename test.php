<?php

class Anouncer
{

    public $title;
    public function __construct()
    {
        echo "Contruction";
    }
    public function shout($name)
    {
        echo strtoupper($name) . "!!!!";
    }
}


$anouncer = new Anouncer();
$anouncer->shout("Harris");

?>



<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>OOP</title>
</head>

<body>

</body>

</html>