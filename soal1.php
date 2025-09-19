<?php
if (!isset($_POST['step'])) {
    ?>
    <form method="post">
        <label>Inputkan Jumlah Baris: </label>
        <input type="number" name="rows" required> Contoh: 1
        <br><br>
        <label>Inputkan Jumlah Kolom: </label>
        <input type="number" name="cols" required> Contoh: 3
        <br><br>
        <input type="hidden" name="step" value="1">
        <input type="submit" value="SUBMIT">
    </form>
    <?php
} elseif ($_POST['step'] == 1) {
    $rows = (int)$_POST['rows'];
    $cols = (int)$_POST['cols'];
    ?>
    <form method="post">
        <?php
        for ($i = 1; $i <= $rows; $i++) {
            for ($j = 1; $j <= $cols; $j++) {
                echo "$i:$j <input type='text' name='cell[$i][$j]'> ";
            }
            echo "<br>";
        }
        ?>
        <br>
        <input type="hidden" name="step" value="2">
        <input type="submit" value="SUBMIT">
    </form>
    <?php
} elseif ($_POST['step'] == 2) {
    $cell = $_POST['cell'];
    foreach ($cell as $i => $row) {
        foreach ($row as $j => $value) {
            echo "$i.$j : " . htmlspecialchars($value) . "<br>";
        }
    }
}
?>
