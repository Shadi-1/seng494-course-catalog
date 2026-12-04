<?php

namespace Database\Seeders;

use App\Models\Course;
use App\Models\Instructor;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $inst1 = Instructor::create([
            'name' => 'Dr. Ahmed Al-Mansoor',
            'email' => 'a.almansoor@university.edu',
            'department' => 'Software Engineering',
        ]);

        $inst2 = Instructor::create([
            'name' => 'Dr. Sara Al-Qahtani',
            'email' => 's.alqahtani@university.edu',
            'department' => 'Computer Science',
        ]);

        $inst3 = Instructor::create([
            'name' => 'Dr. Omar Al-Harbi',
            'email' => 'o.alharbi@university.edu',
            'department' => 'Information Systems',
        ]);

        $courses = [
            ['instructor_id' => $inst1->id, 'code' => 'SENG 494', 'title' => 'Web Engineering & Frameworks', 'description' => 'Building modern web apps using MVC and Laravel.', 'credits' => 3],
            ['instructor_id' => $inst1->id, 'code' => 'SENG 352', 'title' => 'Software Design & Architecture', 'description' => 'Design patterns, SOLID principles, and architecture.', 'credits' => 3],
            ['instructor_id' => $inst1->id, 'code' => 'SENG 364', 'title' => 'Software Process Modelling', 'description' => 'Agile workflows, DevOps, and process modeling.', 'credits' => 3],
            ['instructor_id' => $inst1->id, 'code' => 'SENG 410', 'title' => 'Software Testing', 'description' => 'Unit testing, integration testing, and quality assurance.', 'credits' => 3],
            ['instructor_id' => $inst2->id, 'code' => 'CS 301', 'title' => 'Data Structures & Algorithms', 'description' => 'Trees, graphs, sorting, and algorithm analysis.', 'credits' => 4],
            ['instructor_id' => $inst2->id, 'code' => 'CS 340', 'title' => 'Database Systems', 'description' => 'Relational databases, SQL queries, and normalization.', 'credits' => 3],
            ['instructor_id' => $inst2->id, 'code' => 'CS 420', 'title' => 'Artificial Intelligence', 'description' => 'Search algorithms, machine learning, and intelligent agents.', 'credits' => 3],
            ['instructor_id' => $inst3->id, 'code' => 'IS 210', 'title' => 'Enterprise Systems', 'description' => 'ERP systems and business process integration.', 'credits' => 3],
            ['instructor_id' => $inst3->id, 'code' => 'IS 330', 'title' => 'Information Security', 'description' => 'Encryption, network security, and secure software.', 'credits' => 3],
            ['instructor_id' => $inst3->id, 'code' => 'IS 405', 'title' => 'Cloud Computing', 'description' => 'Cloud architecture, containers, and deployment.', 'credits' => 3],
        ];

        foreach ($courses as $course) {
            Course::create($course);
        }
    }
}