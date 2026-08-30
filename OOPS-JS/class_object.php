<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>OOPs</title>
</head>
<body>
    <h1>class and objects</h1>
    <?php
    //->PHP OOP is about organizing code into classes and objects that have properties and methods.
    //->PHP OOP is ideal for building scalable, reusable, and maintainable code.

    // class: blueprint or template for creating objects.
    // object: instance of a class that contains properties and methods defined in the class.

    //create a class
    class Fruit{
        public $name;
        public $color;

        function __construct($name,$color){
            $this->name=$name;
            $this->color=$color;
        }
        function __destruct(){
            echo "The Fruit is ".$this->name . " and color  is ".$this->color."<br>";
        }
    }
    // Creating objects
    $apple=new Fruit('Apple','Red');
    $mango=new Fruit('Mango','yellow');
    $chery=new Fruit('chery','dark red');


    // $apple->get_details();
    // $mango->get_details();

    // Note: Properties are variables within in a class and methods are functions within a class.

    // Note: The this keyword is used within a method to refer to the current object's properties and methods.

    //PHP - The __construct() & __destruct() Function
    //The PHP __construct() function is a special method within a class that is automatically called each time a new object is created from a class (with the new keyword).

    //The PHP __destruct() function is a special method within a class that is automatically called when an object is destroyed or when the script finishes execution.
    //If you create a __destruct() function, PHP will automatically call this function at the end of the script.
    ?>
</body>
</html>