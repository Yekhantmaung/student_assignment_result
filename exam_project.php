<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Student Examination Assignment</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<div class="container">
    <h2>Student Assignment Result</h2>
    <form method="POST" action="">
        <div class="form-group">
            <label>Student Name:</label>
            <input type="text" name="name" required placeholder="Enter student name">
        </div>
        <div class="form-group">
            <label>Myanmar (မြန်မာစာ):</label>
            <input type="number" name="myanmar" min="0" max="100" required>
        </div>
        <div class="form-group">
            <label>English (အင်္ဂလိပ်စာ):</label>
            <input type="number" name="english" min="0" max="100" required>
        </div>
        <div class="form-group">
            <label>Mathematics (သင်္ချာ):</label>
            <input type="number" name="math" min="0" max="100" required>
        </div>
        <button type="submit" name="calculate">Check Result</button>
    </form>

    <?php
    
    if (isset($_POST['calculate'])) {
        $name = htmlspecialchars($_POST['name']);
        $myanmar = intval($_POST['myanmar']);
        $english = intval($_POST['english']);
        $math = intval($_POST['math']);

        
        $total_marks = $myanmar + $english + $math;
        $average = $total_marks / 3;

        
        if ($myanmar >= 40 && $english >= 40 && $math >= 40) {
            $status = "Passed";
            $class_name = "pass";
        } else {
            $status = "Failed";
            $class_name = "fail";
        }

        
        if ($status == "Failed") {
            $grade = "F";
        } elseif ($average >= 80) {
            $grade = "A (Excellent)";
        } elseif ($average >= 60) {
            $grade = "B (Good)";
        } elseif ($average >= 50) {
            $grade = "C (Satisfactory)";
        } else {
            $grade = "D (Pass)";
        }

        
        echo "<div class='result $class_name'>";
        echo "<h3>Result for: $name</h3>";
        echo "<p>Total Marks: <strong>$total_marks / 300</strong></p>";
        echo "<p>Average: <strong>" . round($average, 2) . "%</strong></p>";
        echo "<p>Exam Status: <strong>$status</strong></p>";
        echo "<p>Grade: <strong>$grade</strong></p>";
        echo "</div>";
    }
    ?>
</div>

</body>
</html>