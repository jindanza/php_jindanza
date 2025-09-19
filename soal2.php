<?php
$host = "localhost";
$port = 3307;
$user = "root";
$pass = "";
$db   = "testdb";

$conn = new mysqli($host, $user, $pass, $db, $port);
if ($conn->connect_error) {
    die("Koneksi gagal: " . $conn->connect_error);
}

$search = "";
if (isset($_GET['search']) && $_GET['search'] != "") {
    $search = $conn->real_escape_string($_GET['search']);
    $sql = "SELECT h.hobi, COUNT(DISTINCT h.person_id) AS jumlah_person
            FROM hobi h
            JOIN person p ON p.id = h.person_id
            WHERE h.hobi LIKE '%$search%'
            GROUP BY h.hobi
            ORDER BY jumlah_person DESC";
} else {
    $sql = "SELECT h.hobi, COUNT(DISTINCT h.person_id) AS jumlah_person
            FROM hobi h
            JOIN person p ON p.id = h.person_id
            GROUP BY h.hobi
            ORDER BY jumlah_person DESC";
}

$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html>
<head>
    <title>Laporan Hobi</title>
    <style>
        table { border-collapse: collapse; width: 50%; }
        th, td { border: 1px solid black; padding: 8px; text-align: left; }
    </style>
</head>
<body>
    <h2>Laporan Jumlah Orang per Hobi</h2>

    <form method="get">
        <label>Cari Hobi:</label>
        <input type="text" name="search" value="<?= htmlspecialchars($search) ?>">
        <button type="submit">Search</button>
    </form>

    <br>

    <table>
        <tr>
            <th>Hobi</th>
            <th>Jumlah Person</th>
        </tr>
        <?php while ($row = $result->fetch_assoc()) { ?>
            <tr>
                <td><?= htmlspecialchars($row['hobi']) ?></td>
                <td><?= $row['jumlah_person'] ?></td>
            </tr>
        <?php } ?>
    </table>

</body>
</html>

<?php $conn->close(); ?>
