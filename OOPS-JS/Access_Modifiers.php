<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Access Modifiers</title>
</head>
<body>
    <h1>Access Modifiers</h1>
    <?php
    // public - accessed from everywhere. This is default
    // protected - accessed within the class and by classes derived from that class
    // private - accessed within the same class where they are defined

    class shopifyStore{
        public $productName;    //can be accessed from anywhere
        private $productPrice;  //can be accessed only within the class
        Protected $storeName;   //can be accessed within the class and by derived classes

        //constructor
        public function __construct($product){
            $this->productName=$product;
            $this->productPrice=120000;
            $this->storeName="Shopify";
        }
        //public method
        public function showProduct(){
            echo "product name : ".$this->productName."<br>".
            "Price : ₹".$this->productPrice."<br>";
        }

        //private method
        private function applyDiscount(){
            return $this->productPrice*0.10;
        }

        public function getFinalPrice(){
            $discount=$this->applyDiscount();
            return $this->productPrice - $discount;
        }

        //protected method
        protected function getStoreName(){
            return $this->storeName;
        }
    }

    // Child Class
    class PremiumStore extends ShopifyStore {

        public function showDetails() {
            echo "Store: " . $this->getStoreName() . "<br>";
            echo "Final Price: ₹" . $this->getFinalPrice() . "<br>";
            echo "Store Product: " . $this->productName . "<br>";
        }
    }

    $shop = new PremiumStore("iPhone 15");

    $shop->showDetails();
    //  echo $shop->productPrice;
    //  echo $shop->storeName;
    ?>
</body>
</html>