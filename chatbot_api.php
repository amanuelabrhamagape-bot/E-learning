<?php
/**
 * AI Chatbot API — Keyword-based intelligent chatbot
 */
require_once '../config/db.php';
require_once '../includes/auth.php';
header('Content-Type: application/json');

$data    = json_decode(file_get_contents('php://input'), true);
$message = strtolower(trim($data['message'] ?? ''));
$sid     = (int)($data['student_id'] ?? 0);

if (!$message) { echo json_encode(['reply'=>'Please type a message.']); exit; }

$kb = [
  ['keys'=>['what is sql','sql stand','sql mean'],
   'reply'=>"SQL stands for Structured Query Language. It is used to communicate with and manage relational databases. Common commands:\n• SELECT — retrieve data\n• INSERT — add records\n• UPDATE — modify records\n• DELETE — remove records"],
  ['keys'=>['primary key','what is primary'],
   'reply'=>"A Primary Key is a column that uniquely identifies each row in a database table.\nRules:\n• Must be UNIQUE\n• Cannot be NULL\n• Each table should have exactly one primary key"],
  ['keys'=>['foreign key','what is foreign'],
   'reply'=>"A Foreign Key is a field in a table that references the primary key of another table. It establishes relationships and enforces referential integrity."],
  ['keys'=>['normalization','normal form'],
   'reply'=>"Database Normalization organizes data to reduce redundancy. Main forms:\n• 1NF — Eliminate repeating groups\n• 2NF — Remove partial dependencies\n• 3NF — Remove transitive dependencies"],
  ['keys'=>['database','dbms'],
   'reply'=>"A Database is an organized collection of structured data. A DBMS (like MySQL) manages databases. Key concepts: tables, relationships, queries, and transactions."],
  ['keys'=>['what is html','html stand'],
   'reply'=>"HTML stands for HyperText Markup Language — the standard language for creating web pages using tags like h1, p, a, div to structure content."],
  ['keys'=>['what is css','css stand'],
   'reply'=>"CSS stands for Cascading Style Sheets. It controls the visual presentation of HTML — colors, fonts, layouts, and animations."],
  ['keys'=>['what is javascript','javascript'],
   'reply'=>"JavaScript is a programming language that makes web pages interactive. It runs in the browser, manipulates the DOM, and communicates with servers via Fetch/AJAX."],
  ['keys'=>['what is php','php stand'],
   'reply'=>"PHP is a server-side scripting language for building dynamic web applications. It connects to databases, processes forms, and generates HTML — it powers this e-learning platform!"],
  ['keys'=>['what is sdlc','sdlc stand','software development life'],
   'reply'=>"SDLC stands for Software Development Life Cycle. Phases:\n1. Planning\n2. Requirements Analysis\n3. System Design\n4. Implementation\n5. Testing\n6. Deployment\n7. Maintenance"],
  ['keys'=>['what is agile','agile method'],
   'reply'=>"Agile is an iterative software development methodology. Work is split into sprints (1-4 weeks). Key frameworks: Scrum and Kanban.\nAgile values: individuals, working software, and customer collaboration."],
  ['keys'=>['what is uml','uml stand','uml diagram'],
   'reply'=>"UML (Unified Modeling Language) visualizes software design. Common diagrams:\n• Use Case — actors and interactions\n• Class — object structure\n• Sequence — time-based interactions\n• Activity — workflow"],
  ['keys'=>['study tip','how to study','improve score','better score','how to pass'],
   'reply'=>"Proven study strategies:\n• Active Recall — test yourself, don't just re-read\n• Pomodoro — 25min study + 5min break\n• Spaced Repetition — review at increasing intervals\n• Summarize — write key points in your own words\n• Practice Quizzes — take every quiz on EduAI!"],
  ['keys'=>['exam tip','prepare exam','exam preparation'],
   'reply'=>"Exam Preparation Tips:\n1. Start reviewing 1-2 weeks early\n2. Download and practice past exams\n3. Create a summary of key terms\n4. Teach the material to someone else\n5. Take EduAI practice quizzes\n6. Get enough sleep before the exam!"],
  ['keys'=>['how to enroll','enroll course','join course'],
   'reply'=>"To enroll in a course:\n1. Click Browse Courses in the sidebar\n2. Find a course you like\n3. Click the Enroll button\nYou'll instantly access all materials and quizzes!"],
  ['keys'=>['how to take quiz','start quiz','take quiz'],
   'reply'=>"To take a quiz:\n1. Open an enrolled course\n2. Find a quiz in the sidebar\n3. Click Start Quiz\n4. Answer all questions before the timer ends\nYour score is saved automatically!"],
  ['keys'=>['download','how to download'],
   'reply'=>"To download materials:\n1. Open a course you're enrolled in\n2. Find the Study Materials section\n3. Click the Download button next to any PDF"],
  ['keys'=>['live class','zoom','meeting','join meeting'],
   'reply'=>"For live classes:\n1. Open your course page\n2. Click the Join Live Class button\n3. You'll be taken to Zoom/Meet\nMake sure Zoom is installed on your device!"],
  ['keys'=>['chatbot','ai assistant','what can you do','help me'],
   'reply'=>"I'm EduAI, your learning assistant! I can help with:\n• Course concepts (SQL, HTML, SDLC, etc.)\n• Study tips and exam preparation\n• Platform navigation\n• Understanding your progress\n\nJust ask me anything!"],
  ['keys'=>['what is ai','artificial intelligence'],
   'reply'=>"Artificial Intelligence (AI) simulates human intelligence. It includes:\n• Machine Learning — learning from data\n• NLP — understanding text\n• Computer Vision — interpreting images\n• Expert Systems — rule-based reasoning"],
  ['keys'=>['what is information system','information systems'],
   'reply'=>"An Information System (IS) combines people, processes, data, and technology to collect, process, store, and distribute information. IS bridges business and technology."],
  ['keys'=>['network','networking','what is network'],
   'reply'=>"A Computer Network connects devices to share resources and data.\nKey concepts:\n• LAN — Local Area Network\n• WAN — Wide Area Network\n• TCP/IP — Internet protocol suite\n• IP Address — unique device identifier"],
];

$reply = null;
foreach ($kb as $entry) {
    foreach ($entry['keys'] as $keyword) {
        if (strpos($message, $keyword) !== false) {
            $reply = $entry['reply'];
            break 2;
        }
    }
}

if (!$reply && $sid) {
    $er = mysqli_query($conn,"SELECT c.title FROM courses c JOIN enrollments e ON c.course_id=e.course_id WHERE e.student_id=$sid LIMIT 3");
    $names=[];
    while($ec=mysqli_fetch_assoc($er)) $names[]=$ec['title'];
    if(!empty($names)){
        $str=implode(', ',$names);
        $reply="Based on your enrolled courses ($str), I suggest:\n• Check the study materials in your course\n• Take the practice quizzes\n• Ask your teacher during a live class\n\nTry asking about: SQL, HTML, SDLC, Agile, study tips, or how to use the platform!";
    }
}

if (!$reply) {
    $reply="I don't have a specific answer for that. Try asking about:\n• SQL, HTML, CSS, JavaScript, PHP\n• SDLC, Agile, UML\n• Study tips and exam preparation\n• How to enroll, take quizzes, or download materials";
}

echo json_encode(['reply'=>$reply,'status'=>'ok']);
