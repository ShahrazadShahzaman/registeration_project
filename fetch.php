<?php
require 'connect.php';
$sql = "SELECT * from registration";
$result = $conn-> query($sql);

if ($result ->num_rows > 0){
    while($row = $result->fetch_assoc()){
echo "<tr>
<td>{$row ['id']}</td>
<td>{$row ['firstname']}</td>
<td>{$row ['lastname']}</td>
<td>{$row ['dob']}</td>
<td>{$row ['Email']}</td>
<td>{$row ['phonenum']}</td>
</tr>
";
}
}else {
    echo "<tr><td colspan='4'>No users found</td></tr>";
}
?>