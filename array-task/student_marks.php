<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>marksheet</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.4.1/dist/css/bootstrap.min.css"
        integrity="sha384-Vkoo8x4CGsO3+Hhxv8T/Q5PaXtkKtu6ug5TOeNV6gBiFeWPGFN9MuhOf23Q9Ifjh" crossorigin="anonymous">
    <script src="https://code.jquery.com/jquery-3.4.1.slim.min.js"
        integrity="sha384-J6qa4849blE2+poT4WnyKhv5vZF5SrPo0iEjwBvKU7imGFAV0wwj1yYfoRSJoZ+n"
        crossorigin="anonymous"></script>
    <script src="https://cdn.jsdelivr.net/npm/popper.js@1.16.0/dist/umd/popper.min.js"
        integrity="sha384-Q6E9RHvbIyZFJoft+2mJbHaEWldlvI9IOYy5n3zV9zzTtmI3UksdQRVvoxMfooAo"
        crossorigin="anonymous"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@4.4.1/dist/js/bootstrap.min.js"
        integrity="sha384-wfSDF2E50Y2D1uUdj0O3uMBJnjuUD4Ih7YwaYd1iqfktj0Uod8GCExl3Og8ifwB6"
        crossorigin="anonymous"></script>

</head>
<?php
//create one multi dimentional array

$students = [
    'mohit' => [
        'maths' => ['obtained' => 85, 'total' => 100],
        'english' => ['obtained' => 78, 'total' => 100],
        'science' => ['obtained' => 72, 'total' => 100],
        'hindi' => ['obtained' => 88, 'total' => 100],
        'gujarati' => ['obtained' => 80, 'total' => 100],
        'social science' => ['obtained' => 75, 'total' => 100]
    ],
    'Janki' => [
        'maths' => ['obtained' => 90, 'total' => 100],
        'english' => ['obtained' => 82, 'total' => 100],
        'science' => ['obtained' => 78, 'total' => 100],
        'hindi' => ['obtained' => 85, 'total' => 100],
        'gujarati' => ['obtained' => 88, 'total' => 100],
        'social science' => ['obtained' => 80, 'total' => 100]
    ],
    'Ravi' => [
        'maths' => ['obtained' => 45, 'total' => 100],
        'english' => ['obtained' => 60, 'total' => 100],
        'science' => ['obtained' => 58, 'total' => 100],
        'hindi' => ['obtained' => 72, 'total' => 100],
        'gujarati' => ['obtained' => 64, 'total' => 100],
        'social science' => ['obtained' => 69, 'total' => 100]
    ],
    'Vidhi' => [
        'maths' => ['obtained' => 75, 'total' => 100],
        'english' => ['obtained' => 80, 'total' => 100],
        'science' => ['obtained' => 70, 'total' => 100],
        'hindi' => ['obtained' => 78, 'total' => 100],
        'gujarati' => ['obtained' => 82, 'total' => 100],
        'social science' => ['obtained' => 76, 'total' => 100]
    ],
    'Karan' => [
        'maths' => ['obtained' => 48, 'total' => 100],
        'english' => ['obtained' => 52, 'total' => 100],
        'science' => ['obtained' => 65, 'total' => 100],
        'hindi' => ['obtained' => 60, 'total' => 100],
        'gujarati' => ['obtained' => 57, 'total' => 100],
        'social science' => ['obtained' => 71, 'total' => 100]
    ]
];



?>

<body>
    <table class="table">
        <thead>
            <tr>
                <th scope="col">Sr No</th>
                <th scope="col">Student Name</th>
                <th scope="col">Obtained Marks</th>
                <th scope="col">Total Marks</th>
                <th scope="col">Percentage</th>
            </tr>
        </thead>
        <tbody>
            <?php

            $sr_no = 1;
            foreach ($students as $student_name => $subjects) {
                $name = $student_name;
                $obtained_marks = 0;
                $total_marks = 0;

                foreach ($subjects as $marks) {
                    $obtained_marks += $marks['obtained'];
                    $total_marks += $marks['total'];
                }

                $percentage = number_format(($obtained_marks / $total_marks) * 100, 2) . "%";

                $result = [
                    'student_name' => $name,
                    'obtained_marks' => $obtained_marks,
                    'total_marks' => $total_marks,
                    'percentage' => $percentage
                ];
                ?>
                <tr>
                    <td><?php echo $sr_no++ ?></td>
                    <td><?php echo $result['student_name'] ?></td>
                    <td><?php echo $result['obtained_marks'] ?></td>
                    <td><?php echo $result['total_marks'] ?></td>
                    <td><?php echo $result['percentage'] ?></td>
                </tr>
            <?php } ?>
        </tbody>
    </table>
</body>

</html>