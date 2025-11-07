<?php

// string
// number
// boolean
// null
// array

// string
// $prefix = "Mr ";
// $name = "hlaing min than";

// echo $prefix . $name;

// number
// $number1 = 10;
// $number2 = 20;

// echo $number2 % $number1;

//boolean & null shouldn't be use with echo
// $isMarried = true;
// // echo $isMarried;//cast true -> 1, false -> nothing

// $empty = null;

// var_dump($isMarried);

//vardump -> developer
//echo -> user

//numeric array

// $users = ["hlaing min than", "mg mg"];
// $users[2] = "aung aung";
// var_dump($users); // length - 3 ,last index  -2

//associated array

// $user = [
//     "name"  => "hlaing min than",
//     "age" => 24,
//     "isMarried" => true
// ];

// var_dump($user["age"]);


// arithmethic (+,-,*,%)
// comparison operator (> < == === >= <=) -> boolean
// logical operator (and or not)

// = == ===

// $name = "12"; //assignment
// var_dump($name == 12); //assignment

// && || !
// $name = "hlaing min than";
// $age = 15;
// var_dump($name === "hlaing min Than" || $age === 24);
// var_dump(!($name === "hlaing min Than" || $age === 24));

// function canDrive($name, $age)
// {
//     if ($age > 18) {
//         echo $name . " can drive";
//     } else {
//         echo $name . " cannot drive";
//     }
// }

// canDrive("aung aung", 20);
// canDrive("mg mg", 20);
// canDrive("kyaw kyaw", 20);


// $users = ["hlaing min than", "mg mg"];
// foreach ($users as $user) {
//     echo $user;
// }


//Data structure ->2 (1 - Array of associated array [[],[]]) 

// $users = [
//     [
//         "name" => "hlaing min than",
//         "age" => 24,
//         "address" => "Yangon"
//     ],
//     [
//         "name" => "hlaing min than",
//         "age" => 24,
//         "address" => "Yangon"
//     ],
//     [
//         "name" => "hlaing min than",
//         "age" => 24,
//         "address" => "Yangon"
//     ],
// ];

$courses = [
    [
        "name" => "Vue JS Course",
        "fees" => 10000,
        "chapters" => 12,
        "lessons" => 29
    ],
    [
        "name" => "Laravel Course",
        "fees" => 20000,
        "chapters" => 12,
        "lessons" => 29
    ],
    [
        "name" => "PHP Course",
        "fees" => 5000,
        "chapters" => 12,
        "lessons" => 29
    ],
];
