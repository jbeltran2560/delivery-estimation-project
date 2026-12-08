<html>
<body>

<?php require 'variables.php';
if(! file_exists("dlist.txt")){
    echo "File does not exist.". "<br/>";
} else {

function numTrim($fNum = 01) {
    if(substr($fNum,0,1) == 0){
        return substr($fNum,1,1);
    } else {
        return substr($fNum,0,2);
    }
}

function dateSlice ($fDate = 01022012,$fType){
    global $month;
    switch($fType){
        case 0:
            return numTrim(substr($fDate,0,2));
            break;
        case 1:
            return numTrim(substr($fDate,2,2));
            break;
        case 2:
            return substr($fDate,4,4);
            break;
        default:
            return "invalid";
    }   
}

function subtractDate ($sDLast, $sDFirst){
    if ($sDLast != $sDFirst){
    return $sDLast - $sDFirst;
    } else {
        return (($sDLast + $sDFirst) / 2);
    }
}

function totalNum($tnArray,$tnType){
    $tNum = 0;
    for($i = 0; $i < count($tnArray); $i++) {
        if($tnArray[$i][1] == $tnType){
            $tNum++;
        }
    }
    return $tNum;
}

function totalDays($tnArray,$tnType){
    $tdNum = 0;
    for($i = 0; $i < count($tnArray); $i++) {
        if($tnArray[$i][1] == $tnType){
            $tdTime = subtractDate(dateSlice($tnArray[$i][5],0),dateSlice($tnArray[$i][3],0));
            $tdNum = $tdNum + $tdTime;
        }
    }
    return $tdNum;
}

$estR = fopen("dlist.txt","r");
$sarr = array();
$inti = -1;
$nemt = "";

while(! feof($estR)) {
    $inti++;
    $nemt = fgetcsv($estR);
    if ($nemt != "") {
    $sarr[$inti] = $nemt;
    }
}
fclose($estR);

$estType = $_POST["ftype"];

$denominator  = totalNum($sarr,$estType);
$numerator = totalDays($sarr,$estType);
if($denominator  != 0 && $numerator != 0 ){
    $result = $numerator  / $denominator;
    echo "It will take ". $result. " days for a ". itemName($estType). " to be sent.";
} else {
    echo "Error. Two items of the same package type are required to work.";
}

//echo "it will take". " for a ". itemName($estType). " to be sent.";
//echo subtractDate(dateSlice($ncArray[$ncNum][5],0),dateSlice($ncArray[$ncNum][3],0));
//echo "Error. Two items are required to work.";




}
?>

</body>
</html>