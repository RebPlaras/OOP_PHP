<?php
class Student {
    private string $name;
    private array $courses = [];
    private float $courseFee = 1450.0; // flat fee amount per course

    // constructor
    public function __construct(string $name) {
        $this->name = $name;
    }

    // getter for name
    public function getName(): string {
        return $this->name;
    }

    // adding a course with confirmation message
    public function addCourse(string $course): void {
        if (!in_array($course, $this->courses)) {
            $this->courses[] = $course;
            echo "Course '{$course}' added for {$this->name}.\n";
        } else {
            echo "Course '{$course}' is already enrolled.\n";
        }
    }

    // removing a course with confirmation message
    public function removeCourse(string $course): void {
        $key = array_search($course, $this->courses);
        if ($key !== false) {
            unset($this->courses[$key]);
            $this->courses = array_values($this->courses); // reindex
            echo "Course '{$course}' removed for {$this->name}.\n";
        } else {
            echo "Course '{$course}' not found.\n";
        }
    }

    // get list of courses
    public function getCourses(): array {
        return $this->courses;
    }

    // get total enrollment fee
    public function getTotalFee(): float {
        return count($this->courses) * $this->courseFee;
    }
}

// example usage
$student = new Student("Reb Plaras");

// adding a course using the method from the course class
$student->addCourse("Software Engineering 2");
$student->addCourse("Thesis 1");
$student->addCourse("Professional Elective 2");

// removing a course using the method from the course class
$student->removeCourse("Thesis 1");

// show enrolled courses for given student
echo "\nCourses enrolled by " . $student->getName() . ": " . implode(", ", $student->getCourses()) . "\n";

// show total fee based on number of courses (fee * num of courses)
echo "Total Enrollment Fee: ₱ " . number_format($student->getTotalFee(), 2) . "\n";
?>
