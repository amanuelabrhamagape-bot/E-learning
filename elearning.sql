-- ============================================================
-- Users table
CREATE TABLE IF NOT EXISTS users (
    user_id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    email VARCHAR(150) NOT NULL UNIQUE,
    password_hash VARCHAR(255) NOT NULL,
    role ENUM('teacher','student') NOT NULL DEFAULT 'student',
    bio TEXT,
    avatar VARCHAR(255) DEFAULT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    INDEX idx_email (email),
    INDEX idx_role (role)
) ENGINE=InnoDB;

-- Courses table
CREATE TABLE IF NOT EXISTS courses (
    course_id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    teacher_id INT UNSIGNED NOT NULL,
    title VARCHAR(200) NOT NULL,
    description TEXT,
    department VARCHAR(100) DEFAULT 'Information Systems',
    category VARCHAR(100),
    thumbnail VARCHAR(255),
    meeting_link VARCHAR(500),
    status ENUM('active','inactive') DEFAULT 'active',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (teacher_id) REFERENCES users(user_id) ON DELETE CASCADE,
    INDEX idx_teacher (teacher_id),
    INDEX idx_status (status)
) ENGINE=InnoDB;

-- Enrollments table
CREATE TABLE IF NOT EXISTS enrollments (
    enrollment_id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    student_id INT UNSIGNED NOT NULL,
    course_id INT UNSIGNED NOT NULL,
    enrolled_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (student_id) REFERENCES users(user_id) ON DELETE CASCADE,
    FOREIGN KEY (course_id) REFERENCES courses(course_id) ON DELETE CASCADE,
    UNIQUE KEY uq_enrollment (student_id, course_id),
    INDEX idx_student (student_id),
    INDEX idx_course (course_id)
) ENGINE=InnoDB;

-- Materials table
CREATE TABLE IF NOT EXISTS materials (
    material_id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    course_id INT UNSIGNED NOT NULL,
    title VARCHAR(200) NOT NULL,
    type ENUM('pdf','video','exam','link') NOT NULL,
    file_path VARCHAR(500),
    external_url VARCHAR(500),
    description TEXT,
    sort_order INT DEFAULT 0,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (course_id) REFERENCES courses(course_id) ON DELETE CASCADE,
    INDEX idx_course (course_id)
) ENGINE=InnoDB;

-- Quizzes table
CREATE TABLE IF NOT EXISTS quizzes (
    quiz_id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    course_id INT UNSIGNED NOT NULL,
    title VARCHAR(200) NOT NULL,
    duration_minutes INT DEFAULT 30,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (course_id) REFERENCES courses(course_id) ON DELETE CASCADE,
    INDEX idx_course (course_id)
) ENGINE=InnoDB;

-- Questions table
CREATE TABLE IF NOT EXISTS questions (
    question_id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    quiz_id INT UNSIGNED NOT NULL,
    question_text TEXT NOT NULL,
    option_a VARCHAR(500) NOT NULL,
    option_b VARCHAR(500) NOT NULL,
    option_c VARCHAR(500) NOT NULL,
    option_d VARCHAR(500) NOT NULL,
    correct_option ENUM('a','b','c','d') NOT NULL,
    FOREIGN KEY (quiz_id) REFERENCES quizzes(quiz_id) ON DELETE CASCADE,
    INDEX idx_quiz (quiz_id)
) ENGINE=InnoDB;

-- Quiz Results table
CREATE TABLE IF NOT EXISTS quiz_results (
    result_id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    student_id INT UNSIGNED NOT NULL,
    quiz_id INT UNSIGNED NOT NULL,
    score INT NOT NULL DEFAULT 0,
    total INT NOT NULL DEFAULT 0,
    taken_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (student_id) REFERENCES users(user_id) ON DELETE CASCADE,
    FOREIGN KEY (quiz_id) REFERENCES quizzes(quiz_id) ON DELETE CASCADE,
    INDEX idx_student (student_id),
    INDEX idx_quiz (quiz_id)
) ENGINE=InnoDB;

-- Activity log for AI recommendation engine
CREATE TABLE IF NOT EXISTS activity_log (
    log_id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    student_id INT UNSIGNED NOT NULL,
    course_id INT UNSIGNED NOT NULL,
    action ENUM('view','download','quiz','enroll') NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (student_id) REFERENCES users(user_id) ON DELETE CASCADE,
    FOREIGN KEY (course_id) REFERENCES courses(course_id) ON DELETE CASCADE,
    INDEX idx_student (student_id)
) ENGINE=InnoDB;

-- ============================================================
-- SEED DATA  (demo password for ALL accounts: password)
-- Hash = bcrypt of "password"
-- ============================================================

INSERT INTO users (name, email, password_hash, role, bio) VALUES
('Dr. Abebe Girma',   'teacher1@elearn.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'teacher', 'PhD in Information Systems with 10+ years of teaching experience.'),
('Prof. Tigist Haile','teacher2@elearn.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'teacher', 'Software Engineering and Database Systems specialist.'),
('Amanuel Agape',      'student1@elearn.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'student', NULL),
('Sara Tesfaye',      'student2@elearn.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'student', NULL),
('Yohannes Tadesse',  'student3@elearn.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'student', NULL);

INSERT INTO courses (teacher_id, title, description, department, category, meeting_link) VALUES
(1, 'Introduction to Database Systems',    'Relational database design, SQL, normalization, and MySQLi with hands-on projects.', 'Information Systems', 'Database',           'https://zoom.us/j/demo1'),
(1, 'Web Technologies & Development',      'HTML, CSS, JavaScript, PHP and modern web development best practices.',              'Information Systems', 'Web Development',    'https://zoom.us/j/demo2'),
(2, 'Software Engineering Principles',     'Agile, SDLC, UML diagrams and software project management fundamentals.',           'Information Systems', 'Software Engineering','https://zoom.us/j/demo3');

INSERT INTO quizzes (course_id, title, duration_minutes) VALUES
(1, 'Chapter 1: Database Fundamentals Quiz', 20),
(2, 'HTML & CSS Basics Quiz',                15),
(3, 'SDLC Concepts Quiz',                    25);

INSERT INTO questions (quiz_id, question_text, option_a, option_b, option_c, option_d, correct_option) VALUES
(1,'What does SQL stand for?','Structured Query Language','Simple Query Logic','Structured Query Logic','Simple Query Language','a'),
(1,'Which is a primary key characteristic?','Can be NULL','Must be unique','Can have duplicates','Is optional','b'),
(1,'What is a foreign key?','A key that encrypts data','References a primary key in another table','A key used for sorting','Duplicate of primary key','b'),
(1,'Which SQL command retrieves data?','INSERT','UPDATE','SELECT','DELETE','c'),
(1,'What is normalization?','Organizing data to reduce redundancy','Encrypting the database','Backing up data','Sorting records alphabetically','a'),
(2,'What does HTML stand for?','Hyper Text Markup Language','High Tech Modern Language','Hyper Text Modern Language','High Text Markup Logic','a'),
(2,'Which CSS property changes text color?','font-color','text-color','color','style-color','c'),
(2,'Which HTML tag creates a hyperlink?','<link>','<a>','<href>','<url>','b'),
(2,'What does CSS stand for?','Computer Style Sheets','Cascading Style Sheets','Creative Style Sheets','Coded Style System','b'),
(2,'Which element defines the largest heading?','<h6>','<head>','<h1>','<header>','c'),
(3,'What does SDLC stand for?','Software Design Life Cycle','System Development Logic Cycle','Software Development Life Cycle','System Design Logic Code','c'),
(3,'Which phase comes first in SDLC?','Design','Implementation','Planning/Requirements','Testing','c'),
(3,'What is Agile methodology?','A waterfall approach','An iterative and incremental approach','A testing framework','A programming language','b'),
(3,'What does UML stand for?','Universal Modeling Language','Unified Modeling Language','User Management Logic','Unified Management Layer','b'),
(3,'What is a use case diagram used for?','Showing database relationships','Showing system actors and interactions','Displaying network topology','Mapping code logic','b');

INSERT INTO enrollments (student_id, course_id) VALUES
(3,1),(3,2),(4,1),(4,3),(5,2),(5,3);

INSERT INTO quiz_results (student_id, quiz_id, score, total) VALUES
(3,1,4,5),(3,2,4,5),(4,1,3,5),(4,3,2,5),(5,2,5,5);

INSERT INTO activity_log (student_id, course_id, action) VALUES
(3,1,'enroll'),(3,1,'view'),(3,1,'quiz'),(3,2,'enroll'),(3,2,'view'),
(4,1,'enroll'),(4,1,'quiz'),(4,3,'enroll'),(4,3,'view'),
(5,2,'enroll'),(5,2,'view'),(5,2,'quiz'),(5,3,'enroll');
