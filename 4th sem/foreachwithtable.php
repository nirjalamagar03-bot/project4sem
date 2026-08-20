<?php
$students = [
    ["Ram","BCA",75],
    ["Sita","BIT",89],
    ["Gita","BTM",99],
    ["Bijay","BHA",67]
];
?>

<html>
<head>
    <title>Student Table</title>
</head>
<body>
    <table border="2">
        <tr>
            <th>Name</th>
            <th>Faculty</th>
            <th>Mark</th>
        </tr>

        <?php foreach($students as $student){ ?>
        <tr>
            <td><?php echo $student[0]; ?></td>
            <td><?php echo $student[1]; ?></td>
            <td><?php echo $student[2]; ?></td>
        </tr>
        <?php } ?>

    </table>
</body>
</html>