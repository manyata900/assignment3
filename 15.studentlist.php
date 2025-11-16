<?php
function displayStudents($students, $label) {
    echo $label . ": " . implode(", ", $students) . "<br>";
}

function studentManager() {

    $students = ["Ram", "Sita", "Hari"];
    
    echo str_repeat("=", 50) . "<br>";
    echo "STUDENT LIST MANAGER<br>";
    echo str_repeat("=", 50) . "<br><br>";
    
    displayStudents($students, "Initial students");
    
    $students[] = "Gita";
    $students[] = "Laxman";
    displayStudents($students, "After adding");
    
    $removedStudent = array_pop($students);
    displayStudents($students, "After removing last");
    
    echo "Total students: " . count($students) . "<br>";
    
    $searchStudent = "Ram";
    if (in_array($searchStudent, $students)) {
        echo "$searchStudent is in the list<br>";
    } else {
        echo "$searchStudent is not in the list<br>";
    }
    
    echo str_repeat("=", 50) . "<br>";
}

studentManager();
?>
