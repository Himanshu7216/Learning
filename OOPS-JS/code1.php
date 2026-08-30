<?php
class vehicle{
    public $model;
    private $color;
    protected $price;

    function getDetails($model,$color,$price){
        $this->model=$model;
        $this->color=$color;
        $this->price=$price;
    }
    public function showDetails(){
        echo "Model : ".$this->model ."<br>"."Color : ".$this->color."<br>";
    }
}

class price extends vehicle{
    public function showPrice(){
        echo "Price : ".$this->price."<br>";
    }
}

$car=new vehicle();

$car->getDetails("Mercedes","Red",1500000);
$car->showDetails();

echo "<br>";echo "<br>";

$car2 =new price();
$car2->getDetails("jaguar","Black",250000);
$car2->showDetails();
$car2->showPrice();

?>