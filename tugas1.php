<?php
// Membuat array lalu encode ke JSON
$produk = array(
    "meurtiure" => "biotis",
    "centatop"  => "cba",
    "nk212"     => "sygenta"
);

echo "Hasil JSON Encode:<br>";
echo json_encode($produk);
echo "<br><br>";


// Membuat variabel JSON string
$json_string = '{"meurtiure":"biotis","centatop":"cba","nk212":"sygenta"}';

// Decode ke bentuk PHP Object
$obj = json_decode($json_string);
echo "PHP Object:<br>";
echo "meurtiure: " . $obj->meurtiure . "<br>";
echo "centatop: " . $obj->centatop . "<br>";
echo "nk212: " . $obj->nk212 . "<br><br>";

// Decode ke bentuk PHP Array
$arr = json_decode($json_string, true);
echo "PHP Array:<br>";
echo "meurtiure: " . $arr["meurtiure"] . "<br>";
echo "centatop: " . $arr["centatop"] . "<br>";
echo "nk212: " . $arr["nk212"] . "<br>";
?>
