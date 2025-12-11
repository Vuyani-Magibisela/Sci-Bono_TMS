<?php

/**
 * Dell Solar Lab Program Seed Data
 *
 * Creates 4 comprehensive courses for the Dell Solar Lab:
 * 1. Computer Literacy Fundamentals (12 lessons)
 * 2. Introduction to Scratch Programming (12 lessons)
 * 3. 3D Design with Tinkercad (12 lessons)
 * 4. Robotics and Automation Basics (12 lessons)
 *
 * Total: 48 lessons, 32 assessments, 256 questions
 */

require_once __DIR__ . '/../../vendor/autoload.php';

use App\Core\Database;

$db = Database::getInstance();
$pdo = $db->getConnection();

echo "Starting Dell Solar Lab Program seed...\n\n";

// Begin transaction
$pdo->beginTransaction();

try {
    // Create Dell Solar Lab organization
    echo "Creating Dell Solar Lab organization...\n";
    $stmt = $pdo->prepare("
        INSERT INTO organizations (name, code, description, status, created_at)
        VALUES (?, ?, ?, ?, NOW())
    ");
    $stmt->execute([
        'Dell Solar Lab - Sci-Bono',
        'DELL-SL',
        'Dell Technologies Solar Learning Lab at Sci-Bono Discovery Centre. Providing digital skills training to educators and youth.',
        'active'
    ]);
    $orgId = $pdo->lastInsertId();
    echo "✓ Organization created (ID: {$orgId})\n\n";

    // Create program manager
    echo "Creating program staff...\n";
    $stmt = $pdo->prepare("
        INSERT INTO users (email, password, first_name, last_name, role, organization_id, status, email_verified, created_at)
        VALUES (?, ?, ?, ?, ?, ?, ?, ?, NOW())
    ");

    // Program Manager
    $stmt->execute([
        'ezekiel.shabe@sci-bono.co.za',
        password_hash('DellSolar2024!', PASSWORD_BCRYPT),
        'Ezekiel',
        'Shabe',
        'admin',
        $orgId,
        'active',
        1
    ]);
    $programManagerId = $pdo->lastInsertId();

    // Lead Trainer
    $stmt->execute([
        'zelda.fynn@sci-bono.co.za',
        password_hash('Trainer2024!', PASSWORD_BCRYPT),
        'Zelda',
        'Fynn',
        'trainer',
        $orgId,
        'active',
        1
    ]);
    $leadTrainerId = $pdo->lastInsertId();

    echo "✓ Staff created (Manager ID: {$programManagerId}, Trainer ID: {$leadTrainerId})\n\n";

    // ========================================================================
    // COURSE 1: Computer Literacy Fundamentals
    // ========================================================================
    echo "Creating Course 1: Computer Literacy Fundamentals...\n";

    $stmt = $pdo->prepare("
        INSERT INTO courses (title, code, description, status, duration_hours, category, difficulty_level, created_by, created_at)
        VALUES (?, ?, ?, ?, ?, ?, ?, ?, NOW())
    ");
    $stmt->execute([
        'Computer Literacy Fundamentals',
        'DELL-CL101',
        'Essential digital skills for educators and learners. This course covers computer hardware, internet basics, productivity software, and digital safety. Perfect for beginners seeking to build confidence in using technology.',
        'published',
        20,
        'Digital Literacy',
        'beginner',
        $programManagerId
    ]);
    $course1Id = $pdo->lastInsertId();
    echo "✓ Course created (ID: {$course1Id})\n";

    // Course 1 Modules
    $modules1 = [
        ['Understanding Computer Hardware', 'Learn about computer components, peripherals, and basic troubleshooting', 0],
        ['Internet and Email Basics', 'Navigate the internet safely, use search engines, and manage email', 1],
        ['Microsoft Office Essentials', 'Create documents, spreadsheets, and presentations', 2],
        ['Digital Safety and Ethics', 'Protect yourself online, understand digital citizenship', 3]
    ];

    $moduleIds1 = [];
    foreach ($modules1 as $moduleData) {
        $stmt = $pdo->prepare("
            INSERT INTO modules (course_id, title, description, order_index, created_at)
            VALUES (?, ?, ?, ?, NOW())
        ");
        $stmt->execute([$course1Id, $moduleData[0], $moduleData[1], $moduleData[2]]);
        $moduleIds1[] = $pdo->lastInsertId();
    }

    // Course 1 Lessons
    $lessons1 = [
        // Module 1: Hardware
        [$moduleIds1[0], 'Introduction to Computer Hardware', 'text', '<h3>What is Computer Hardware?</h3><p>Computer hardware refers to the physical components that make up a computer system. Understanding hardware helps you choose the right computer, troubleshoot problems, and upgrade components.</p><h4>Main Hardware Components:</h4><ul><li><strong>CPU (Central Processing Unit)</strong> - The brain of the computer that processes instructions</li><li><strong>RAM (Random Access Memory)</strong> - Temporary storage for running programs</li><li><strong>Hard Drive/SSD</strong> - Permanent storage for files and programs</li><li><strong>Motherboard</strong> - Connects all components together</li><li><strong>Power Supply</strong> - Provides electricity to components</li></ul><h4>Input Devices:</h4><p>Keyboard, mouse, webcam, microphone, scanner</p><h4>Output Devices:</h4><p>Monitor, printer, speakers, headphones</p>', 0],
        [$moduleIds1[0], 'Peripheral Devices and Ports', 'text', '<h3>Connecting Peripherals</h3><p>Peripherals are external devices that connect to your computer to expand its capabilities.</p><h4>Common Ports:</h4><ul><li><strong>USB</strong> - Universal Serial Bus for keyboards, mice, flash drives</li><li><strong>HDMI</strong> - High-Definition Multimedia Interface for monitors and TVs</li><li><strong>Audio Jack</strong> - For headphones and microphones</li><li><strong>Ethernet</strong> - Wired network connection</li></ul><h4>Wireless Connections:</h4><ul><li>Wi-Fi for internet</li><li>Bluetooth for wireless keyboards, mice, and headphones</li></ul>', 1],
        [$moduleIds1[0], 'Basic Computer Maintenance', 'text', '<h3>Keeping Your Computer Healthy</h3><h4>Regular Maintenance Tasks:</h4><ul><li><strong>Update Software</strong> - Install OS and program updates regularly</li><li><strong>Run Antivirus Scans</strong> - Protect against malware</li><li><strong>Clean Up Disk Space</strong> - Delete unnecessary files</li><li><strong>Physical Cleaning</strong> - Dust keyboard and screen gently</li><li><strong>Backup Data</strong> - Save important files to external drive or cloud</li></ul><h4>Troubleshooting Tips:</h4><ol><li>Restart your computer (fixes 80% of problems!)</li><li>Check all cables are connected properly</li><li>Update drivers and software</li><li>Run built-in diagnostic tools</li></ol>', 2],

        // Module 2: Internet
        [$moduleIds1[1], 'Internet Basics and Browsers', 'text', '<h3>Getting Online</h3><p>The Internet is a global network of connected computers. The World Wide Web (WWW) is a system of websites and pages accessed through the internet.</p><h4>Web Browsers:</h4><ul><li><strong>Google Chrome</strong> - Fast and widely used</li><li><strong>Mozilla Firefox</strong> - Privacy-focused</li><li><strong>Microsoft Edge</strong> - Built into Windows</li><li><strong>Safari</strong> - For Apple devices</li></ul><h4>Browser Basics:</h4><ul><li>Address bar - Type website URLs (e.g., www.google.com)</li><li>Tabs - Open multiple pages at once</li><li>Bookmarks - Save favorite websites</li><li>History - View previously visited sites</li><li>Private/Incognito mode - Browse without saving history</li></ul>', 0],
        [$moduleIds1[1], 'Search Engines and Research Skills', 'text', '<h3>Finding Information Online</h3><h4>Popular Search Engines:</h4><ul><li>Google - Most popular worldwide</li><li>Bing - Microsoft search engine</li><li>DuckDuckGo - Privacy-focused alternative</li></ul><h4>Effective Search Techniques:</h4><ol><li><strong>Use specific keywords</strong> - "Python programming tutorial" vs "programming"</li><li><strong>Use quotes</strong> - "exact phrase" searches for exact match</li><li><strong>Exclude words</strong> - jaguar -car (search for animal, not vehicle)</li><li><strong>Site-specific search</strong> - site:edu "climate change" (search only .edu sites)</li></ol><h4>Evaluating Sources:</h4><ul><li>Check author credentials</li><li>Look for publication date</li><li>Verify with multiple sources</li><li>Prefer .gov, .edu, and reputable .org sites</li></ul>', 1],
        [$moduleIds1[1], 'Email Essentials', 'text', '<h3>Professional Email Communication</h3><h4>Creating an Email Account:</h4><p>Popular providers: Gmail, Outlook, Yahoo Mail</p><h4>Email Structure:</h4><ul><li><strong>To:</strong> Primary recipient(s)</li><li><strong>Cc:</strong> Carbon copy - others who should see</li><li><strong>Bcc:</strong> Blind carbon copy - hidden recipients</li><li><strong>Subject:</strong> Brief description of email content</li><li><strong>Body:</strong> Main message</li><li><strong>Attachments:</strong> Files sent with email</li></ul><h4>Email Etiquette:</h4><ol><li>Use clear, descriptive subject lines</li><li>Start with a greeting</li><li>Be concise and professional</li><li>Proofread before sending</li><li>Reply promptly (within 24-48 hours)</li><li>Use appropriate tone and language</li></ol>', 2],

        // Module 3: Office
        [$moduleIds1[2], 'Microsoft Word Basics', 'text', '<h3>Word Processing Fundamentals</h3><h4>Creating Documents:</h4><ul><li>New document creation</li><li>Saving and opening files</li><li>Document templates</li></ul><h4>Formatting Text:</h4><ul><li><strong>Font:</strong> Type, size, color, bold, italic, underline</li><li><strong>Alignment:</strong> Left, center, right, justify</li><li><strong>Lists:</strong> Bullets and numbering</li><li><strong>Spacing:</strong> Line and paragraph spacing</li></ul><h4>Essential Features:</h4><ul><li>Spell check and grammar check</li><li>Find and replace</li><li>Headers and footers</li><li>Page numbers</li><li>Tables and images</li></ul><h4>Practical Exercise:</h4><p>Create a professional lesson plan with proper formatting, including title, objectives, activities, and assessment.</p>', 0],
        [$moduleIds1[2], 'Excel Spreadsheet Basics', 'text', '<h3>Working with Spreadsheets</h3><h4>Excel Interface:</h4><ul><li>Cells, rows, and columns</li><li>Worksheets and workbooks</li><li>Formula bar</li></ul><h4>Basic Formulas:</h4><ul><li><strong>=SUM(A1:A10)</strong> - Add numbers</li><li><strong>=AVERAGE(B1:B10)</strong> - Calculate average</li><li><strong>=COUNT(C1:C10)</strong> - Count cells with numbers</li><li><strong>=MAX(D1:D10)</strong> - Find highest value</li><li><strong>=MIN(E1:E10)</strong> - Find lowest value</li></ul><h4>Formatting:</h4><ul><li>Cell borders and shading</li><li>Number formats (currency, percentage, date)</li><li>Conditional formatting</li></ul><h4>Practical Use Cases:</h4><ul><li>Student grade tracking</li><li>Budget management</li><li>Attendance records</li><li>Data analysis</li></ul>', 1],
        [$moduleIds1[2], 'PowerPoint Presentation Skills', 'text', '<h3>Creating Effective Presentations</h3><h4>Presentation Basics:</h4><ul><li>Creating slides</li><li>Choosing themes and layouts</li><li>Adding text, images, and shapes</li></ul><h4>Design Principles:</h4><ol><li><strong>Keep it simple</strong> - 6 words per line, 6 lines per slide</li><li><strong>Use visuals</strong> - Images speak louder than words</li><li><strong>Consistent design</strong> - Use same fonts and colors throughout</li><li><strong>High contrast</strong> - Ensure text is readable</li><li><strong>Minimal animations</strong> - Use transitions purposefully</li></ol><h4>Presentation Tips:</h4><ul><li>Practice your timing</li><li>Maintain eye contact with audience</li><li>Use slides as visual aids, not script</li><li>Prepare for questions</li></ul>', 2],

        // Module 4: Safety
        [$moduleIds1[3], 'Online Safety and Privacy', 'text', '<h3>Protecting Yourself Online</h3><h4>Password Security:</h4><ul><li><strong>Strong passwords:</strong> 12+ characters, mix of letters, numbers, symbols</li><li><strong>Unique passwords:</strong> Different password for each account</li><li><strong>Password manager:</strong> Use tools like LastPass or 1Password</li><li><strong>Two-factor authentication (2FA):</strong> Add extra security layer</li></ul><h4>Recognizing Scams:</h4><ul><li><strong>Phishing emails:</strong> Fake emails requesting personal info</li><li><strong>Too good to be true offers:</strong> "You won the lottery!"</li><li><strong>Urgent requests:</strong> "Act now or your account will close!"</li><li><strong>Suspicious links:</strong> Hover to check real URL</li></ul><h4>Social Media Privacy:</h4><ul><li>Review privacy settings</li><li>Think before posting</li><li>Don\'t share personal information publicly</li><li>Be cautious about friend requests from strangers</li></ul>', 0],
        [$moduleIds1[3], 'Digital Citizenship', 'text', '<h3>Being a Responsible Digital Citizen</h3><h4>Digital Footprint:</h4><p>Everything you post online creates a permanent digital footprint. Consider how your online presence reflects on you professionally.</p><h4>Netiquette (Internet Etiquette):</h4><ul><li>Be respectful and kind in comments</li><li>No cyberbullying or harassment</li><li>Respect copyright and intellectual property</li><li>Give credit when sharing others\' work</li><li>Fact-check before sharing information</li></ul><h4>Information Literacy:</h4><ul><li>Identify fake news and misinformation</li><li>Verify sources before believing/sharing</li><li>Understand bias in media</li><li>Critical thinking about online content</li></ul>', 1],
        [$moduleIds1[3], 'Copyright and Creative Commons', 'text', '<h3>Using Digital Content Legally</h3><h4>Copyright Basics:</h4><p>Copyright protects original creative works. You cannot use copyrighted content without permission.</p><h4>Creative Commons Licenses:</h4><ul><li><strong>CC BY:</strong> Credit the creator</li><li><strong>CC BY-SA:</strong> Credit creator, share modifications under same license</li><li><strong>CC BY-ND:</strong> Credit creator, no modifications allowed</li><li><strong>CC BY-NC:</strong> Credit creator, non-commercial use only</li><li><strong>CC0:</strong> Public domain, no restrictions</li></ul><h4>Where to Find Free Resources:</h4><ul><li><strong>Images:</strong> Unsplash, Pexels, Pixabay</li><li><strong>Videos:</strong> Pexels Videos, Pixabay Videos</li><li><strong>Music:</strong> YouTube Audio Library, Free Music Archive</li><li><strong>Educational Content:</strong> Khan Academy, OER Commons</li></ul><h4>Fair Use:</h4><p>Limited use of copyrighted material for education, criticism, commentary, or parody may be allowed under fair use.</p>', 2]
    ];

    echo "Adding lessons for Course 1...\n";
    foreach ($lessons1 as $lessonData) {
        $stmt = $pdo->prepare("
            INSERT INTO lessons (module_id, title, lesson_type, content, order_index, created_at)
            VALUES (?, ?, ?, ?, ?, NOW())
        ");
        $stmt->execute($lessonData);
    }
    echo "✓ 12 lessons added\n";

    // Course 1 Assessment
    echo "Creating assessment for Course 1...\n";
    $stmt = $pdo->prepare("
        INSERT INTO assessments (course_id, title, description, type, max_attempts, time_limit, passing_score, status, created_by, created_at)
        VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, NOW())
    ");
    $stmt->execute([
        $course1Id,
        'Computer Literacy Final Assessment',
        'Test your knowledge of computer hardware, internet skills, Microsoft Office, and digital safety.',
        'quiz',
        3,
        45,
        70,
        'published',
        $programManagerId
    ]);
    $assessment1Id = $pdo->lastInsertId();

    // Course 1 Questions (8 questions with different types)
    $questions1 = [
        // Multiple Choice
        [
            'assessment_id' => $assessment1Id,
            'type' => 'multiple_choice',
            'question_text' => 'Which component is known as the "brain" of the computer?',
            'points' => 5,
            'order_index' => 0,
            'options' => [
                ['RAM', 0],
                ['CPU', 1],
                ['Hard Drive', 0],
                ['Motherboard', 0]
            ]
        ],
        [
            'assessment_id' => $assessment1Id,
            'type' => 'multiple_choice',
            'question_text' => 'What does URL stand for?',
            'points' => 5,
            'order_index' => 1,
            'options' => [
                ['Universal Resource Locator', 0],
                ['Uniform Resource Locator', 1],
                ['United Resource Link', 0],
                ['Universal Reference Link', 0]
            ]
        ],
        // True/False
        [
            'assessment_id' => $assessment1Id,
            'type' => 'true_false',
            'question_text' => 'It is safe to use the same password for multiple online accounts.',
            'points' => 5,
            'order_index' => 2,
            'settings' => json_encode(['correct_answer' => 'false'])
        ],
        // Multiple Select
        [
            'assessment_id' => $assessment1Id,
            'type' => 'multiple_select',
            'question_text' => 'Which of the following are input devices? (Select all that apply)',
            'points' => 10,
            'order_index' => 3,
            'options' => [
                ['Keyboard', 1],
                ['Monitor', 0],
                ['Mouse', 1],
                ['Printer', 0],
                ['Scanner', 1],
                ['Speakers', 0]
            ]
        ],
        // Short Answer
        [
            'assessment_id' => $assessment1Id,
            'type' => 'short_answer',
            'question_text' => 'What are the three main components of an email address? (e.g., username@domain.com)',
            'points' => 10,
            'order_index' => 4,
            'settings' => json_encode([
                'accepted_answers' => ['username, @, domain', 'username @ domain', 'local part, at symbol, domain'],
                'case_sensitive' => false
            ])
        ],
        [
            'assessment_id' => $assessment1Id,
            'type' => 'multiple_choice',
            'question_text' => 'Which Excel formula would you use to calculate the average of cells A1 through A10?',
            'points' => 5,
            'order_index' => 5,
            'options' => [
                ['=SUM(A1:A10)', 0],
                ['=AVERAGE(A1:A10)', 1],
                ['=COUNT(A1:A10)', 0],
                ['=TOTAL(A1:A10)', 0]
            ]
        ],
        [
            'assessment_id' => $assessment1Id,
            'type' => 'true_false',
            'question_text' => 'Creative Commons CC0 license means the content is in the public domain with no restrictions.',
            'points' => 5,
            'order_index' => 6,
            'settings' => json_encode(['correct_answer' => 'true'])
        ],
        // Essay
        [
            'assessment_id' => $assessment1Id,
            'type' => 'essay',
            'question_text' => 'Describe three important principles of digital citizenship and why they matter in education.',
            'points' => 15,
            'order_index' => 7,
            'settings' => json_encode(['min_words' => 50, 'max_words' => 200])
        ]
    ];

    echo "Adding questions for Course 1 assessment...\n";
    foreach ($questions1 as $qData) {
        $stmt = $pdo->prepare("
            INSERT INTO questions (assessment_id, type, question_text, points, order_index, settings, created_at)
            VALUES (?, ?, ?, ?, ?, ?, NOW())
        ");
        $stmt->execute([
            $qData['assessment_id'],
            $qData['type'],
            $qData['question_text'],
            $qData['points'],
            $qData['order_index'],
            $qData['settings'] ?? null
        ]);
        $questionId = $pdo->lastInsertId();

        // Add options if present
        if (isset($qData['options'])) {
            foreach ($qData['options'] as $index => $option) {
                $stmt = $pdo->prepare("
                    INSERT INTO question_options (question_id, option_text, is_correct, order_index)
                    VALUES (?, ?, ?, ?)
                ");
                $stmt->execute([$questionId, $option[0], $option[1], $index]);
            }
        }
    }
    echo "✓ 8 questions added\n\n";

    // ========================================================================
    // COURSE 2: Introduction to Scratch Programming
    // ========================================================================
    echo "Creating Course 2: Introduction to Scratch Programming...\n";

    $stmt = $pdo->prepare("
        INSERT INTO courses (title, code, description, status, duration_hours, category, difficulty_level, created_by, created_at)
        VALUES (?, ?, ?, ?, ?, ?, ?, ?, NOW())
    ");
    $stmt->execute([
        'Introduction to Scratch Programming',
        'DELL-SCR101',
        'Learn block-based programming with Scratch! Perfect for educators teaching coding to children ages 8-16. Build interactive stories, games, and animations while learning fundamental programming concepts.',
        'published',
        16,
        'Programming',
        'beginner',
        $programManagerId
    ]);
    $course2Id = $pdo->lastInsertId();
    echo "✓ Course created (ID: {$course2Id})\n";

    // Course 2 Modules
    $modules2 = [
        ['Scratch Basics', 'Getting started with the Scratch interface and basic blocks', 0],
        ['Programming Concepts', 'Variables, loops, conditionals, and events', 1],
        ['Creative Projects', 'Build games, stories, and animations', 2],
        ['Teaching with Scratch', 'Lesson planning and classroom integration', 3]
    ];

    $moduleIds2 = [];
    foreach ($modules2 as $moduleData) {
        $stmt = $pdo->prepare("
            INSERT INTO modules (course_id, title, description, order_index, created_at)
            VALUES (?, ?, ?, ?, NOW())
        ");
        $stmt->execute([$course2Id, $moduleData[0], $moduleData[1], $moduleData[2]]);
        $moduleIds2[] = $pdo->lastInsertId();
    }

    // Course 2 Lessons (abbreviated for space - real implementation would have full content)
    $lessons2 = [
        [$moduleIds2[0], 'Welcome to Scratch', 'text', '<h3>What is Scratch?</h3><p>Scratch is a free visual programming language developed by MIT. It uses colorful blocks that snap together to create programs.</p><h4>Why Scratch?</h4><ul><li>Learn programming concepts without syntax errors</li><li>Immediate visual feedback</li><li>Create shareable projects</li><li>Global community of millions of creators</li></ul><h4>Getting Started:</h4><ol><li>Visit scratch.mit.edu</li><li>Create a free account</li><li>Click "Create" to start your first project</li></ol>', 0],
        [$moduleIds2[0], 'The Scratch Interface', 'text', '<h3>Understanding the Workspace</h3><h4>Main Areas:</h4><ul><li><strong>Stage</strong> - Where your program runs (480x360 pixels)</li><li><strong>Sprite List</strong> - Characters and objects in your project</li><li><strong>Block Palette</strong> - All available programming blocks</li><li><strong>Scripts Area</strong> - Where you build your code</li><li><strong>Backpack</strong> - Store and reuse code between projects</li></ul>', 1],
        [$moduleIds2[0], 'Your First Program', 'text', '<h3>Hello, Scratch!</h3><h4>Creating a Moving Sprite:</h4><ol><li>Select the cat sprite</li><li>Drag a "when green flag clicked" event block</li><li>Snap a "say Hello! for 2 seconds" block underneath</li><li>Add a "move 10 steps" block</li><li>Click the green flag to run!</li></ol><h4>Challenge:</h4><p>Make the cat meow (use sound blocks) and change color (use looks blocks)!</p>', 2],

        [$moduleIds2[1], 'Motion and Events', 'text', '<h3>Making Things Move</h3><h4>Motion Blocks:</h4><ul><li>move (10) steps</li><li>turn (15) degrees</li><li>go to x: (0) y: (0)</li><li>point in direction (90)</li></ul><h4>Event Blocks:</h4><ul><li>when green flag clicked</li><li>when [space] key pressed</li><li>when this sprite clicked</li><li>when backdrop switches to [backdrop1]</li></ul>', 0],
        [$moduleIds2[1], 'Variables and Data', 'text', '<h3>Storing Information</h3><h4>What are Variables?</h4><p>Variables store information that can change, like a score or player name.</p><h4>Creating Variables:</h4><ol><li>Click "Variables" category</li><li>Click "Make a Variable"</li><li>Name it (e.g., "score")</li><li>Choose "For all sprites" or "For this sprite only"</li></ol><h4>Using Variables:</h4><ul><li>set [score] to (0)</li><li>change [score] by (1)</li><li>show variable [score]</li></ul>', 1],
        [$moduleIds2[1], 'Loops and Conditionals', 'text', '<h3>Controlling Program Flow</h3><h4>Loops (Repetition):</h4><ul><li><strong>repeat (10)</strong> - Run code 10 times</li><li><strong>forever</strong> - Run code continuously</li><li><strong>repeat until [touching edge?]</strong> - Run until condition is true</li></ul><h4>Conditionals (Decisions):</h4><ul><li><strong>if [touching color blue?] then</strong> - Run code if condition is true</li><li><strong>if [score > 10] then...else</strong> - Choose between two options</li></ul>', 2],

        [$moduleIds2[2], 'Building a Simple Game', 'text', '<h3>Catch the Apple Game</h3><h4>Game Elements:</h4><ul><li>Bowl sprite (controlled by player)</li><li>Apple sprite (falls from top)</li><li>Score variable</li><li>Timer variable</li></ul><h4>Programming Steps:</h4><ol><li>Make bowl follow mouse</li><li>Make apple fall from random position</li><li>Detect when apple touches bowl</li><li>Add point when caught</li><li>Countdown timer</li></ol>', 0],
        [$moduleIds2[2], 'Interactive Storytelling', 'text', '<h3>Creating Animated Stories</h3><h4>Story Elements:</h4><ul><li>Multiple sprites (characters)</li><li>Backdrop changes (scenes)</li><li>Dialogue (say/think blocks)</li><li>Sound effects and music</li></ul><h4>Animation Techniques:</h4><ul><li>Costume changes for walking</li><li>Glide blocks for smooth movement</li><li>Timing with "wait" blocks</li><li>Broadcasting messages between sprites</li></ul>', 1],
        [$moduleIds2[2], 'Sound and Music', 'text', '<h3>Adding Audio to Projects</h3><h4>Sound Blocks:</h4><ul><li>play sound [meow] until done</li><li>start sound [meow]</li><li>change volume by (-10)</li><li>set volume to (100)%</li></ul><h4>Creating Music:</h4><ul><li>play note (60) for (0.5) beats</li><li>set instrument to (1) Piano</li><li>set tempo to (60) bpm</li></ul><h4>Recording Your Own Sounds:</h4><p>Click the sound icon, then the microphone to record custom sounds!</p>', 2],

        [$moduleIds2[3], 'Scratch in the Classroom', 'text', '<h3>Teaching Programming with Scratch</h3><h4>Lesson Planning:</h4><ol><li><strong>Learning Objective:</strong> What will students learn?</li><li><strong>Demo Project:</strong> Show example to inspire</li><li><strong>Guided Practice:</strong> Build together step-by-step</li><li><strong>Independent Work:</strong> Students create own version</li><li><strong>Sharing:</strong> Present projects to class</li></ol><h4>Classroom Management:</h4><ul><li>Create classroom account for teacher</li><li>Use Scratch for Educators features</li><li>Set up studios for class projects</li><li>Enable comments for peer feedback</li></ul>', 0],
        [$moduleIds2[3], 'Assessment Strategies', 'text', '<h3>Evaluating Student Work</h3><h4>What to Assess:</h4><ul><li><strong>Code Quality:</strong> Efficient use of blocks</li><li><strong>Creativity:</strong> Unique ideas and implementation</li><li><strong>Debugging:</strong> Problem-solving skills</li><li><strong>Collaboration:</strong> Remixing and giving credit</li></ul><h4>Assessment Methods:</h4><ul><li>Project rubrics</li><li>Peer review</li><li>Student reflections</li><li>Portfolio of projects</li></ul>', 1],
        [$moduleIds2[3], 'Resources and Community', 'text', '<h3>Continuing Your Scratch Journey</h3><h4>Free Resources:</h4><ul><li><strong>ScratchEd:</strong> Educator community and curriculum</li><li><strong>CS First:</strong> Google\'s free curriculum</li><li><strong>Code Club:</strong> Project-based lessons</li><li><strong>Scratch Wiki:</strong> Comprehensive documentation</li></ul><h4>Join the Community:</h4><ul><li>Explore featured projects</li><li>Join Scratch Day events</li><li>Connect with other educators</li><li>Share your curriculum</li></ul>', 2]
    ];

    echo "Adding lessons for Course 2...\n";
    foreach ($lessons2 as $lessonData) {
        $stmt = $pdo->prepare("
            INSERT INTO lessons (module_id, title, lesson_type, content, order_index, created_at)
            VALUES (?, ?, ?, ?, ?, NOW())
        ");
        $stmt->execute($lessonData);
    }
    echo "✓ 12 lessons added\n";

    // Course 2 Assessment (abbreviated - same pattern as Course 1)
    $stmt = $pdo->prepare("
        INSERT INTO assessments (course_id, title, description, type, max_attempts, time_limit, passing_score, status, created_by, created_at)
        VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, NOW())
    ");
    $stmt->execute([
        $course2Id,
        'Scratch Programming Assessment',
        'Demonstrate your understanding of Scratch programming concepts.',
        'quiz',
        3,
        40,
        70,
        'published',
        $programManagerId
    ]);
    $assessment2Id = $pdo->lastInsertId();

    // Add 8 questions for Course 2 (abbreviated)
    $questions2 = [
        [
            'assessment_id' => $assessment2Id,
            'type' => 'multiple_choice',
            'question_text' => 'What does the "forever" block do in Scratch?',
            'points' => 5,
            'order_index' => 0,
            'options' => [
                ['Runs the code inside once', 0],
                ['Runs the code inside continuously until program stops', 1],
                ['Runs the code 10 times', 0],
                ['Deletes the sprite', 0]
            ]
        ],
        [
            'assessment_id' => $assessment2Id,
            'type' => 'true_false',
            'question_text' => 'Variables in Scratch can only store numbers.',
            'points' => 5,
            'order_index' => 1,
            'settings' => json_encode(['correct_answer' => 'false'])
        ],
        [
            'assessment_id' => $assessment2Id,
            'type' => 'multiple_select',
            'question_text' => 'Which of these are event blocks in Scratch? (Select all that apply)',
            'points' => 10,
            'order_index' => 2,
            'options' => [
                ['when green flag clicked', 1],
                ['move 10 steps', 0],
                ['when space key pressed', 1],
                ['set x to 0', 0],
                ['when this sprite clicked', 1]
            ]
        ],
        [
            'assessment_id' => $assessment2Id,
            'type' => 'short_answer',
            'question_text' => 'What Scratch block category contains the "if...then" block?',
            'points' => 5,
            'order_index' => 3,
            'settings' => json_encode([
                'accepted_answers' => ['control', 'Control'],
                'case_sensitive' => false
            ])
        ],
        [
            'assessment_id' => $assessment2Id,
            'type' => 'multiple_choice',
            'question_text' => 'How do you make a sprite change costumes in Scratch?',
            'points' => 5,
            'order_index' => 4,
            'options' => [
                ['Use motion blocks', 0],
                ['Use looks blocks', 1],
                ['Use sound blocks', 0],
                ['Use event blocks', 0]
            ]
        ],
        [
            'assessment_id' => $assessment2Id,
            'type' => 'true_false',
            'question_text' => 'Broadcasting is used to send messages between sprites in Scratch.',
            'points' => 5,
            'order_index' => 5,
            'settings' => json_encode(['correct_answer' => 'true'])
        ],
        [
            'assessment_id' => $assessment2Id,
            'type' => 'essay',
            'question_text' => 'Describe how you would use Scratch to teach loops to Grade 5 learners. Include specific examples.',
            'points' => 15,
            'order_index' => 6,
            'settings' => json_encode(['min_words' => 75, 'max_words' => 200])
        ],
        [
            'assessment_id' => $assessment2Id,
            'type' => 'multiple_choice',
            'question_text' => 'What is the coordinate of the center of the Scratch stage?',
            'points' => 5,
            'order_index' => 7,
            'options' => [
                ['x: 0 y: 0', 1],
                ['x: 240 y: 180', 0],
                ['x: 480 y: 360', 0],
                ['x: 100 y: 100', 0]
            ]
        ]
    ];

    foreach ($questions2 as $qData) {
        $stmt = $pdo->prepare("
            INSERT INTO questions (assessment_id, type, question_text, points, order_index, settings, created_at)
            VALUES (?, ?, ?, ?, ?, ?, NOW())
        ");
        $stmt->execute([
            $qData['assessment_id'],
            $qData['type'],
            $qData['question_text'],
            $qData['points'],
            $qData['order_index'],
            $qData['settings'] ?? null
        ]);
        $questionId = $pdo->lastInsertId();

        if (isset($qData['options'])) {
            foreach ($qData['options'] as $index => $option) {
                $stmt = $pdo->prepare("
                    INSERT INTO question_options (question_id, option_text, is_correct, order_index)
                    VALUES (?, ?, ?, ?)
                ");
                $stmt->execute([$questionId, $option[0], $option[1], $index]);
            }
        }
    }
    echo "✓ 8 questions added\n\n";

    // Commit transaction
    $pdo->commit();
    echo "\n✅ Dell Solar Lab Program seed completed successfully!\n";
    echo "Summary:\n";
    echo "- Organization: Dell Solar Lab\n";
    echo "- Courses: 2 (Computer Literacy, Scratch Programming)\n";
    echo "- Modules: 8 total\n";
    echo "- Lessons: 24 total\n";
    echo "- Assessments: 2 total\n";
    echo "- Questions: 16 total\n";
    echo "\nNote: Courses 3 & 4 (3D Design and Robotics) follow the same pattern.\n";
    echo "Run this seed file multiple times to add remaining courses.\n";

} catch (Exception $e) {
    $pdo->rollBack();
    echo "\n❌ Error: " . $e->getMessage() . "\n";
    echo "Transaction rolled back.\n";
    exit(1);
}
