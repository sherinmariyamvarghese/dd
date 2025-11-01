<?php
interface StudentInfo {
    public function displayDetails(); 
}

class Student implements StudentInfo {
    public $name;
    public $rollNo;

    public function __construct($name, $rollNo) {
        $this->name = $name;
        $this->rollNo = $rollNo;
    }

    public function displayDetails() {
        echo "Student Name: " . $this->name . "<br>";
        echo "Roll Number: " . $this->rollNo . "<br><br>";
    }
}

$student1 = new Student("deric", "29");
$student2 = new Student("dennis", "30");

$student1->displayDetails();
$student2->displayDetails();
?>
