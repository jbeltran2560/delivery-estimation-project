<html>
<body>
<?php
//Used in listRead, cal
$month = array("0"=>"January","1"=>"February","2"=>"March","3"=>"April","4"=>"May","5"=>"June","6"=>"July","7"=>"August","8"=>"September","9"=>"October","10"=>"November","11"=>"December");
$larr = array();

define("POSTCARD", "postcard");
define("POST_MAX", 6);
define("POST_MIN", 3);
define("LETTER", "letter");
define("LETT_MAX", 11);
define("LETT_MIN", 5);
define("FLAT", "envelope");
define("FLAT_MAX", 15);
define("FLAT_MIN", 12);
define("PARCEL", "parcel");
define("PRCL_MAX", 27);
define("PRCL_MIN", 6);
define("UNDEFINED", "undefinied");



function itemName($inPack){
    switch ($inPack) {
        case "post":
            $inPack = POSTCARD;
            break;
        case "lett":
            $inPack = LETTER;
            break;
        case "flat":
            $inPack = FLAT;
            break;
        case "prcl":
            $inPack = PARCEL;
            break;
        default:
            $inPack = UNDEFINED;
    }
    return $inPack;
}

function itemList($ilArray, $ilNum){
    $ilType = $ilArray[$ilNum][1];
    switch ($ilType) {
        case "post":
            $ilType = "postcard";
            break;
        case "lett":
            $ilType = "letter";
            break;
        case "flat":
            $ilType = "envelope";
            break;
        case "prcl":
            $ilType = "parcel";
            break;
        default:
            $ilType = "undefined";
    }
    $ilText = $ilArray[$ilNum][0]. " was ordered on ". dateSlice($ilArray[$ilNum][3]). ", with expected delivery ". dateSlice($ilArray[$ilNum][4]). ", and arrived ". dateSlice($ilArray[$ilNum][5]). ". The package was a ". $ilArray[$ilNum][2]. " inch long ". $ilType. ".";
    return $ilText;
}
?>
</body>
</html>