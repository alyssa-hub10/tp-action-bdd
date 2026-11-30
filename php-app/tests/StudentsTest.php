<?php

use App\Students;
use PHPUnit\Framework\TestCase;

final class StudentsTest extends TestCase
{
    private \PDO $pdo;

    protected function setUp(): void
    {
        $this->pdo = Students::connect();
        $this->pdo->exec("TRUNCATE TABLE students RESTART IDENTITY;");
    }

    public function testAddAndGetStudent(): void
    {
        $id = Students::add($this->pdo, "Amel", 15.0);
        $student = Students::get($this->pdo, $id);

        $this->assertNotNull($student);
        $this->assertSame("Amel", $student["name"]);
        $this->assertSame(15.0, $student["grade"]);
    }

    public function testGetNonExistentStudentReturnsNull(): void
    {
        $this->assertNull(Students::get($this->pdo, 999999));
    }

    public function testAverageGrade(): void
    {
        Students::add($this->pdo, "Amel", 10.0);
        Students::add($this->pdo, "Karim", 14.0);

        $this->assertSame(12.0, Students::average($this->pdo));
    }
}