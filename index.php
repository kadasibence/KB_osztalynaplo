<?php
session_start();
require_once 'get-data.php';
if (!isset($_SESSION['school'])) {
    $_SESSION['school'] = generateClasses();
}
?>
<!DOCTYPE html>
<html lang="hu">
<head>
    <meta charset="UTF-8">
    <title>Iskolanévsor</title>
    <style>
body{
    font-family: Arial, sans-serif;
    margin: 20px;
}

nav ul{
    list-style: none;
    padding: 0;
}

nav li{
    margin-bottom: 10px;
}

#wrapper{
    display: flex;
    gap: 40px;
}

#content{
    min-width: 200px;
}

.student{
    color: #1a56a0;
    text-decoration: none;
}

.student:hover{
    text-decoration: underline;
}

table{
    border-collapse: collapse;
}

th, td{
    border: 1px solid #999;
    padding: 6px 12px;
    text-align: left;
}

th{
    background: #eee;
}
</style>
</head>
<body>
    <nav>
        <ul>
            <li><button id="btn-all">Teljes iskolanévsor</button></li>
            <li>
                <label for="classSelect">Osztály szerinti névsor: </label>
                <select id="classSelect">
                    <option value="">Válasszon osztályt</option>
                    <?php foreach (array_keys($_SESSION['school']) as $className): ?>
                        <option value="<?php echo htmlspecialchars($className); ?>"><?php echo htmlspecialchars($className); ?></option>
                    <?php endforeach; ?>
                </select>
            </li>
        </ul>
    </nav>
    <hr>
    <div id="wrapper">
        <div id="content"></div>
        <div id="grades"></div>
    </div>

    <script src="app.js"></script>
<a href="statistics.php">Statisztika</a>
</body>
</html>