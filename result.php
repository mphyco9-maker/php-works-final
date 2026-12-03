<?php

class Student {

    private string $name;
    private float $cgpa;

    public function __construct(string $name, float $cgpa) {
        $this->name = $name;
        $this->cgpa = $cgpa;
    }

    public function getName(): string {
        return $this->name;
    }

    public function getCgpa(): float {
        return $this->cgpa;
    }
}

$student1 = new Student("Nadia", 3.8);
$student2 = new Student("Karim", 3.5);

echo $student1->getName() . ": " . $student1->getCgpa() . "<br>";
echo $student2->getName() . ": " . $student2->getCgpa();

?>