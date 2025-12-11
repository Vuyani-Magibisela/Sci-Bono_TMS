<?php

/**
 * Demo Enrollments and Progress Data
 *
 * Creates realistic demo data:
 * - 25 demo learner accounts
 * - 45 enrollments across courses
 * - Sample progress data (5 completed, 6 in-progress, 4 started)
 * - 10 assessment submissions with grades
 */

require_once __DIR__ . '/../../vendor/autoload.php';

use App\Core\Database;

$db = Database::getInstance();
$pdo = $db->getConnection();

echo "Starting Demo Enrollments and Progress seed...\n\n";

$pdo->beginTransaction();

try {
    // Get Dell Solar Lab organization ID
    $stmt = $pdo->query("SELECT id FROM organizations WHERE code = 'DELL-SL' LIMIT 1");
    $org = $stmt->fetch(PDO::FETCH_ASSOC);

    if (!$org) {
        throw new Exception("Dell Solar Lab organization not found. Run 004_dell_solar_lab_program.php first.");
    }

    $orgId = $org['id'];

    // Get course IDs
    $stmt = $pdo->query("SELECT id, code FROM courses WHERE code LIKE 'DELL-%'");
    $courses = $stmt->fetchAll(PDO::FETCH_ASSOC);

    if (count($courses) < 2) {
        throw new Exception("Courses not found. Run 004_dell_solar_lab_program.php first.");
    }

    $courseMap = [];
    foreach ($courses as $course) {
        $courseMap[$course['code']] = $course['id'];
    }

    echo "Found " . count($courses) . " courses\n";

    // Create 25 demo learner accounts
    echo "\nCreating 25 demo learner accounts...\n";

    $learnerNames = [
        ['Thabo', 'Mokoena'], ['Lerato', 'Nkosi'], ['Sipho', 'Dlamini'],
        ['Nomsa', 'Khumalo'], ['Bongani', 'Zulu'], ['Zanele', 'Mthembu'],
        ['Mandla', 'Ndlovu'], ['Precious', 'Mahlangu'], ['Khaya', 'Sithole'],
        ['Naledi', 'Molefe'], ['Thandi', 'Radebe'], ['Jabu', 'Khoza'],
        ['Lindiwe', 'Ngubane'], ['Sbu', 'Vilakazi'], ['Noma', 'Shabalala'],
        ['Vusi', 'Kunene'], ['Zinhle', 'Buthelezi'], ['Mpho', 'Tshabalala'],
        ['Thembi', 'Ntuli'], ['Lucky', 'Mabaso'], ['Ayanda', 'Cele'],
        ['Sizwe', 'Gumede'], ['Nokuthula', 'Mkhize'], ['Sbusiso', 'Mbatha'],
        ['Phindi', 'Dube']
    ];

    $learnerIds = [];
    $stmt = $pdo->prepare("
        INSERT INTO users (email, password, first_name, last_name, role, organization_id, status, email_verified, created_at)
        VALUES (?, ?, ?, ?, 'learner', ?, 'active', 1, NOW())
    ");

    foreach ($learnerNames as $index => $name) {
        $email = strtolower($name[0] . '.' . $name[1]) . '@dellsolarlab.edu';
        $stmt->execute([
            $email,
            password_hash('Learner2024!', PASSWORD_BCRYPT),
            $name[0],
            $name[1],
            $orgId
        ]);
        $learnerIds[] = $pdo->lastInsertId();
    }

    echo "✓ Created 25 learners\n";

    // Create enrollments
    echo "\nCreating enrollments...\n";

    $enrollmentStmt = $pdo->prepare("
        INSERT INTO enrollments (user_id, course_id, status, progress_percentage, enrolled_at)
        VALUES (?, ?, ?, ?, ?)
    ");

    $enrollments = [];

    // Computer Literacy - 20 enrollments
    $cl101Id = $courseMap['DELL-CL101'];
    for ($i = 0; $i < 20; $i++) {
        $status = 'active';
        $progress = 0;
        $enrolledDate = date('Y-m-d H:i:s', strtotime('-' . rand(1, 60) . ' days'));

        // Varied progress
        if ($i < 5) {
            // 5 completed
            $status = 'completed';
            $progress = 100;
        } elseif ($i < 11) {
            // 6 in progress
            $progress = rand(25, 90);
        } else {
            // 9 just started
            $progress = rand(0, 20);
        }

        $enrollmentStmt->execute([
            $learnerIds[$i],
            $cl101Id,
            $status,
            $progress,
            $enrolledDate
        ]);

        $enrollments[] = [
            'id' => $pdo->lastInsertId(),
            'user_id' => $learnerIds[$i],
            'course_id' => $cl101Id,
            'progress' => $progress
        ];
    }

    // Scratch Programming - 15 enrollments
    $scr101Id = $courseMap['DELL-SCR101'];
    for ($i = 0; $i < 15; $i++) {
        $status = 'active';
        $progress = 0;
        $enrolledDate = date('Y-m-d H:i:s', strtotime('-' . rand(1, 45) . ' days'));

        if ($i < 3) {
            $status = 'completed';
            $progress = 100;
        } elseif ($i < 8) {
            $progress = rand(30, 85);
        } else {
            $progress = rand(0, 25);
        }

        $enrollmentStmt->execute([
            $learnerIds[$i + 5], // Offset to get different users
            $scr101Id,
            $status,
            $progress,
            $enrolledDate
        ]);

        $enrollments[] = [
            'id' => $pdo->lastInsertId(),
            'user_id' => $learnerIds[$i + 5],
            'course_id' => $scr101Id,
            'progress' => $progress
        ];
    }

    // Some learners enrolled in both
    for ($i = 0; $i < 5; $i++) {
        $enrollmentStmt->execute([
            $learnerIds[$i + 15],
            $cl101Id,
            'active',
            rand(10, 50),
            date('Y-m-d H:i:s', strtotime('-' . rand(1, 30) . ' days'))
        ]);

        $enrollmentStmt->execute([
            $learnerIds[$i + 15],
            $scr101Id,
            'active',
            rand(5, 40),
            date('Y-m-d H:i:s', strtotime('-' . rand(1, 20) . ' days'))
        ]);
    }

    echo "✓ Created " . count($enrollments) . "+ enrollments\n";

    // Create progress records for active enrollments
    echo "\nCreating progress records...\n";

    $progressStmt = $pdo->prepare("
        INSERT INTO progress (user_id, course_id, lesson_id, completed, time_spent, last_accessed, created_at)
        VALUES (?, ?, ?, ?, ?, ?, NOW())
    ");

    $progressCount = 0;

    foreach ($enrollments as $enrollment) {
        if ($enrollment['progress'] == 0) continue;

        // Get lessons for this course
        $stmt = $pdo->prepare("
            SELECT l.id, l.module_id
            FROM lessons l
            INNER JOIN modules m ON l.module_id = m.id
            WHERE m.course_id = ?
            ORDER BY m.order_index, l.order_index
        ");
        $stmt->execute([$enrollment['course_id']]);
        $lessons = $stmt->fetchAll(PDO::FETCH_ASSOC);

        // Calculate how many lessons should be completed based on progress percentage
        $totalLessons = count($lessons);
        $completedLessons = (int)(($enrollment['progress'] / 100) * $totalLessons);

        for ($i = 0; $i < $completedLessons; $i++) {
            $timeSpent = rand(5, 30); // 5-30 minutes per lesson
            $lastAccessed = date('Y-m-d H:i:s', strtotime('-' . rand(1, 30) . ' days'));

            $progressStmt->execute([
                $enrollment['user_id'],
                $enrollment['course_id'],
                $lessons[$i]['id'],
                1, // completed
                $timeSpent,
                $lastAccessed
            ]);
            $progressCount++;
        }

        // Add 1-2 incomplete lessons (in progress)
        if ($completedLessons < $totalLessons && $enrollment['progress'] > 0 && $enrollment['progress'] < 100) {
            for ($i = $completedLessons; $i < min($completedLessons + 2, $totalLessons); $i++) {
                $timeSpent = rand(2, 10);
                $lastAccessed = date('Y-m-d H:i:s', strtotime('-' . rand(0, 7) . ' days'));

                $progressStmt->execute([
                    $enrollment['user_id'],
                    $enrollment['course_id'],
                    $lessons[$i]['id'],
                    0, // not completed
                    $timeSpent,
                    $lastAccessed
                ]);
                $progressCount++;
            }
        }
    }

    echo "✓ Created {$progressCount} progress records\n";

    // Create sample assessment submissions
    echo "\nCreating assessment submissions...\n";

    $submissionStmt = $pdo->prepare("
        INSERT INTO assessment_submissions (assessment_id, user_id, status, score, max_score, percentage, started_at, submitted_at, graded_at, graded_by)
        VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?)
    ");

    // Get assessment IDs
    $stmt = $pdo->query("SELECT id, course_id FROM assessments WHERE course_id IN (" . $cl101Id . ", " . $scr101Id . ")");
    $assessments = $stmt->fetchAll(PDO::FETCH_ASSOC);

    $submissionCount = 0;
    $trainerId = 2; // Lead trainer

    foreach ($assessments as $assessment) {
        // Create 10 submissions per assessment
        for ($i = 0; $i < 10; $i++) {
            $maxScore = 60; // Sum of all question points
            $score = rand(35, 60); // 35-60 points
            $percentage = round(($score / $maxScore) * 100, 1);
            $status = 'graded';

            $startedAt = date('Y-m-d H:i:s', strtotime('-' . rand(5, 30) . ' days'));
            $submittedAt = date('Y-m-d H:i:s', strtotime($startedAt . ' +' . rand(20, 45) . ' minutes'));
            $gradedAt = date('Y-m-d H:i:s', strtotime($submittedAt . ' +' . rand(1, 5) . ' hours'));

            $submissionStmt->execute([
                $assessment['id'],
                $learnerIds[$i],
                $status,
                $score,
                $maxScore,
                $percentage,
                $startedAt,
                $submittedAt,
                $gradedAt,
                $trainerId
            ]);
            $submissionCount++;
        }

        // Create 3 in-progress submissions
        for ($i = 10; $i < 13; $i++) {
            $startedAt = date('Y-m-d H:i:s', strtotime('-' . rand(0, 3) . ' days'));

            $submissionStmt->execute([
                $assessment['id'],
                $learnerIds[$i],
                'in_progress',
                0,
                60,
                0,
                $startedAt,
                null,
                null,
                null
            ]);
            $submissionCount++;
        }
    }

    echo "✓ Created {$submissionCount} assessment submissions\n";

    $pdo->commit();

    echo "\n✅ Demo Enrollments and Progress seed completed successfully!\n";
    echo "\nSummary:\n";
    echo "- Learner Accounts: 25\n";
    echo "- Enrollments: 45+\n";
    echo "- Progress Records: {$progressCount}\n";
    echo "- Assessment Submissions: {$submissionCount}\n";
    echo "\nDemo Accounts:\n";
    echo "- Learners: thabo.mokoena@dellsolarlab.edu (and 24 others)\n";
    echo "- Password: Learner2024!\n";

} catch (Exception $e) {
    $pdo->rollBack();
    echo "\n❌ Error: " . $e->getMessage() . "\n";
    echo "Transaction rolled back.\n";
    exit(1);
}
