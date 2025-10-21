<?php

$values = [1, 2, true, false, null, '0', 'John'];

//       0, 1, 2, 3
$even = [2, 4, 6, 8];

//           0, 1, 2, 3, 4
$odd = array(1, 3, 5, 7, 9);

$post = [
    "id" => 1,
    "title" => "Welcome to PHP",
    "description" => "PHP is a server script language.",
];

$coordinates = [ [1, 2], [3, 4], [5, 6], [8, 2] ];

$students = [
    [
    "firstname" => "Banabas",
    "lastname" => "Juliet",
    "age" => 40,
    ],

    [
        "firstname" => "Bob",
        "lastname" => "Smith",
        "age" => 22,
    ],

    [
        "firstname" => "Charlie",
        "lastname" => "Brown",
        "age" => 19,
    ]
];

echo $coordinates[3][0]; // 8
echo $coordinates[1][1]; // 4

echo '<pre>';
var_dump($values);
echo '</pre>';
var_dump($even);
echo '</pre>';
var_dump($odd);
print_r($post);
print_r($students);
echo '</pre>';

foreach ($students as $student) {
    echo $student["firstname"] . "<br />" . $student["lastname"] . ' is ' . $student["age"] . ' years old.<br>';
}