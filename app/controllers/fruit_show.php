<?php
include 'app/lib/databaseconnect.php';


// database actions
$sql = 'SELECT * FROM `fruits` WHERE id = '.$_GET['id'];
$result = mysqli_query($connection, $sql);

$fruit = [];
$fruit = mysqli_fetch_assoc($result);
mysqli_free_result($result);


// render data in list
$bodyTable = '';
$bodyList = '<ul>';
if (!empty($fruit)) {
    foreach ($fruit as $key => $value) 
    {
        $bodyList .= '<li>'. $key .":&emsp;&emsp;".$value.'</li>';
    }
}
$bodyList .= '</ul>';


// build html
?>
<h2>Alle fruitsoorten</h2>
<?php if(empty($fruit)) : ?>
    <p>Geen fruit gevonden met id: <? echo $_GET['id'];?>.</p>
<?php else: ?>
    <div class="fruit-table-wrapper">
        <?= $bodyList ?>
    </div>
<?php endif; ?>
