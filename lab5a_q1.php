<!DOCTYPE html>
<html lang="en">
<head>
    <title>Lab 5a Q1</title>
</head>
<body>

    <?php
        $name = "NUR HUSNA BINTI OTHMAN";
        $matric = "AI250068";
        $course = "BIC21203";
        $year = "Year 2";
        $address = "NO 28 JALAN 3 DESA MAHKOTA
    KG SG KEMBONG HILIR BANGI 43000 KAJANG
    SELANGOR";
    ?>

    <table border="1">
        <tr>
            <td>Name</td>
            <td><?php echo $name; ?></td>
        </tr>
        <tr>
            <td>Matric Number</td>
            <td><?php echo $matric; ?></td>
        </tr>
        <tr>
            <td>Course</td>
            <td><?php echo $course; ?></td>
        </tr>
        <tr>
            <td>Year of Study</td>
            <td><?php echo $year; ?></td>
        </tr>
        <tr>
            <td>Address</td>
            <td><?php echo $address; ?></td>
        </tr>
    </table>

</body>
</html>