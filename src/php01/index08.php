<?php
// $people = [
//     [
//         "name" => "Taro",
//         "age" => "25歳",
//         "sex" => "men"
//     ],
//     [
//         "name" => "Jiro",
//         "age" => "20歳",
//         "sex" => "men"
//     ],
//     [
//         "name" => "Hanako",
//         "age" => "16歳",
//         "sex" => "women"
//     ]
// ];
// foreach($people as $n){
//     echo $n["name"] . "(" . $n["age"] . $n["sex"] . ")" . "<br/>";
// }

$people = [
    //[名前, 年齢, 性別]
    ["Taro", 25, "men"],
    ["Jiro", 20, "men"],
    ["Hanako", 16, "women"]
];
foreach($people as $Npeople){
    echo $Npeople[0] . "(" . $Npeople[1] . "歳" . $Npeople[2] . ")" . "<br/>";
}