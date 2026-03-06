<?php

class Person {
    public $firstName;
    public $lastName;

    public function __construct($firstName, $lastName){
        $this->firstName = $firstName;
        $this->lastName = $lastName;
    }

    public function getFullName(){
        return $this->firstName . " " . $this->lastName;
    }

    public function sayHelloTo($person){
        return "Hello " . $person->firstName . ", my name is " . $this->getFullName();
    }

    public function sayGoodbyeTo($person){
        return "Good Bye " . $person->firstName . ", from " . $this->firstName . " Nugraha";
    }
}

class Car {
    public $name;
    public $brand;

    public function __construct($name, $brand){
        $this->name = $name;
        $this->brand = $brand;
    }

    public function engineStart(){
        return "Engine " . $this->name . " (" . $this->brand . ") started";
    }

    public function engineStop(){
        return "Engine " . $this->name . " (" . $this->brand . ") stopped";
    }
}

// Membuat object Person
$andi = new Person("Andi", "");
$eko = new Person("Eko", "Eko");
$budi = new Person("Budi", "");
$joko = new Person("Joko", "Nugroho");

// Membuat object Car
$avanza = new Car("Avanza", "Toyota");
$almaz = new Car("Almaz", "Wuling");
$mobilio = new Car("Mobilio", "Honda");

?>

<!DOCTYPE html>
<html>
<head>
    <title>OOP PHP</title>
    <style>
        body {
            font-family: Arial;
            margin: 20px;
        }
        hr {
            width: 500px;
            margin-left: 0;
        }
    </style>
</head>
<body>

<h2>Class dan Object : Person</h2>

<?php
echo $eko->sayHelloTo($andi) . "<br>";
echo $joko->sayHelloTo($budi) . "<br>";
echo $budi->sayGoodbyeTo($andi) . "<br>";
?>

<br>
<h2>Class dan Object : Car</h2>

<?php
echo $avanza->engineStart() . "<br>";
echo $avanza->engineStop() . "<br>";
echo $almaz->engineStart() . "<br>";
echo $mobilio->engineStart() . "<br>";
?>

</body>
</html>