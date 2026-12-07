<?php
session_start();
require_once 'get-data.php';

if (!isset($_SESSION['school'])) {
    $_SESSION['school'] = generateClasses();
}
 
$classes = $_SESSION['school'];
$subjects = DATA['subjects'];
$type = $_GET['stat_type'] ?? '';
$cls = $_GET['class'] ?? '';
$stu = $_GET['student'] ?? '';
 
function calculateAvg($grades) {
    $arr = is_array($grades) ? $grades : [$grades];
    return count($arr) > 0 ? array_sum($arr) / count($arr) : 0;
}
 
function getStudentAvg($student) {
    $sum = 0; $cnt = 0;
    if (isset($student['grades']) && is_array($student['grades'])) {
        foreach ($student['grades'] as $grades) {
            $arr = is_array($grades) ? $grades : [$grades];
            $sum += array_sum($arr);
            $cnt += count($arr);
        }
    }
    return $cnt > 0 ? $sum / $cnt : 0;
}

function getStudentName($student) {
    return ($student['lastname'] ?? '') . ' ' . ($student['firstname'] ?? '');
}
 
function getTopStudents($classesData, $limit = 5) {
    $all = [];
    foreach ($classesData as $cName => $stList) {
        if (is_array($stList)) {
            foreach ($stList as $s) {
                if (is_array($s)) {
                    $name = getStudentName($s);
                    $all[] = ['name' => $name, 'class' => $cName, 'avg' => getStudentAvg($s)];
                }
            }
        }
    }
    usort($all, fn($a, $b) => $b['avg'] <=> $a['avg']);
    return array_slice($all, 0, $limit);
}
 
function calculateSubjectAvg($studentsList, $subjectsList) {
    $totals = []; $counts = [];
    foreach ($studentsList as $s) {
        if (isset($s['grades']) && is_array($s['grades'])) {
            foreach ($s['grades'] as $subj => $grades) {
                $arr = is_array($grades) ? $grades : [$grades];
                $totals[$subj] = ($totals[$subj] ?? 0) + array_sum($arr);
                $counts[$subj] = ($counts[$subj] ?? 0) + count($arr);
            }
        }
    }
    $averages = [];
    foreach ($subjectsList as $subj) {
        $averages[$subj] = (($counts[$subj] ?? 0) > 0) ? $totals[$subj] / $counts[$subj] : 0;
    }
    return $averages;
}
 
function getBestStudentForSubject($stList, $subj) {
    $filtered = [];
    foreach ($stList as $s) {
        if (isset($s['grades'][$subj])) {
            $name = getStudentName($s);
            $filtered[] = ['name' => $name, 'avg' => calculateAvg($s['grades'][$subj])];
        }
    }
    usort($filtered, fn($a, $b) => $b['avg'] <=> $a['avg']);
    return $filtered[0] ?? null;
}
?>
<!DOCTYPE html>
<html lang="hu">
<head>
    <meta charset="UTF-8">
    <title>Statisztikák:</title>
    <style>
        body { font-family: 'Times New Roman', Times, serif, sans-serif; margin: 20px; }
        table { border-collapse: collapse; width: 100%; margin-top: 10px; margin-bottom: 20px; }
        th, td { border: 1px solid #ddd; padding: 8px; text-align: left; }
        th { background-color: #E7DDC4; color: black; }
    </style>
</head>
<body>
    <p><a href="index.php">&larr; Vissza</a></p>
    <h2>Statisztikák:</h2>
 
    <form method="GET">
        <select name="stat_type" onchange="this.form.submit()">
            <option value="">-- Válasszon --</option>
            <option value="top" <?php if($type=='top') echo 'selected'; ?>>1. Legjobb tanulók</option>
            <option value="avgs" <?php if($type=='avgs') echo 'selected'; ?>>2. Tantárgyi átlagok</option>
            <option value="top_subj" <?php if($type=='top_subj') echo 'selected'; ?>>3. Legjobbak tantárgyanként</option>
        </select>
 
        <?php if($type === 'avgs'): ?>
            <select name="class" onchange="this.form.submit()">
                <option value="">Minden osztály</option>
                <?php foreach(array_keys($classes) as $c): ?>
                    <option value="<?php echo htmlspecialchars($c); ?>" <?php if($cls==$c) echo 'selected'; ?>><?php echo htmlspecialchars($c); ?></option>
                <?php endforeach; ?>
            </select>
            <?php if($cls && isset($classes[$cls])): ?>
                <select name="student" onchange="this.form.submit()">
                    <option value="">Minden diák</option>
                    <?php foreach($classes[$cls] as $s): ?>
                        <?php $sName = getStudentName($s); ?>
                        <option value="<?php echo htmlspecialchars($sName); ?>" <?php if($stu==$sName) echo 'selected'; ?>><?php echo htmlspecialchars($sName); ?></option>
                    <?php endforeach; ?>
                </select>
            <?php endif; ?>
        <?php endif; ?>
    </form>
    <hr>
 
    <?php
    if($type === 'top') {
        echo "<h3>Az 5 legjobb iskolai tanuló</h3>";
        $topStudents = getTopStudents($classes, 5);
        echo "<table><tr><th>Helyezés</th><th>Név</th><th>Osztály</th><th>Átlag</th></tr>";
        $rank = 1;
        foreach($topStudents as $s) {
            echo "<tr><td>{$rank}.</td><td>" . htmlspecialchars($s['name']) . "</td><td>" . htmlspecialchars($s['class']) . "</td><td>" . number_format($s['avg'], 2) . "</td></tr>";
            $rank++;
        }
        echo "</table>";
 
        echo "<h3>Legjobb tanulók osztályonként</h3>";
        echo "<table><tr><th>Osztály</th><th>Legjobb diák</th><th>Átlag</th></tr>";
        foreach($classes as $cName => $stList) {
            $sortedClass = $stList;
            usort($sortedClass, fn($a, $b) => getStudentAvg($b) <=> getStudentAvg($a));
            $best = $sortedClass[0] ?? null;
            $bestAvg = $best ? getStudentAvg($best) : 0;
            $bestName = $best ? getStudentName($best) : '-';
            echo "<tr><td>" . htmlspecialchars($cName) . "</td><td>" . htmlspecialchars($bestName) . "</td><td>" . number_format($bestAvg, 2) . "</td></tr>";
        }
        echo "</table>";
 
    } elseif($type === 'avgs') {
        if($stu && $cls && isset($classes[$cls])) {
            echo "<h3>" . htmlspecialchars($stu) . " (" . htmlspecialchars($cls) . ") átlagai</h3><table><tr><th>Tantárgy</th><th>Átlag</th></tr>";
            foreach($classes[$cls] as $s) {
                if(getStudentName($s) === $stu && isset($s['grades'])) {
                    foreach($s['grades'] as $subj => $g) {
                        echo "<tr><td>" . htmlspecialchars($subj) . "</td><td>" . number_format(calculateAvg($g), 2) . "</td></tr>";
                    }
                }
            }
            echo "</table>";
        } elseif($cls && isset($classes[$cls])) {
            echo "<h3>" . htmlspecialchars($cls) . " osztály tantárgyi átlagai</h3><table><tr><th>Tantárgy</th><th>Átlag</th></tr>";
            $avgs = calculateSubjectAvg($classes[$cls], $subjects);
            foreach($avgs as $subj => $avg) {
                echo "<tr><td>" . htmlspecialchars($subj) . "</td><td>" . number_format($avg, 2) . "</td></tr>";
            }
            echo "</table>";
        } else {
            echo "<h3>Iskolai tantárgyi átlagok</h3><table><tr><th>Tantárgy</th><th>Átlag</th></tr>";
            $allStudentsFlat = [];
            foreach($classes as $stList) {
                if(is_array($stList)) {
                    $allStudentsFlat = array_merge($allStudentsFlat, $stList);
                }
            }
            $avgs = calculateSubjectAvg($allStudentsFlat, $subjects);
            foreach($avgs as $subj => $avg) {
                echo "<tr><td>" . htmlspecialchars($subj) . "</td><td>" . number_format($avg, 2) . "</td></tr>";
            }
            echo "</table>";
        }
    } elseif($type === 'top_subj') {
        echo "<h3>Legjobbak tantárgyanként</h3>";
        foreach($subjects as $subj) {
            echo "<h4>Tantárgy: " . htmlspecialchars($subj) . "</h4><table><tr><th>Osztály</th><th>Legjobb diák</th><th>Átlag</th></tr>";
            foreach($classes as $cName => $stList) {
                $best = getBestStudentForSubject($stList, $subj);
                $bName = ($best && isset($best['name'])) ? $best['name'] : '-';
                echo "<tr><td>" . htmlspecialchars($cName) . "</td><td>" . htmlspecialchars($bName) . "</td><td>" . ($best ? number_format($best['avg'], 2) : '-') . "</td></tr>";
            }
            echo "</table>";
        }
    }
    ?>
</body>
</html>