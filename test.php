<?php
$a = 6;
$b = [6,8,90];

 class User {
    public string $name;
    public int $number;

    public function __construct(string $name, int $number)
    {
        $this->name = (int) $name;
        $this->number = $number;
    }

    protected function intro() {
    return true;
   }

    public function test() {
        $this->name = 2;

        var_dump($this->name);
    }

}

class secondUser extends User {
     
  public function intro() {
    
  }
  
}

$chiagozie = new User('the one who stands above all',2);
var_dump($chiagozie->name,$chiagozie->number);
$chiagozie->test();
/* 
echo "<pre>";
var_dump($a);
var_dump($a);
print_r($b);
var_dump($b);
var_dump($a!==$b);
var_dump(strpos('naruto and sasuke', 'sasuke',12));
echo "{$a}";
echo "{$a}";
echo <<<D
 
are u mad.
 or god wan punish u

D
;
echo "<pre>" */
?>