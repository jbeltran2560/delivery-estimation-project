<!DOCTYPE html>
<html>
<body>
<?php
//echo $_POST["fSDate"]. "<br/>";
if(! file_exists("dlist.txt")){
    echo "File does not exist.". "<br/>";
} else {

$sarr = array();
$farr = array();

function numTrim($fNum = 01) {
    if(substr($fNum,0,1) == 0){
        return substr($fNum,1,1);
    } else {
        return substr($fNum,0,2);
    }
}
//Changes 8-digit number to MDY date format
function dateSlice ($fDate = 01022012){
    $fDay = numTrim(substr($fDate,0,2));
    $fMonth = numTrim(substr($fDate,2,2));
    $fYear = substr($fDate,4,4);
    return $fMonth. ", ". $fDay. ", ". $fYear;
}

function trimDate ($fDate, $tdNum){
    if ($tdNum == 0){
        return $tDstring = numTrim(substr($fDate,0,2));
    }
    if ($tdNum == 1) {
        return $tdString = numTrim(substr($fDate,2,2));
    }
    if ($tdNum == 2) {
        return $tdString = substr($fDate,4,4);
    }
}

$sortR = fopen("dlist.txt","r");

$inti = -1;
$nemt = "";

while(! feof($sortR)) {
    $inti++;
    $nemt = fgetcsv($sortR);
    if ($nemt != "") {
    $sarr[$inti] = $nemt;
    }
}
fclose($sortR);

//print_r($sarr);


$sortIt = $_POST["fSDate"];
$fix = 0;
//sort list either from oldest or most recent. Only accepts lists that has 2 or more items
if($sortIt == "fSR" && count($sarr) > 1){
    while($fix < 3){
        $temp;
        for ($j = 1; $j < count($sarr);$j++) {
            $val = 0;
            if(trimDate($sarr[$j][5],2) > trimDate($sarr[$j - 1][5],2)){
                $val++;
            }
            if(trimDate($sarr[$j][5],1) > trimDate($sarr[$j - 1][5],1)){
                $val++;
            }
            if(trimDate($sarr[$j][5],0) > trimDate($sarr[$j - 1][5],0)){
                $val++;
            }
            
            if($val > 0){
                $temp = $sarr[$j - 1];
                $sarr[$j - 1] = $sarr[$j];
                $sarr[$j] = $temp;
            }
        }
        if ($val == 0){
            $fix++;
        }
    }
} elseif($sortIt == "fSO" && count($sarr) > 1){
    while($fix < 3){
        $temp;
        for ($j = 1; $j < count($sarr);$j++) {
            $val = 0;
            if(trimDate($sarr[$j][5],2) < trimDate($sarr[$j - 1][5],2)){
                $val++;
            }
            if(trimDate($sarr[$j][5],1) < trimDate($sarr[$j - 1][5],1)){
                $val++;
            }
            if(trimDate($sarr[$j][5],0) < trimDate($sarr[$j - 1][5],0)){
                $val++;
            }
            
            if($val > 0){
                $temp = $sarr[$j - 1];
                $sarr[$j - 1] = $sarr[$j];
                $sarr[$j] = $temp;
            }
        }
        if ($val == 0){
            $fix++;
        }
    }
} else {
    echo "List must contain at least two items for sort to work.";
}

//print_r($sarr);

/*
for($i = 0; $i < count($sarr);$i++) {
    echo $sarr[$i][0]. ",". $sarr[$i][5]. ", and trim: ".  trimDate($sarr[$i][5],2). "<br/>";
}*/
$brk = "\n";
if(count($sarr) > 1){
    $sortW = fopen("dlist.txt", "w");
    for($i = 0; $i < count($sarr);$i++) {
        $line = $sarr[$i][0]. ",". $sarr[$i][1]. ",". $sarr[$i][2]. ",". $sarr[$i][3]. ",". $sarr[$i][4]. ",". $sarr[$i][5];
        fwrite($sortW, $line);
        fwrite($sortW, $brk);
    }
    echo "Sort was successful. The new order is:<br/>";
    fclose($sortW);

    for($i = 0; $i < count($sarr);$i++) {
        echo $sarr[$i][0]. ",". $sarr[$i][5]. "<br/>";
    }
    echo "Print Entire List to see entire contents. <br/>";
}
}
?>
</body>
</html>