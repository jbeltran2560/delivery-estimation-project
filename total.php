<!DOCTYPE html>
<html>
<body>
<?php require 'variables.php';
if(! file_exists("dlist.txt")){
    echo "File does not exist.". "<br/>";
} else {

$totalType = array("post","lett","flat","prcl");
//Find exact number for one package type
function innerTotal($ftArray, $ftType){
    $ftCount = 0;
    for($i = 0; $i < count($ftArray); $i++) {
        if($ftArray[$i][1] == $ftType) {
                $ftCount++;
        }
    }
    $ftPrint = "The total number of ". itemName($ftType). "s are ". $ftCount. "</br>";
    return $ftPrint;
}
//Repeat the function for every package type
function outerTotal(){
    global $totalType;
    global $sarr;
    for($otI = 0; $otI < count($totalType); $otI++){
        echo innerTotal($sarr,$totalType[$otI]);
    }
}

//print_r($totalType);

$totalR = fopen("dlist.txt","r");

$sarr = array();
$inti = -1;
$nemt = "";

while(! feof($totalR)) {
    $inti++;
    $nemt = fgetcsv($totalR);
    if ($nemt != "") {
    $sarr[$inti] = $nemt;
    }
}
//echo 'There are '. $pTotal. " ". itemName($totalType). $plural. "in this list <br/>";
fclose($totalR);
}
outerTotal();
//echo findTotal($sarr,$totalType);

?>
</body>
</html>