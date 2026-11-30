<?php
session_start();
require_once 'get-data.php';

if (!isset($_SESSION['school'])) {
    $_SESSION['school'] = generateClasses();
}

function printStudents($className, $students) {
    echo "<ul>";
    foreach ($students as $id => $student) {
        $name = htmlspecialchars($student['lastname'] . ' ' . $student['firstname']);
        $class = htmlspecialchars($className);
        echo "<li><a href=\"#\" class=\"student\" data-class=\"{$class}\" data-id=\"{$id}\">{$name}</a></li>";
    }
    echo "</ul>";
}

$action = $_GET['action'] ?? '';

if ($action === 'get_class' && isset($_GET['class'])) {
    $className = $_GET['class'];
    if (isset($_SESSION['school'][$className])) {
        printStudents($className, $_SESSION['school'][$className]);
    } else {
        echo "<p>Nem létező osztály.</p>";
    }
} elseif ($action === 'get_all') {
    foreach ($_SESSION['school'] as $className => $students) {
        echo "<h3>" . htmlspecialchars($className) . "</h3>";
        printStudents($className, $students);
    }
} elseif ($action === 'get_student' && isset($_GET['class']) && isset($_GET['id'])) {
    $className = $_GET['class'];
    $id = (int)$_GET['id'];
    if (!isset($_SESSION['school'][$className][$id])) {
        echo "<p>Nem létező diák.</p>";
    } else {
        $student = $_SESSION['school'][$className][$id];
        echo "<h3>" . htmlspecialchars($student['lastname'] . ' ' . $student['firstname']) . "</h3>";
        echo "<p>Osztály: " . htmlspecialchars($student['class']) . " | Nem: " . $student['gender'] . "</p>";
        echo "<table>";
        echo "<tr><th>Tantárgy</th><th>Jegyek</th><th>Átlag</th></tr>";
        foreach ($student['grades'] as $subject => $grades) {
            $average = round(array_sum($grades) / count($grades), 2);
            echo "<tr>";
            echo "<td>" . htmlspecialchars($subject) . "</td>";
            echo "<td>" . implode(', ', $grades) . "</td>";
            echo "<td>" . $average . "</td>";
            echo "</tr>";
        }
        echo "</table>";
    }
}