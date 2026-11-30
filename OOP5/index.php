<?php

// zadania 1 and 3
// abstract class Fiqure {
//     abstract public function Square($value);
// }

// class Skenix extends Fiqure {
// }
// class Rectangle extends Fiqure {
// }
// class Square extends Fiqure {
// }

//zadania 2
// abstract class User {
//   private $name;
//   public function getName()
//   {
//     return $this->name;
//   }
//   public function setName($name)
//   {
//     $this->name = $name;
//   }

//   abstract public function increaseRevenue($value);
// }

// class Employy extends User {
//   private $salary;

//   public function getSalary()
//   {
//     return $this->salary;
//   }
//   public function setName($salary)
//   {
//     $this->salary = $salary;
//   }

//     public function increaseRevenue($value)
//     {
//         $this->salary = $this->salary + $value;
//     }

// }
// class Student extends User {
//   private $schoolarship;

//   public function getSchoolarship()
//   {
//     return $this->schoolarship;
//   }
//   public function setSchoolarship($schoolarship)
//   {
//     $this->schoolarship = $schoolarship;
//   }

//       public function increaseRevenue($value)
//     {
//         $this->schoolarship = $this->schoolarship + $value;
//     }

// }

//zadania 4
// abstract class Shape
// {
//     abstract public function getArea();
//     abstract public function getPerimeter();
// }

// class Rectangle extends Shape
// {
//     public $width;
//     public $height;

//     public function __construct($width, $height)
//     {
//         $this->width = $width;
//         $this->height = $height;
//     }

//     public function getArea()
//     {
//         return $this->width * $this->height;
//     }

//     public function getPerimeter()
//     {
//         return 2 * ($this->width + $this->height);
//     }
// }

// class Circle extends Shape
// {
//     public $radius;

//     public function __construct($radius)
//     {
//         $this->radius = $radius;
//     }

//     public function getArea()
//     {
//         return pi() * $this->radius * $this->radius;
//     }

//     public function getPerimeter()
//     {
//         return 2 * pi() * $this->radius;
//     }

// }

abstract class Vehicle
{
  protected $brand;
  protected $year;
  protected $speed = 0;

  public function __construct($brand, $year){
    $this->brand = $brand;
    $this->year = $year;
  }

  abstract function startEngine();
  public function accelerate(int $value){
    if ($value > 0){
      $this->speed += $value;
    }
  }
  public function brake(int $value){
    if ($value > 0){
        $this->speed = max(0, $this->speed - $value);
        echo "Скорость: $this->speed<br>";
    }
    elseif ($this->speed - $value < 0)
      echo "Скорость не может быть отрицательной<br>";
  }
  public function getDetails(){
    echo "Марка: $this->brand<br>";
    echo "Год: $this->year<br>";
  }
}

class Car extends Vehicle{
    #[Override]
    public function startEngine()
    {
        echo "Двигатель автомобиля запущен!!!<br>";
    }
}

class Motocycle extends Vehicle{
    #[Override]
    public function startEngine()
    {
        echo "Двигатель мотоциклика успешно запущен!!!<br>";
    }
}

$car = new Car("Митсубиси", 2009);
$moto = new Motocycle("Йамаха", 2004);

$car -> getDetails();
$car -> startEngine();

$car -> accelerate(60);
$car -> accelerate(160);

$car -> brake(20);
$car -> brake(11);


$moto -> getDetails();
$moto -> startEngine();

$moto -> accelerate(212);
$moto -> accelerate(222);

$moto -> brake(111);
$moto -> brake(111);

