<?php
class Student {
    private string $name;
    private array $courses = [];
    private float $courseFee = 1450.0;

    public function __construct(string $name) {
        $this->name = $name;
    }

    public function enrollCourse(string $course): void {
        if (!in_array($course, $this->courses)) {
            $this->courses[] = $course;
            echo "Course '{$course}' added for {$this->name}.<br>";
        } else {
            echo "Course '{$course}' already enrolled.<br>";
        }
    }

    public function dropCourse(string $course): void {
        $key = array_search($course, $this->courses);
        if ($key !== false) {
            unset($this->courses[$key]);
            $this->courses = array_values($this->courses); // reindex
            echo "Course '{$course}' removed for {$this->name}.<br>";
        } else {
            echo "Course '{$course}' not found.<br>";
        }
    }

    public function getTotalFee(): float {
        return count($this->courses) * $this->courseFee;
    }

    public function showEnrollment(): void {
        echo "<h3>Student: {$this->name}</h3>";
        if (empty($this->courses)) {
            echo "No courses enrolled.<br>";
        } else {
            echo "Enrolled Courses: " . implode(", ", $this->courses) . "<br>";
            echo "Total Enrollment Fee: PHP " . number_format($this->getTotalFee(), 2) . "<br>";
        }
        echo "<hr>";
    }
}

// Example 
$student1 = new Student("Juan Dela Cruz");
$student1->enrollCourse("Mathematics");
$student1->enrollCourse("Science");
$student1->enrollCourse("English");

$student1->dropCourse("Science");
$student1->showEnrollment();

$student2 = new Student("Maria Santos");
$student2->enrollCourse("History");
$student2->enrollCourse("Biology");
$student2->showEnrollment();
?>
