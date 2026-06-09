<?php
require_once __DIR__ . '/../config/db.php';
require_once __DIR__ . '/../includes/auth.php';

// Get a teacher ID
$teacher_res = mysqli_query($conn, "SELECT user_id FROM users WHERE role='teacher' LIMIT 1");
$teacher = mysqli_fetch_assoc($teacher_res);
$tid = $teacher['user_id'] ?? 1;

// 1. Create the Course
$title = 'Computer Science Fundamentals: Conceptual Mastery';
$category = 'Other';
$desc = 'A deep dive into the core concepts that power modern computing, from architecture to algorithms and systems.';
$dept = 'Information Systems';

$check = mysqli_query($conn, "SELECT course_id FROM courses WHERE title='".mysqli_real_escape_string($conn, $title)."'");
if (mysqli_num_rows($check) > 0) {
    $cid = mysqli_fetch_assoc($check)['course_id'];
} else {
    $stmt = mysqli_prepare($conn, "INSERT INTO courses (teacher_id, title, description, department, category, status) VALUES (?,?,?,?,?, 'active')");
    mysqli_stmt_bind_param($stmt, 'issss', $tid, $title, $desc, $dept, $category);
    mysqli_stmt_execute($stmt);
    $cid = mysqli_insert_id($conn);
    mysqli_stmt_close($stmt);
}

// 2. Create the Quiz
$quiz_title = '20 Conceptual Mastery Questions';
mysqli_query($conn, "INSERT INTO quizzes (course_id, title, duration_minutes) VALUES ($cid, '".mysqli_real_escape_string($conn, $quiz_title)."', 40)");
$qid = mysqli_insert_id($conn);

// 3. Add 20 Conceptual Questions
$questions = [
    // Networking
    ['q' => 'Which OSI layer is responsible for end-to-end communication and error recovery?', 'a' => 'Transport', 'b' => 'Network', 'c' => 'Session', 'd' => 'Application', 'ans' => 'a', 'exp' => 'The Transport layer (Layer 4) ensures reliable data transfer through flow control, segmentation, and error correction (TCP).'],
    ['q' => 'What is the primary function of a DNS server?', 'a' => 'Assigning IP addresses', 'b' => 'Translating domain names to IP addresses', 'c' => 'Routing packets', 'd' => 'Filtering web traffic', 'ans' => 'b', 'exp' => 'DNS (Domain Name System) maps human-readable hostnames like google.com to machine-readable IP addresses.'],
    ['q' => 'Which protocol is considered "connectionless"?', 'a' => 'TCP', 'b' => 'HTTP', 'c' => 'UDP', 'd' => 'SSH', 'ans' => 'c', 'exp' => 'UDP (User Datagram Protocol) does not establish a handshake before sending data, making it faster but less reliable than TCP.'],
    
    // Operating Systems
    ['q' => 'What is the "kernel" in an operating system?', 'a' => 'The user interface', 'b' => 'The core part that manages hardware and resources', 'c' => 'A type of file system', 'd' => 'A secondary storage device', 'ans' => 'b', 'exp' => 'The kernel is the essential center of a computer operating system, providing basic services for all other parts of the OS.'],
    ['q' => 'Which scheduling algorithm can lead to "starvation"?', 'a' => 'Round Robin', 'b' => 'First-Come First-Served', 'c' => 'Priority Scheduling', 'd' => 'Shortest Job First', 'ans' => 'c', 'exp' => 'In Priority Scheduling, low-priority processes may never execute if high-priority processes constantly enter the queue.'],
    ['q' => 'What is virtual memory primarily used for?', 'a' => 'Increasing physical RAM speed', 'b' => 'Allowing execution of processes larger than physical memory', 'c' => 'Storing permanent data', 'd' => 'Managing GPU memory', 'ans' => 'b', 'exp' => 'Virtual memory combines active RAM with inactive data on the hard drive to provide a larger address space for processes.'],
    ['q' => 'Which state is a process in if it is waiting for an I/O operation?', 'a' => 'Running', 'b' => 'Ready', 'c' => 'Blocked/Waiting', 'd' => 'Terminated', 'ans' => 'c', 'exp' => 'A process is Blocked when it is waiting for some event (like disk read or user input) to occur before it can resume.'],

    // Databases
    ['q' => 'In a relational database, what does ACID stand for?', 'a' => 'Atomicity, Consistency, Isolation, Durability', 'b' => 'Access, Control, Information, Data', 'c' => 'Active, Core, Integrated, Digital', 'd' => 'Array, Cluster, Index, Dictionary', 'ans' => 'a', 'exp' => 'ACID is a set of properties that guarantee database transactions are processed reliably.'],
    ['q' => 'What is a "foreign key"?', 'a' => 'A key that unlocks the database', 'b' => 'A unique identifier for a row', 'c' => 'A link between two tables', 'd' => 'An encrypted password', 'ans' => 'c', 'exp' => 'A foreign key is a column in one table that points to the primary key in another table, creating a relationship.'],
    ['q' => 'Which normal form deals with removing partial functional dependencies?', 'a' => '1NF', 'b' => '2NF', 'c' => '3NF', 'd' => 'BCNF', 'ans' => 'b', 'exp' => 'Second Normal Form (2NF) requires that the table is in 1NF and all non-key attributes are fully dependent on the primary key.'],

    // Software Engineering
    ['q' => 'What is the main goal of "Agile" development?', 'a' => 'Completing all documentation first', 'b' => 'Iterative delivery and customer collaboration', 'c' => 'Minimizing the number of developers', 'd' => 'Reducing hardware costs', 'ans' => 'b', 'exp' => 'Agile focuses on continuous improvement, flexibility, and delivering value to the customer through iterative cycles.'],
    ['q' => 'In Object-Oriented Programming, what is "encapsulation"?', 'a' => 'Creating multiple instances of a class', 'b' => 'Hiding internal state and requiring all interaction through methods', 'c' => 'Inheriting properties from a parent class', 'd' => 'Converting code to machine language', 'ans' => 'b', 'exp' => 'Encapsulation restricts direct access to some of an object\'s components, which prevents accidental modification of data.'],
    ['q' => 'What does a "UML Use Case" diagram primarily show?', 'a' => 'System internal logic', 'b' => 'Interactions between actors and the system', 'c' => 'Database schema design', 'd' => 'Network infrastructure', 'ans' => 'b', 'exp' => 'Use cases describe the high-level goals that a system allows its users (actors) to achieve.'],
    ['q' => 'What is "unit testing"?', 'a' => 'Testing the entire system at once', 'b' => 'Testing individual components or functions in isolation', 'c' => 'Testing the user interface only', 'd' => 'Testing the database connection', 'ans' => 'b', 'exp' => 'Unit tests are small, fast tests that verify the correctness of a specific piece of logic, usually a single function or class.'],

    // Web & General
    ['q' => 'What is the "DOM" in web development?', 'a' => 'A type of database', 'b' => 'Document Object Model - a programming interface for HTML documents', 'c' => 'A domain management tool', 'd' => 'A secure server protocol', 'ans' => 'b', 'exp' => 'The DOM represents the page so that programs can change the document structure, style, and content.'],
    ['q' => 'Which HTTP method is generally used to "update" an existing resource?', 'a' => 'GET', 'b' => 'POST', 'c' => 'PUT/PATCH', 'd' => 'DELETE', 'ans' => 'c', 'exp' => 'PUT is used for full updates (replacement), while PATCH is used for partial updates to a resource.'],
    ['q' => 'What is "Big O" notation used for?', 'a' => 'Measuring the size of a binary file', 'b' => 'Describing the time or space complexity of an algorithm', 'c' => 'Defining database relationships', 'd' => 'Naming variables in Java', 'ans' => 'b', 'exp' => 'Big O notation provides a high-level understanding of how an algorithm performs as the input size grows.'],
    ['q' => 'Which data structure follows the LIFO (Last-In-First-Out) principle?', 'a' => 'Queue', 'b' => 'Stack', 'c' => 'Linked List', 'd' => 'Binary Tree', 'ans' => 'b', 'exp' => 'A Stack adds and removes items from the same end, like a stack of plates.'],
    ['q' => 'What is the primary difference between a Compiler and an Interpreter?', 'a' => 'Compiler is for small programs, Interpreter for large', 'b' => 'Compiler translates the whole program at once, Interpreter translates line by line', 'c' => 'Only Compilers are used for web development', 'd' => 'Interpreters are always faster than Compilers', 'ans' => 'b', 'exp' => 'Compilers generate a standalone executable file, while Interpreters execute the code directly on the fly.'],
    ['q' => 'What is "cloud computing"?', 'a' => 'Calculating weather patterns', 'b' => 'On-demand delivery of IT resources over the internet', 'c' => 'Storing data on a local USB drive', 'd' => 'A type of high-speed processor', 'ans' => 'b', 'exp' => 'Cloud computing allows businesses to rent computing power and storage rather than owning physical servers.']
];

foreach ($questions as $qs) {
    $qst = mysqli_prepare($conn, "INSERT INTO questions (quiz_id, question_text, option_a, option_b, option_c, option_d, correct_option, explanation) VALUES (?,?,?,?,?,?,?,?)");
    mysqli_stmt_bind_param($qst, 'isssssss', $qid, $qs['q'], $qs['a'], $qs['b'], $qs['c'], $qs['d'], $qs['ans'], $qs['exp']);
    mysqli_stmt_execute($qst);
    mysqli_stmt_close($qst);
}

echo "Successfully created Conceptual Quiz with 20 questions in the CS Fundamentals course.";
?>
