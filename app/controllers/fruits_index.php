<?php
include 'app/lib/databaseconnect.php';

// database actions
$sql = 'SELECT `id`, `name`, `color`, `sweetness`, `season` FROM `fruits`';
// $sql = 'SELECT * FROM `fruits`'
// $sql = 'SELECT * FROM `fruits` ORDER BY `id` ASC';

$result = mysqli_query($connection, $sql);
$rowCount = mysqli_num_rows($result);

$fruits = [];

if ($rowCount > 0) {
    while ($fruit = mysqli_fetch_assoc($result)) {
        $fruits[] = $fruit;
    }
}
mysqli_free_result($result);


// render data into table
$bodyTable = '';
if ($rowCount > 0) {

    foreach ($fruits as $fruit) 
    {
        $id = $fruit['id'];
        // die($id);

        $bodyTable .= '<tr>';
        foreach ($fruit as $value) {
            $bodyTable .= '<td>' . $value . '</td>';
        }
        $bodyTable .='<td>
                         <a class="action-buttons" href="?controller=fruit_show&id='.$id.'">
                            👁️
                        </a>
                    </td>';

        $bodyTable .= '</tr>';
    }
}

// build html
?>
<h2>Alle fruitsoorten</h2>
<?php if ($rowCount === 0): ?>
    <p>Geen fruitsoorten gevonden. De query is gelukt, maar de tabel is leeg.</p>
<?php else: ?>
    <p>Aantal records: <?= $rowCount ?></p>
    <div class="fruit-table-wrapper">
        <table>
            <tr><caption>Alle fruitsoorten</caption><tr>
            <thead><tr>
                <th>id</th>
                <th>name</th>
                <th>color</th>
                <th>sweetness</th>
                <th>season</th>
                <th>actions</th>
            </tr></thead>
            <tbody><?= $bodyTable ?></tbody>
        </table>
    </div>
<?php endif; ?>
