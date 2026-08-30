<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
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

<body>
    <?php
    //create one multi dimentional array with sub array
    $students = [
        'mohit' => [
            'maths' => ['obtained' => 85, 'total' => 100],
            'english' => ['obtained' => 78, 'total' => 100],
            'science' => ['obtained' => 72, 'total' => 100],
            'hindi' => ['obtained' => 88, 'total' => 100],
            'gujarati' => ['obtained' => 80, 'total' => 100],
            'social science' => ['obtained' => 75, 'total' => 100]

        ]
    ];

    foreach ($students as $student_name => $subjects) {
        $name = $student_name;
        $obtained_marks = 0;
        $total_marks = 0;
        $percentage = 0;
        $card = [];

        foreach ($subjects as $marks) {
            $obtained_marks += $marks['obtained'];
            $total_marks += $marks['total'];
        }

        $percentage = ($obtained_marks / $total_marks) * 100;
        $percentage = number_format($percentage, 2) . "%";
        
        //new array
        $card = [
            'student_name' => $name,
            'obtained_marks' => $obtained_marks,
            'total_marks' => $total_marks,
            'percentage' => $percentage
        ];

        //print_r($card);
    
    }

    ?>
    <div class="card" style="width: 18rem;">
        <div class="card-header">
            <?php
            echo "Student Name : " . $card['student_name'] . "<br>";
            ?>
        </div>
        <ul class="list-group list-group-flush">
            <li class="list-group-item"><?php echo "Obtain Marks : " . $card['obtained_marks']; ?></li>
            <li class="list-group-item"><?php echo "Total Marks : " . $card['total_marks']; ?></li>
            <li class="list-group-item"><?php echo "Percentage : " . $card['percentage']; ?></li>
        </ul>
    </div>
</body>

</html>