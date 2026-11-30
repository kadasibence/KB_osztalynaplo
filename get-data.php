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
        $genderName = 'fiú';
    } else {
        $firstnameIndex = random_int(0, count(DATA['firstnames']['women']) - 1);
        $firstname = DATA['firstnames']['women'][$firstnameIndex];
        $genderName = 'lány';
    }
    return ['firstname' => $firstname, 'gender' => $genderName];
}

function generateGrades() {
    $subjects = DATA['subjects'];
    shuffle($subjects);
    $subjectCount = random_int(5, count($subjects));
    $grades = [];
    for ($i = 0; $i < $subjectCount; $i++) {
        $gradeCount = random_int(1, 5);
        $list = [];
        for ($j = 0; $j < $gradeCount; $j++) {
            $list[] = random_int(1, 5);
        }
        $grades[$subjects[$i]] = $list;
    }
    return $grades;
}

function generateStudents($class) {
    $lastnames = generateLast();
    $students = [];
    foreach ($lastnames as $lastnameIdx) {
        $first = generateFirst();
        $students[] = [
            'lastname' => DATA['lastnames'][$lastnameIdx],
            'firstname' => $first['firstname'],
            'gender' => $first['gender'],
            'class' => $class,
            'grades' => generateGrades(),
        ];
    }
    usort($students, function ($a, $b) {
        return strcmp($a['lastname'] . ' ' . $a['firstname'], $b['lastname'] . ' ' . $b['firstname']);
    });
    return $students;
}

function generateClasses() {
    $classes = [];
    foreach (DATA['classes'] as $class) {
        $classes[$class] = generateStudents($class);
    }
    return $classes;
}