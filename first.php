<?php


echo"hello";
$name="ok";
echo"hell";
$a=10;
$b=10;
if ($a>5){
    echo"ok";
}else{
    echo"nook";
}
if ($b>3 or $b> 4 or $b> 5){
    echo"ok";
}else{
    echo"nook";
}

if ($a<3 ){
    echo"ok";
}
else if( $b< 3){}
else{
    echo "nook";
}
$ok="ok";
switch ($ok){
    case "ok":
        echo"tthis is switch statement";
        break;
    case "nook":
        echo"this is also switch statement";
        break;
}

$flav="red";
$text=match($flav){
    "red"=>"this is red",
    "blue"=>"this is blue",
    "green"=>"this is green",
    default=>"this is default",
};
echo $text;
for ($i=p; $i<10; $i++){
    echo $i;
}   



?>