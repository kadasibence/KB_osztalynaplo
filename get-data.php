<?php
require_once 'classroom-data.php';

function generateRandStudents() {
    return random_int(10, 15);
}

function generateLast() {
    $lastnames = [];
    $lastnamesCount = count(DATA['lastnames']);
    $studentnum = generateRandStudents();
    while (count($lastnames) < $studentnum) {
        $num = random_int(0, $lastnamesCount - 1);
        if (in_array($num, $lastnames)) {
            continue;
        }
        $lastnames[] = $num;
    }
    return $lastnames;
}

function generateFirst() {
    $gender = random_int(0, 1);
    if ($gender == 0) {
        $firstnameIndex = random_int(0, count(DATA['firstnames']['men']) - 1);
        $firstname = DATA['firstnames']['men'][$firstnameIndex];
    } else {
        $firstnameIndex = random_int(0, count(DATA['firstnames']['women']) - 1);
        $firstname = DATA['firstnames']['women'][$firstnameIndex];
    }
    return $firstname;
}

function stringStudent($lastnameIdx, $firstname) {
    $lastname = DATA['lastnames'][$lastnameIdx];
    return "{$lastname} {$firstname}";
}

function generateStudents() {
    $lastnames = generateLast();
    $students = [];
    foreach ($lastnames as $lastname) {
        $students[] = stringStudent($lastname, generateFirst());
    }
    return $students;
}

function generateClasses() {
    $classes = [];
    foreach (DATA['classes'] as $class) {
        $classes[$class] = generateStudents();
        sort($classes[$class]);
    }
    return $classes;
}