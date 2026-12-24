-- ==============================================================
-- AKAL CAMPUS CONNECT - University Portal Database Schema
-- Akal University, Talwandi Sabo, Bathinda, Punjab, India
-- Database: akal_campus_connect
-- ==============================================================

CREATE DATABASE IF NOT EXISTS `akal_campus_connect` DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE `akal_campus_connect`;

-- 1. USERS TABLE
CREATE TABLE IF NOT EXISTS `users` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `name` VARCHAR(150) NOT NULL,
  `email` VARCHAR(191) NOT NULL UNIQUE,
  `password` VARCHAR(255) NOT NULL,
  `role` ENUM('admin', 'president', 'student') DEFAULT 'student',
  `phone` VARCHAR(30) DEFAULT NULL,
  `avatar` VARCHAR(255) DEFAULT 'assets/images/default-avatar.png',
  `status` ENUM('active', 'inactive', 'banned') DEFAULT 'active',
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  `updated_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- 2. DEPARTMENTS TABLE
CREATE TABLE IF NOT EXISTS `departments` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `name` VARCHAR(255) NOT NULL,
  `code` VARCHAR(50) NOT NULL UNIQUE,
  `slug` VARCHAR(100) NOT NULL UNIQUE,
  `image` VARCHAR(255) DEFAULT NULL,
  `introduction` TEXT NOT NULL,
  `vision` TEXT NOT NULL,
  `mission` TEXT NOT NULL,
  `hod_name` VARCHAR(150) NOT NULL,
  `hod_photo` VARCHAR(255) DEFAULT NULL,
  `hod_profile` TEXT NOT NULL,
  `faculty_coordinators` TEXT NOT NULL,
  `contact_email` VARCHAR(191) NOT NULL,
  `contact_phone` VARCHAR(50) NOT NULL,
  `office_location` VARCHAR(255) NOT NULL,
  `achievements` TEXT DEFAULT NULL,
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- 3. FACULTY TABLE
CREATE TABLE IF NOT EXISTS `faculty` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `department_id` INT NOT NULL,
  `name` VARCHAR(150) NOT NULL,
  `designation` VARCHAR(100) NOT NULL,
  `qualification` VARCHAR(200) DEFAULT NULL,
  `email` VARCHAR(191) DEFAULT NULL,
  `phone` VARCHAR(50) DEFAULT NULL,
  `photo` VARCHAR(255) DEFAULT NULL,
  `bio` TEXT DEFAULT NULL,
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (`department_id`) REFERENCES `departments`(`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- 4. STUDENTS TABLE
CREATE TABLE IF NOT EXISTS `students` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `user_id` INT NOT NULL UNIQUE,
  `reg_no` VARCHAR(100) NOT NULL UNIQUE,
  `department_id` INT NOT NULL,
  `semester` VARCHAR(20) NOT NULL,
  `batch_year` VARCHAR(20) DEFAULT '2023-2027',
  `cgpa` DECIMAL(3,2) DEFAULT NULL,
  `skills` TEXT DEFAULT NULL,
  `bio` TEXT DEFAULT NULL,
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (`user_id`) REFERENCES `users`(`id`) ON DELETE CASCADE,
  FOREIGN KEY (`department_id`) REFERENCES `departments`(`id`) ON DELETE RESTRICT
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- 5. CLUBS TABLE
CREATE TABLE IF NOT EXISTS `clubs` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `name` VARCHAR(255) NOT NULL,
  `slug` VARCHAR(100) NOT NULL UNIQUE,
  `department_id` INT NOT NULL,
  `president_user_id` INT DEFAULT NULL,
  `logo` VARCHAR(255) DEFAULT NULL,
  `banner` VARCHAR(255) DEFAULT NULL,
  `category` VARCHAR(100) DEFAULT 'Technical',
  `introduction` TEXT NOT NULL,
  `objectives` TEXT NOT NULL,
  `president_name` VARCHAR(150) NOT NULL,
  `vice_president_name` VARCHAR(150) NOT NULL,
  `faculty_coordinator` VARCHAR(150) NOT NULL,
  `contact_email` VARCHAR(191) NOT NULL,
  `contact_phone` VARCHAR(50) NOT NULL,
  `meeting_schedule` VARCHAR(255) DEFAULT 'Every Wednesday 4:00 PM',
  `room_location` VARCHAR(255) DEFAULT 'Block A, Activity Hub',
  `status` ENUM('active', 'inactive') DEFAULT 'active',
  `points` INT DEFAULT 0,
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (`department_id`) REFERENCES `departments`(`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- 6. CLUB MEMBERS TABLE
CREATE TABLE IF NOT EXISTS `club_members` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `club_id` INT NOT NULL,
  `user_id` INT NOT NULL,
  `role_in_club` VARCHAR(100) DEFAULT 'Core Member',
  `joined_at` DATE NOT NULL,
  `status` ENUM('active', 'alumni', 'inactive') DEFAULT 'active',
  FOREIGN KEY (`club_id`) REFERENCES `clubs`(`id`) ON DELETE CASCADE,
  FOREIGN KEY (`user_id`) REFERENCES `users`(`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- 7. CLUB REGISTRATIONS TABLE
CREATE TABLE IF NOT EXISTS `club_registrations` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `club_id` INT NOT NULL,
  `user_id` INT DEFAULT NULL,
  `student_name` VARCHAR(150) NOT NULL,
  `reg_no` VARCHAR(100) NOT NULL,
  `department_name` VARCHAR(150) NOT NULL,
  `semester` VARCHAR(50) NOT NULL,
  `email` VARCHAR(191) NOT NULL,
  `phone` VARCHAR(50) NOT NULL,
  `skills_interests` TEXT DEFAULT NULL,
  `reason_for_joining` TEXT DEFAULT NULL,
  `status` ENUM('pending', 'approved', 'rejected') DEFAULT 'pending',
  `admin_notes` TEXT DEFAULT NULL,
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (`club_id`) REFERENCES `clubs`(`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- 8. EVENTS TABLE
CREATE TABLE IF NOT EXISTS `events` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `title` VARCHAR(255) NOT NULL,
  `slug` VARCHAR(150) NOT NULL,
  `department_id` INT NOT NULL,
  `club_id` INT DEFAULT NULL,
  `category` ENUM('Technical events', 'Cultural events', 'Sports events', 'Workshops', 'Seminars', 'Competitions', 'Awareness campaigns', 'Social activities', 'Guest lectures') NOT NULL,
  `poster` VARCHAR(255) DEFAULT NULL,
  `event_date` DATE NOT NULL,
  `start_time` TIME NOT NULL,
  `end_time` TIME NOT NULL,
  `venue` VARCHAR(255) NOT NULL,
  `faculty_coordinator` VARCHAR(150) NOT NULL,
  `chief_guest` VARCHAR(255) DEFAULT NULL,
  `max_participants` INT DEFAULT 120,
  `registered_count` INT DEFAULT 0,
  `status` ENUM('upcoming', 'ongoing', 'completed', 'cancelled') DEFAULT 'upcoming',
  `description` LONGTEXT NOT NULL,
  `activities_conducted` TEXT DEFAULT NULL,
  `learning_outcomes` TEXT DEFAULT NULL,
  `skills_developed` TEXT DEFAULT NULL,
  `winners` TEXT DEFAULT NULL,
  `rewards_certificates` TEXT DEFAULT NULL,
  `report_file` VARCHAR(255) DEFAULT NULL,
  `qr_code_token` VARCHAR(100) DEFAULT NULL,
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (`department_id`) REFERENCES `departments`(`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- 9. EVENT REGISTRATIONS TABLE
CREATE TABLE IF NOT EXISTS `event_registrations` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `event_id` INT NOT NULL,
  `user_id` INT DEFAULT NULL,
  `student_name` VARCHAR(150) NOT NULL,
  `reg_no` VARCHAR(100) NOT NULL,
  `email` VARCHAR(191) NOT NULL,
  `phone` VARCHAR(50) NOT NULL,
  `department` VARCHAR(150) DEFAULT NULL,
  `attended` TINYINT(1) DEFAULT 0,
  `attendance_time` DATETIME DEFAULT NULL,
  `status` ENUM('registered', 'confirmed', 'attended', 'cancelled') DEFAULT 'registered',
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (`event_id`) REFERENCES `events`(`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- 10. MEETINGS TABLE
CREATE TABLE IF NOT EXISTS `meetings` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `title` VARCHAR(255) NOT NULL,
  `meeting_type` ENUM('HOD meetings', 'Faculty meetings', 'Club president meetings', 'Executive committee meetings', 'Student interaction meetings', 'Planning meetings') NOT NULL,
  `department_id` INT DEFAULT NULL,
  `club_id` INT DEFAULT NULL,
  `meeting_date` DATE NOT NULL,
  `start_time` TIME NOT NULL,
  `end_time` TIME NOT NULL,
  `venue` VARCHAR(255) NOT NULL,
  `chaired_by` VARCHAR(150) NOT NULL,
  `participants` TEXT NOT NULL,
  `agenda` TEXT NOT NULL,
  `discussion_summary` TEXT DEFAULT NULL,
  `decisions_taken` TEXT DEFAULT NULL,
  `action_items` TEXT DEFAULT NULL,
  `attachment` VARCHAR(255) DEFAULT NULL,
  `created_by` INT DEFAULT NULL,
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- 11. ACHIEVEMENTS TABLE
CREATE TABLE IF NOT EXISTS `achievements` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `title` VARCHAR(255) NOT NULL,
  `category` ENUM('Student achievements', 'Club achievements', 'Competition winners', 'Certificates', 'Trophies', 'Awards', 'Prize distribution', 'Recognition of outstanding members') NOT NULL,
  `department_id` INT DEFAULT NULL,
  `club_id` INT DEFAULT NULL,
  `recipient_name` VARCHAR(255) NOT NULL,
  `event_name` VARCHAR(255) NOT NULL,
  `award_position` VARCHAR(100) DEFAULT 'Winner',
  `achievement_date` DATE NOT NULL,
  `description` TEXT NOT NULL,
  `image` VARCHAR(255) DEFAULT NULL,
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- 12. REWARDS TABLE
CREATE TABLE IF NOT EXISTS `rewards` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `title` VARCHAR(255) NOT NULL,
  `recipient_type` ENUM('student', 'club') DEFAULT 'club',
  `recipient_id` INT NOT NULL,
  `reward_type` VARCHAR(100) NOT NULL,
  `reward_points` INT DEFAULT 0,
  `date_awarded` DATE NOT NULL,
  `citation` TEXT DEFAULT NULL,
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- 13. ANNOUNCEMENTS TABLE
CREATE TABLE IF NOT EXISTS `announcements` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `title` VARCHAR(255) NOT NULL,
  `category` ENUM('Upcoming registrations', 'New club openings', 'Event announcements', 'Meeting notices', 'Results', 'Important university updates') NOT NULL,
  `content` TEXT NOT NULL,
  `department_id` INT DEFAULT NULL,
  `club_id` INT DEFAULT NULL,
  `is_pinned` TINYINT(1) DEFAULT 0,
  `attachment` VARCHAR(255) DEFAULT NULL,
  `published_date` DATE NOT NULL,
  `status` ENUM('published', 'draft', 'archived') DEFAULT 'published',
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- 14. GALLERY TABLE
CREATE TABLE IF NOT EXISTS `gallery` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `title` VARCHAR(255) NOT NULL,
  `image_path` VARCHAR(255) NOT NULL,
  `category` ENUM('Departments', 'Clubs', 'Events', 'Meetings', 'Award ceremonies', 'Cultural activities') NOT NULL,
  `department_id` INT DEFAULT NULL,
  `club_id` INT DEFAULT NULL,
  `event_id` INT DEFAULT NULL,
  `caption` TEXT DEFAULT NULL,
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- 15. LEADERBOARD POINTS TABLE
CREATE TABLE IF NOT EXISTS `leaderboard_points` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `club_id` INT NOT NULL,
  `activity_type` VARCHAR(100) NOT NULL,
  `reference_id` INT DEFAULT NULL,
  `points` INT NOT NULL,
  `description` VARCHAR(255) NOT NULL,
  `awarded_date` DATE NOT NULL,
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (`club_id`) REFERENCES `clubs`(`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- 16. CERTIFICATES TABLE
CREATE TABLE IF NOT EXISTS `certificates` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `certificate_no` VARCHAR(100) NOT NULL UNIQUE,
  `user_id` INT NOT NULL,
  `event_id` INT DEFAULT NULL,
  `club_id` INT DEFAULT NULL,
  `student_name` VARCHAR(150) NOT NULL,
  `title` VARCHAR(255) NOT NULL,
  `issue_date` DATE NOT NULL,
  `qr_code` VARCHAR(255) DEFAULT NULL,
  `remarks` VARCHAR(255) DEFAULT 'Participation & Excellence',
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (`user_id`) REFERENCES `users`(`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- 17. NOTIFICATIONS TABLE
CREATE TABLE IF NOT EXISTS `notifications` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `user_id` INT NOT NULL,
  `title` VARCHAR(255) NOT NULL,
  `message` TEXT NOT NULL,
  `link` VARCHAR(255) DEFAULT NULL,
  `is_read` TINYINT(1) DEFAULT 0,
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (`user_id`) REFERENCES `users`(`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- 18. CLUB FEEDBACK TABLE
CREATE TABLE IF NOT EXISTS `club_feedback` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `club_id` INT NOT NULL,
  `user_id` INT DEFAULT NULL,
  `student_name` VARCHAR(150) NOT NULL,
  `rating` INT NOT NULL DEFAULT 5,
  `review` TEXT NOT NULL,
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (`club_id`) REFERENCES `clubs`(`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- ==============================================================
-- SEED DATA: AKAL UNIVERSITY DEPARTMENTS, CLUBS, USERS, EVENTS
-- ==============================================================

-- 1. USERS (Admin, President, Student)
-- Passwords:
-- admin@akal.edu.in       -> admin123
-- president.tech@akal.edu.in -> president123
-- student123 -> student123
-- (Hash: $2y$10$wEkgzU06s04yD/iBvK0Wxe1s6.Lp3gK5H.8i4U6V3n9JpQvP7Y6x6 for password123, or standard password_hash generated below)

INSERT INTO `users` (`id`, `name`, `email`, `password`, `role`, `phone`, `avatar`, `status`) VALUES
(1, 'Prof. Baljit Singh (Admin)', 'admin@akal.edu.in', '$2y$10$iqJXw7OITrnU/Kb8ZQ9/V.8PkG2LEqcaUKE..2lAZdaMuxKmy2v/O', 'admin', '+91 98765 43210', 'https://images.unsplash.com/photo-1534528741775-53994a69daeb?w=500&auto=format&fit=crop', 'active'),
(2, 'Simranjit Kaur (Tech Club President)', 'president.tech@akal.edu.in', '$2y$10$SBRbxioxylofKY2fdHhWLuYNEqqxjepeGJXNg05nXC9U7FIRjWwC.', 'president', '+91 98140 12345', 'https://images.unsplash.com/photo-1573496359142-b8d87734a5a2?w=500&auto=format&fit=crop', 'active'),
(3, 'Gurpreet Singh', 'gurpreet.singh@akal.edu.in', '$2y$10$eGt.RuzXk4QI9GcgILrVDuiwj2HUEMGhvPK/GJW/8DmP4.lWU0zZq', 'student', '+91 94170 56789', 'https://images.unsplash.com/photo-1507003211169-0a1dd7228f2d?w=500&auto=format&fit=crop', 'active'),
(4, 'Harpreet Singh (Cultural President)', 'president.cultural@akal.edu.in', '$2y$10$SBRbxioxylofKY2fdHhWLuYNEqqxjepeGJXNg05nXC9U7FIRjWwC.', 'president', '+91 98720 33445', 'https://images.unsplash.com/photo-1500648767791-00dcc994a43e?w=500&auto=format&fit=crop', 'active'),
(5, 'Navdeep Kaur', 'navdeep.kaur@akal.edu.in', '$2y$10$eGt.RuzXk4QI9GcgILrVDuiwj2HUEMGhvPK/GJW/8DmP4.lWU0zZq', 'student', '+91 98555 12121', 'https://images.unsplash.com/photo-1494790108377-be9c29b29330?w=500&auto=format&fit=crop', 'active');

-- 2. DEPARTMENTS
INSERT INTO `departments` (`id`, `name`, `code`, `slug`, `image`, `introduction`, `vision`, `mission`, `hod_name`, `hod_photo`, `hod_profile`, `faculty_coordinators`, `contact_email`, `contact_phone`, `office_location`, `achievements`) VALUES
(1, 'Department of Computer Science & Engineering', 'CSE', 'computer-science-engineering', 'https://images.unsplash.com/photo-1517694712202-14dd9538aa97?w=1000&auto=format&fit=crop', 
 'The Department of Computer Science & Engineering at Akal University is dedicated to producing visionary software engineers, data scientists, and cybersecurity leaders imbued with technical acumen and strong moral values.',
 'To be an internationally recognized center of excellence in computer science education, transformative research, and ethical innovation.',
 'To provide quality state-of-the-art technical curriculum, promote hands-on experiential coding, and encourage student-led technological solutions for societal upliftment.',
 'Dr. Upinder Kaur', 'https://images.unsplash.com/photo-1573496359142-b8d87734a5a2?w=500&auto=format&fit=crop',
 'Ph.D. in Computer Vision and AI from IIT Roorkee with 18+ years of academic and industrial research experience. Author of 45+ international IEEE papers.',
 'Er. Amanpreet Singh (Assistant Professor), Dr. Rupinder Kaur (Associate Professor), Er. Mandeep Singh',
 'cse@akaluniversity.ac.in', '+91 1655 256001', 'Academic Block A, Ground Floor, Rooms 101-115',
 'Winner of Smart India Hackathon 2024; Over 92% campus placement in Fortune 500 tech companies; 5 Patents filed in 2025.'),

(2, 'Department of Commerce & Management', 'COM', 'commerce-management', 'https://images.unsplash.com/photo-1454165804606-c3d57bc86b40?w=1000&auto=format&fit=crop',
 'A premier department shaping future financial analysts, chartered leaders, entrepreneurs, and global business strategists through holistic business training and ethical governance.',
 'To foster visionary leaders and entrepreneurs capable of driving sustainable financial ecosystems in a rapidly evolving global marketplace.',
 'Equipping students with analytical financial mastery, ethical decision-making capabilities, and practical industry exposure.',
 'Dr. Jaswinder Singh', 'https://images.unsplash.com/photo-1560250097-0b93528c311a?w=500&auto=format&fit=crop',
 'Ph.D. in Financial Econometrics with 20+ years of advisory consulting for corporate and banking sectors in North India.',
 'Dr. Sandeep Kaur (Assistant Professor), Prof. Harjinder Sharma',
 'commerce@akaluniversity.ac.in', '+91 1655 256002', 'Academic Block B, First Floor, Room 204',
 'Ranked Top 10 Commerce Departments in Punjab; Highest number of student clearing CA Foundation in First Attempt; Annual Stock Simulation Champion 2025.'),

(3, 'Department of Physics', 'PHY', 'physics', 'https://images.unsplash.com/photo-1636466497217-26a8cbeaf0aa?w=1000&auto=format&fit=crop',
 'Nurturing deep scientific inquiry into fundamental quantum systems, renewable energy, and condensed matter physics with research labs and telescope observatories.',
 'To inspire future scientific thinkers and innovators unraveling universal principles for human advancement and sustainable clean energy.',
 'Delivering rigorous experimental and theoretical physics education intertwined with values of curiosity and social responsibility.',
 'Dr. Sukhdeep Kaur', 'https://images.unsplash.com/photo-1580894732444-8ecded7900cd?w=500&auto=format&fit=crop',
 'Postdoc from Max Planck Institute Germany, Ph.D. from Panjab University Chandigarh. Specialization in Nano-optics and Photovoltaics.',
 'Dr. Gurmeet Singh (Associate Professor), Dr. Tarun Kumar',
 'physics@akaluniversity.ac.in', '+91 1655 256003', 'Science Block C, Second Floor, Rooms 301-308',
 'DST-FIST grant recipient worth 1.2 Crore; Published 30+ SCOPUS indexed research papers in 2025; ISRO Student Space Club Partner.'),

(4, 'Department of Mathematics', 'MATH', 'mathematics', 'https://images.unsplash.com/photo-1509228468518-180dd4864904?w=1000&auto=format&fit=crop',
 'Cultivating mathematical rigor, cryptographic algorithms, and mathematical modeling techniques to solve complex real-world challenges.',
 'To establish a global footprint in pure and applied mathematical sciences with societal applications.',
 'To build analytical depth, computational problem-solving, and abstract reasoning among students.',
 'Dr. Sandeep Singh', 'https://images.unsplash.com/photo-1534528741775-53994a69daeb?w=500&auto=format&fit=crop',
 'Specialist in Topology and Cryptographic Number Theory. 15 years teaching excellence award recipient.',
 'Dr. Amandeep Kaur, Dr. Rohit Bansal',
 'math@akaluniversity.ac.in', '+91 1655 256004', 'Science Block C, First Floor, Room 210',
 'Organized National Ramanujan Math Olympiad with 2,500+ participants; 100% CSIR-NET qualification among postgraduate researchers.');

-- 3. FACULTY DETAILS
INSERT INTO `faculty` (`id`, `department_id`, `name`, `designation`, `qualification`, `email`, `phone`, `photo`, `bio`) VALUES
(1, 1, 'Dr. Upinder Kaur', 'Professor & HOD', 'Ph.D. (CSE), M.Tech', 'upinder.cse@akaluniversity.ac.in', '+91 98150 11223', 'https://images.unsplash.com/photo-1573496359142-b8d87734a5a2?w=500&auto=format&fit=crop', 'Passionate AI researcher with 18+ years of teaching excellence.'),
(2, 1, 'Er. Amanpreet Singh', 'Assistant Professor', 'M.Tech (Software Engg), B.Tech', 'amanpreet.cse@akaluniversity.ac.in', '+91 98765 22334', 'https://images.unsplash.com/photo-1507003211169-0a1dd7228f2d?w=500&auto=format&fit=crop', 'Full-stack web architect and mentor for student innovation hackathons.'),
(3, 2, 'Dr. Jaswinder Singh', 'Professor & HOD', 'Ph.D. (Banking & Finance), M.Com', 'jaswinder.com@akaluniversity.ac.in', '+91 94172 33445', 'https://images.unsplash.com/photo-1560250097-0b93528c311a?w=500&auto=format&fit=crop', 'Former banking executive and financial risk strategist.'),
(4, 3, 'Dr. Sukhdeep Kaur', 'Associate Professor & HOD', 'Ph.D. (Quantum Physics)', 'sukhdeep.phy@akaluniversity.ac.in', '+91 98555 44556', 'https://images.unsplash.com/photo-1580894732444-8ecded7900cd?w=500&auto=format&fit=crop', 'Specializes in Nanotechnology, experimental laser optics and renewable batteries.');

-- 4. STUDENTS
INSERT INTO `students` (`id`, `user_id`, `reg_no`, `department_id`, `semester`, `batch_year`, `cgpa`, `skills`, `bio`) VALUES
(1, 3, 'AU2023CSE042', 1, '6th Semester', '2023-2027', 9.15, 'PHP, MySQL, React, Python, Machine Learning', 'Senior CSE student and tech enthusiast passionate about open-source and campus initiatives.'),
(2, 5, 'AU2023COM018', 2, '4th Semester', '2024-2027', 8.80, 'Financial Modeling, Excel, Data Analytics, Public Speaking', 'Aspiring Chartered Financial Analyst and active member of the Commerce Guild.');

-- 5. CLUBS
INSERT INTO `clubs` (`id`, `name`, `slug`, `department_id`, `president_user_id`, `logo`, `banner`, `category`, `introduction`, `objectives`, `president_name`, `vice_president_name`, `faculty_coordinator`, `contact_email`, `contact_phone`, `meeting_schedule`, `room_location`, `status`, `points`) VALUES
(1, 'CodeAkal Tech & Coding Society', 'codeakal-tech-society', 1, 2, 
 'https://images.unsplash.com/photo-1555066931-4365d14bab8c?w=400&auto=format&fit=crop', 
 'https://images.unsplash.com/photo-1526374965328-7f61d4dc18c5?w=1200&auto=format&fit=crop', 
 'Technical',
 'CodeAkal is the flagship technical club of Akal University that cultivates world-class programming skills, competitive coding, web engineering, open-source contribution, and AI development.',
 '1. Cultivate practical programming mastery through weekly hands-on hackathons.\n2. Mentorship for competitive coding on LeetCode and CodeChef.\n3. Build real-world digital tools for Akal University and local communities.\n4. Organize annual national hackathons and guest tech talks.',
 'Simranjit Kaur', 'Manpreet Singh', 'Er. Amanpreet Singh', 'codeakal@akaluniversity.ac.in', '+91 98140 12345', 'Every Wednesday at 4:30 PM', 'Computer Center Lab 3', 'active', 485),

(2, 'Turing AI & Robotics Society', 'turing-ai-robotics', 1, NULL, 
 'https://images.unsplash.com/photo-1485827404703-89b55fcc595e?w=400&auto=format&fit=crop', 
 'https://images.unsplash.com/photo-1518770660439-4636190af475?w=1200&auto=format&fit=crop', 
 'Technical',
 'Dedicated to robotics, hardware automation, drones, and cutting-edge machine learning applications, fostering next-gen robotics engineers.',
 '1. Design autonomous robotics kits and unmanned aerial vehicles.\n2. Implement generative AI and computer vision models.\n3. Represent Akal University at international robotics summits.',
 'Bikramjit Singh', 'Jasleen Kaur', 'Dr. Upinder Kaur', 'robotics@akaluniversity.ac.in', '+91 98765 67890', 'Every Friday at 4:00 PM', 'Robotics & IoT Lab, Block A', 'active', 390),

(3, 'Commerce Guild & FinTech Club', 'commerce-guild-fintech', 2, NULL, 
 'https://images.unsplash.com/photo-1611974789855-9c2a0a7236a3?w=400&auto=format&fit=crop', 
 'https://images.unsplash.com/photo-1590283603385-17ffb3a7f29f?w=1200&auto=format&fit=crop', 
 'Business',
 'Empowering students with financial literacy, stock trading simulation, startup incubation, and decentralized finance strategies.',
 '1. Host virtual stock market trading competitions.\n2. Conduct tax planning workshops and entrepreneurship pitch fests.\n3. Bridge academia with top banking and fintech corporations.',
 'Amrinder Singh', 'Harleen Kaur', 'Dr. Sandeep Kaur', 'fintech@akaluniversity.ac.in', '+91 98141 22334', 'Every Tuesday at 3:30 PM', 'Seminar Hall B', 'active', 340),

(4, 'Akal Cultural & Virasat Society', 'akal-cultural-virasat', 1, 4, 
 'https://images.unsplash.com/photo-1514525253161-7a46d19cd819?w=400&auto=format&fit=crop', 
 'https://images.unsplash.com/photo-1492684223066-81342ee5ff30?w=1200&auto=format&fit=crop', 
 'Cultural',
 'Celebrating the rich cultural heritage, Punjabi folk arts, classical musical traditions, theatre, and creative self-expression among students.',
 '1. Promote traditional folk arts, Giddha, Bhangra, and Shabad Kirtan.\n2. Organize university annual fest Virasat Punjab.\n3. Conduct creative stage plays and cultural awareness drives.',
 'Harpreet Singh', 'Kamalpreet Kaur', 'Dr. Jaswinder Singh', 'cultural@akaluniversity.ac.in', '+91 98720 33445', 'Every Saturday at 2:00 PM', 'University Auditorium', 'active', 415),

(5, 'Kalpana Chawla Astronomy & Physics Club', 'astronomy-physics-club', 3, NULL, 
 'https://images.unsplash.com/photo-1451187580459-43490279c0fa?w=400&auto=format&fit=crop', 
 'https://images.unsplash.com/photo-1506703719100-a0f3a48c0f86?w=1200&auto=format&fit=crop', 
 'Science',
 'Fostering deep love for the cosmos, stargazing nights, astrophysics workshops, and experimental space science research.',
 '1. Weekly night sky observation using telescope facilities.\n2. Organize guest lectures from ISRO and astrophysics luminaries.\n3. Inspire local high school students towards STEM disciplines.',
 'Gursharan Singh', 'Prabhjot Kaur', 'Dr. Sukhdeep Kaur', 'astronomy@akaluniversity.ac.in', '+91 94170 88990', 'Alternate Thursdays at 6:30 PM', 'Observatory Terrace, Science Block', 'active', 310),

(6, 'Ramanujan Math Circle', 'ramanujan-math-circle', 4, NULL, 
 'https://images.unsplash.com/photo-1635070041078-e363dbe005cb?w=400&auto=format&fit=crop', 
 'https://images.unsplash.com/photo-1509228468518-180dd4864904?w=1200&auto=format&fit=crop', 
 'Academic',
 'A haven for math puzzle solvers, cryptographic minds, and students passionate about mathematical proofs and olympiads.',
 '1. Prepare students for national and international math competitions.\n2. Disseminate Vedic and advanced computational methods.\n3. Host weekly math riddles and logic tournaments.',
 'Jashanpreet Singh', 'Navneet Kaur', 'Dr. Sandeep Singh', 'mathcircle@akaluniversity.ac.in', '+91 98555 77889', 'Every Monday at 4:00 PM', 'Block C Room 210', 'active', 280);

-- 6. CLUB MEMBERS
INSERT INTO `club_members` (`id`, `club_id`, `user_id`, `role_in_club`, `joined_at`, `status`) VALUES
(1, 1, 2, 'President', '2024-08-01', 'active'),
(2, 1, 3, 'Lead Web Developer', '2024-08-10', 'active'),
(3, 4, 4, 'President', '2024-08-01', 'active'),
(4, 3, 5, 'Finance Lead', '2024-09-01', 'active');

-- 7. EVENTS
INSERT INTO `events` (`id`, `title`, `slug`, `department_id`, `club_id`, `category`, `poster`, `event_date`, `start_time`, `end_time`, `venue`, `faculty_coordinator`, `chief_guest`, `max_participants`, `registered_count`, `status`, `description`, `activities_conducted`, `learning_outcomes`, `skills_developed`, `winners`, `rewards_certificates`, `report_file`, `qr_code_token`) VALUES
(1, 'TechAkal 2026: 24-Hour AI & Web Hackathon', 'techakal-2026-hackathon', 1, 1, 'Competitions', 
 'https://images.unsplash.com/photo-1504384308090-c894fdcc538d?w=1000&auto=format&fit=crop', 
 DATE_ADD(CURRENT_DATE, INTERVAL 5 DAY), '09:00:00', '18:00:00', 'Central Auditorium & CSE Advanced Labs', 
 'Er. Amanpreet Singh', 'Mr. Rajan Verma, Engineering VP at TechCorp', 150, 84, 'upcoming', 
 'The biggest annual coding battle at Akal University where creative developer teams build end-to-end full stack web platforms and AI agents solving agricultural, healthcare, and educational challenges in rural Punjab.',
 '1. 24-hour non-stop code sprint\n2. Round-table mentorship with senior tech leads\n3. Final prototype demonstration and jury pitch',
 'Hands-on system architecture, API design, Git workflow, rapid prototyping, team communication.',
 'Full-stack development, LLM integration, Docker deployment, pitch presentation.',
 'To be announced at closing ceremony.', 'Trophies, Cash Prizes of ₹50,000, and National Certificates of Merit.', NULL, 'AU-EV-TECH-2026-001'),

(2, 'Mastering Cloud Architecture & DevOps Hands-on Workshop', 'cloud-devops-workshop', 1, 1, 'Workshops', 
 'https://images.unsplash.com/photo-1451187580459-43490279c0fa?w=1000&auto=format&fit=crop', 
 DATE_ADD(CURRENT_DATE, INTERVAL 12 DAY), '10:00:00', '16:00:00', 'Lab 2, Computer Science Block', 
 'Dr. Upinder Kaur', 'Er. Mohit Sharma, Cloud Architect at AWS Partner', 80, 52, 'upcoming', 
 'An intensive practical workshop designed to train computer engineering students on AWS, Docker containerization, Kubernetes orchestration, and automated CI/CD deployment pipelines.',
 '1. Live AWS EC2 and S3 infrastructure setup\n2. Dockerizing modern web and database applications\n3. GitHub Actions CI/CD deployment automation',
 'Confidence in cloud deployment, microservice fundamentals, container lifecycle management.',
 'Linux command line, AWS Cloud, Docker, YAML scripting, DevOps tools.',
 'Best Capstone Project Award awarded to top 3 participant teams.', 'Official Verified Digital Certificates + AWS Credits.', NULL, 'AU-EV-CLOUD-2026-002'),

(3, 'Virasat Punjab: Annual Folk Arts, Heritage & Music Festival', 'virasat-punjab-cultural-fest', 1, 4, 'Cultural events', 
 'https://images.unsplash.com/photo-1514525253161-7a46d19cd819?w=1000&auto=format&fit=crop', 
 DATE_SUB(CURRENT_DATE, INTERVAL 10 DAY), '10:00:00', '19:00:00', 'Akal University Open Air Amphitheatre', 
 'Dr. Jaswinder Singh', 'Padma Shri Bhai Nirmal Singh Khalsa (Memorial Tribute)', 500, 320, 'completed', 
 'A grand celebration honoring Punjab vibrant cultural roots, showcasing live Bhangra, traditional Giddha, poetic symposia (Kavi Darbar), Gatka martial exhibitions, and folk music performances.',
 '1. Inter-departmental folk dance competition\n2. Classical instrumental fusion performance\n3. Heritage exhibition stalls and cultural food carnival',
 'Appreciation of indigenous culture, stage performance courage, event logistics management.',
 'Artistic expression, stage presence, collaborative teamwork, event choreography.',
 '1st Prize: Department of CSE (Bhangra Team)\n2nd Prize: Department of Commerce (Giddha Team)\n3rd Prize: Department of Physics (Vocal Classical Ensemble)', 
 'Rolling Golden Trophy, Medals, Certificates of Artistic Excellence, Cash Rewards of ₹25,000.', 'reports/virasat-2026-report.pdf', 'AU-EV-VIRASAT-2026-003'),

(4, 'FinCon 2026: National Student Stock Trading & Investment Conclave', 'fincon-2026-stock-conclave', 2, 3, 'Seminars', 
 'https://images.unsplash.com/photo-1590283603385-17ffb3a7f29f?w=1000&auto=format&fit=crop', 
 DATE_SUB(CURRENT_DATE, INTERVAL 22 DAY), '09:30:00', '15:30:00', 'Main Auditorium, Management Block', 
 'Dr. Sandeep Kaur', 'Mr. Anil Kapur, Senior Equity Research Director at NSE', 200, 140, 'completed', 
 'A national-level summit educating university undergraduates on stock market analysis, fundamental and technical chart indicators, mutual funds, personal taxation, and algorithmic trading strategies.',
 '1. Keynote on Indian capital markets\n2. Live virtual mock-trading terminal simulation\n3. Panel debate on Crypto vs Real Economy',
 'Understanding balance sheets, risk-reward ratios, portfolio diversification, economic indicators.',
 'Financial analytics, Excel quantitative modeling, market sentiment analysis.',
 '1st: Team Alpha Bulls (Commerce Dept)\n2nd: Team TechBrokers (CSE Dept)', 
 'Equity Trading Vouchers, Certificates of Merit, Mementos.', 'reports/fincon-2026-report.pdf', 'AU-EV-FINCON-2026-004');

-- 8. EVENT REGISTRATIONS
INSERT INTO `event_registrations` (`id`, `event_id`, `user_id`, `student_name`, `reg_no`, `email`, `phone`, `department`, `attended`, `status`) VALUES
(1, 1, 3, 'Gurpreet Singh', 'AU2023CSE042', 'gurpreet.singh@akal.edu.in', '+91 94170 56789', 'Computer Science & Engineering', 0, 'confirmed'),
(2, 1, 5, 'Navdeep Kaur', 'AU2023COM018', 'navdeep.kaur@akal.edu.in', '+91 98555 12121', 'Commerce & Management', 0, 'confirmed'),
(3, 3, 3, 'Gurpreet Singh', 'AU2023CSE042', 'gurpreet.singh@akal.edu.in', '+91 94170 56789', 'Computer Science & Engineering', 1, 'attended'),
(4, 4, 5, 'Navdeep Kaur', 'AU2023COM018', 'navdeep.kaur@akal.edu.in', '+91 98555 12121', 'Commerce & Management', 1, 'attended');

-- 9. MEETINGS
INSERT INTO `meetings` (`id`, `title`, `meeting_type`, `department_id`, `club_id`, `meeting_date`, `start_time`, `end_time`, `venue`, `chaired_by`, `participants`, `agenda`, `discussion_summary`, `decisions_taken`, `action_items`, `attachment`, `created_by`) VALUES
(1, 'All University Club Presidents & Cultural Committee Review', 'Club president meetings', 1, NULL, 
 DATE_SUB(CURRENT_DATE, INTERVAL 3 DAY), '15:00:00', '16:30:00', 'Vice Chancellor Conference Hall, Admin Block', 
 'Prof. Baljit Singh (Admin & Dean Student Welfare)', 
 'Simranjit Kaur (CodeAkal), Harpreet Singh (Cultural Society), Amrinder Singh (Commerce Guild), Bikramjit Singh (Robotics)', 
 '1. Review club progress and leaderboard standings for Spring 2026.\n2. Finalization of budgets for TechAkal Hackathon.\n3. Implementation of digital attendance via Akal Campus Connect portal.',
 'All club presidents presented reports on student engagement. CodeAkal shared their sprint plan for upcoming AI workshops. Cultural society submitted post-event balance sheets for Virasat Punjab.',
 '1. Approved ₹50,000 grant for TechAkal hackathon prizes.\n2. Mandated that all club memberships must be verified through the new portal.\n3. Scheduled next executive review meeting for 1st week of next month.',
 '1. Er. Amanpreet to finalize sponsor list for TechAkal by Friday.\n2. Club presidents to upload all high-res event photographs to portal gallery.\n3. Commerce guild to submit audit report.', NULL, 1),

(2, 'Department of CSE Faculty & Student Core Committee Meeting', 'Planning meetings', 1, 1, 
 DATE_SUB(CURRENT_DATE, INTERVAL 8 DAY), '11:00:00', '12:15:00', 'CSE Department Boardroom', 
 'Dr. Upinder Kaur (HOD CSE)', 
 'Dr. Upinder Kaur, Er. Amanpreet Singh, Simranjit Kaur, Gurpreet Singh, Mandeep Singh', 
 '1. Setup of modern cloud lab computers.\n2. Finalization of problem statements for 24-hour hackathon.\n3. Student peer mentorship program in C++ and Python.',
 'Discussed curriculum alignment with industry demands, cloud computing equipment testing, and student registration turnout.',
 'Approved 10 open-source industry problem statements for hackathon tracks. Selected 8 senior students as peer coding mentors.',
 'Setup Git repository templates and test Wi-Fi load balancing in auditorium before event date.', NULL, 1);

-- 10. ACHIEVEMENTS
INSERT INTO `achievements` (`id`, `title`, `category`, `department_id`, `club_id`, `recipient_name`, `event_name`, `award_position`, `achievement_date`, `description`, `image`) VALUES
(1, 'First Prize at North India Inter-University Smart Hackathon 2025', 'Student achievements', 1, 1, 
 'Team Akal Coders (Gurpreet Singh, Simranjit Kaur, Mandeep Singh)', 
 'North India Smart University Hackathon', '1st Position', DATE_SUB(CURRENT_DATE, INTERVAL 35 DAY), 
 'Built an AI-driven automated canal water distribution and soil salinity prediction IoT platform that won top honors among 120 participating engineering universities.', 
 'https://images.unsplash.com/photo-1531482615713-2afd69097998?w=800&auto=format&fit=crop'),

(2, 'State Champion Trophy in Traditional Punjabi Bhangra', 'Club achievements', 1, 4, 
 'Akal Cultural & Virasat Society Troupe', 
 'Punjab State Inter-Varsity Youth Heritage Festival', 'State Champion', DATE_SUB(CURRENT_DATE, INTERVAL 60 DAY), 
 'Akal University 16-member student Bhangra team secured 1st place with a standing ovation from the state cultural ministry.', 
 'https://images.unsplash.com/photo-1514525253161-7a46d19cd819?w=800&auto=format&fit=crop'),

(3, 'National NSE Young Investor Award 2025', 'Competition winners', 2, 3, 
 'Navdeep Kaur', 
 'National Financial Literacy Competition, Mumbai', '2nd Runner Up', DATE_SUB(CURRENT_DATE, INTERVAL 45 DAY), 
 'Demonstrated top-ranked risk-adjusted portfolio returns during a 30-day nationwide simulated algorithmic equity trading challenge.', 
 'https://images.unsplash.com/photo-1560250097-0b93528c311a?w=800&auto=format&fit=crop');

-- 11. ANNOUNCEMENTS
INSERT INTO `announcements` (`id`, `title`, `category`, `content`, `department_id`, `club_id`, `is_pinned`, `attachment`, `published_date`, `status`) VALUES
(1, 'TechAkal 2026 Hackathon Registrations Open - Prize Pool ₹50,000!', 'Upcoming registrations', 
 'Registrations are now officially live for TechAkal 2026 Hackathon hosted by CodeAkal Society and the Department of CSE. Open to all students across all branches and semesters. Exciting mentor support, free food, swag bags, and direct interview opportunities with hiring partners! Register on the Events page today.', 1, 1, 1, NULL, CURRENT_DATE, 'published'),

(2, 'Official Launch of AKAL CAMPUS CONNECT Student Portal', 'Important university updates', 
 'We are proud to introduce the official university Department & Club Management Portal. Students can now discover clubs, apply for memberships online, download event certificates, track meetings, and monitor real-time club rankings all in one unified digital hub.', NULL, NULL, 1, NULL, CURRENT_DATE, 'published'),

(3, 'Call for Submissions: National Ramanujan Mathematics Olympiad 2026', 'Event announcements', 
 'The Department of Mathematics and Ramanujan Math Circle invites registrations for the upcoming inter-collegiate mathematics puzzle and proof marathon. Preliminary test rounds begin next month.', 4, 6, 0, NULL, DATE_SUB(CURRENT_DATE, INTERVAL 2 DAY), 'published');

-- 12. GALLERY
INSERT INTO `gallery` (`id`, `title`, `image_path`, `category`, `department_id`, `club_id`, `event_id`, `caption`) VALUES
(1, 'Students collaborating in CodeAkal Hackathon Sprint', 'https://images.unsplash.com/photo-1522071820081-009f0129c71c?w=1000&auto=format&fit=crop', 'Clubs', 1, 1, 1, 'Student coding pairs designing backend APIs in the advanced laboratory.'),
(2, 'Virasat Punjab Folk Dance Performance', 'https://images.unsplash.com/photo-1514525253161-7a46d19cd819?w=1000&auto=format&fit=crop', 'Cultural activities', 1, 4, 3, 'Bhangra and Giddha live performances at the Open Air Amphitheatre.'),
(3, 'National Science Conclave & Astronomy Star Night', 'https://images.unsplash.com/photo-1451187580459-43490279c0fa?w=1000&auto=format&fit=crop', 'Events', 3, 5, NULL, 'Stargazing session with high-powered telescope on the Science Block observatory terrace.'),
(4, 'Executive Council & HOD Planning Meeting', 'https://images.unsplash.com/photo-1577495508048-b635879837f1?w=1000&auto=format&fit=crop', 'Meetings', NULL, NULL, NULL, 'University leadership and student council heads in active deliberation.'),
(5, 'Smart India Hackathon Award Ceremony', 'https://images.unsplash.com/photo-1531482615713-2afd69097998?w=1000&auto=format&fit=crop', 'Award ceremonies', 1, 1, NULL, 'Vice Chancellor congratulating team Akal Coders for their state triumph.');

-- 13. LEADERBOARD POINTS
INSERT INTO `leaderboard_points` (`id`, `club_id`, `activity_type`, `reference_id`, `points`, `description`, `awarded_date`) VALUES
(1, 1, 'Event Organization', 1, 100, 'Organizing TechAkal 2026 National Hackathon', CURRENT_DATE),
(2, 1, 'Workshop Conducted', 2, 75, 'Conducting Cloud Architecture & DevOps Hands-on Workshop', DATE_SUB(CURRENT_DATE, INTERVAL 5 DAY)),
(3, 1, 'Achievement Earned', 1, 80, 'Winning 1st prize at North India Inter-University Smart Hackathon', DATE_SUB(CURRENT_DATE, INTERVAL 35 DAY)),
(4, 1, 'Active Membership & Registrations', NULL, 80, 'Over 80 verified student members enrolled', CURRENT_DATE),
(5, 4, 'Event Organization', 3, 120, 'Successfully hosted Virasat Punjab with 500+ attendees', DATE_SUB(CURRENT_DATE, INTERVAL 10 DAY)),
(6, 4, 'Achievement Earned', 2, 90, 'State Champion Trophy in Traditional Punjabi Bhangra', DATE_SUB(CURRENT_DATE, INTERVAL 60 DAY)),
(7, 4, 'Community Cultural Engagement', NULL, 65, 'Community heritage outreach drive in Bathinda district', DATE_SUB(CURRENT_DATE, INTERVAL 20 DAY)),
(8, 2, 'Workshop Conducted', NULL, 70, 'Autonomous Robotics & Sensor Interfacing Workshop', DATE_SUB(CURRENT_DATE, INTERVAL 15 DAY)),
(9, 2, 'Student Innovation Project', NULL, 80, 'Drone prototype development for campus security', DATE_SUB(CURRENT_DATE, INTERVAL 30 DAY)),
(10, 3, 'Seminar Conducted', 4, 85, 'FinCon 2026 Stock Trading Conclave', DATE_SUB(CURRENT_DATE, INTERVAL 22 DAY)),
(11, 3, 'Achievement Earned', 3, 75, 'National NSE Young Investor Award', DATE_SUB(CURRENT_DATE, INTERVAL 45 DAY)),
(12, 5, 'Stargazing Night Camp', NULL, 60, 'Space and telescope public awareness session', DATE_SUB(CURRENT_DATE, INTERVAL 14 DAY)),
(13, 6, 'Math Olympiad Prep', NULL, 50, 'Ramanujan Memorial Math Problem Sprint', DATE_SUB(CURRENT_DATE, INTERVAL 18 DAY));

-- 14. CERTIFICATES
INSERT INTO `certificates` (`id`, `certificate_no`, `user_id`, `event_id`, `club_id`, `student_name`, `title`, `issue_date`, `qr_code`, `remarks`) VALUES
(1, 'AU-CERT-2026-0042', 3, 3, 4, 'Gurpreet Singh', 'Certificate of Merit - Virasat Punjab 2026', DATE_SUB(CURRENT_DATE, INTERVAL 9 DAY), 'AU-CERT-2026-0042', 'Outstanding Participation & Technical Production Assistance'),
(2, 'AU-CERT-2026-0089', 5, 4, 3, 'Navdeep Kaur', 'Certificate of Excellence - FinCon 2026', DATE_SUB(CURRENT_DATE, INTERVAL 21 DAY), 'AU-CERT-2026-0089', 'Top Performer in Algorithmic Portfolio Simulation');

-- 15. NOTIFICATIONS
INSERT INTO `notifications` (`id`, `user_id`, `title`, `message`, `link`, `is_read`) VALUES
(1, 3, 'Event Registration Confirmed!', 'Your seat for TechAkal 2026 Hackathon has been confirmed. Please check your schedule and details.', 'events/view.php?id=1', 0),
(2, 3, 'New Certificate Issued', 'Congratulations! Your certificate for Virasat Punjab 2026 is now available for download.', 'student/certificates.php', 0),
(3, 5, 'Membership Welcome', 'Welcome to the Commerce Guild & FinTech Club. Our weekly meet is this Tuesday at 3:30 PM.', 'clubs/view.php?id=3', 1);

-- 16. CLUB FEEDBACK
INSERT INTO `club_feedback` (`id`, `club_id`, `user_id`, `student_name`, `rating`, `review`, `created_at`) VALUES
(1, 1, 3, 'Gurpreet Singh', 5, 'CodeAkal has completely changed my engineering journey! The hands-on hackathons and senior guidance helped me crack multiple internships.', DATE_SUB(CURRENT_DATE, INTERVAL 12 DAY)),
(2, 1, 5, 'Navdeep Kaur', 5, 'Even as a commerce student, the web development bootcamp organized by CodeAkal was extremely beginner friendly and illuminating!', DATE_SUB(CURRENT_DATE, INTERVAL 8 DAY)),
(3, 4, 3, 'Gurpreet Singh', 5, 'Virasat Punjab was an unforgettable spectacle. The live music, stage production and energy of our traditional arts was world-class.', DATE_SUB(CURRENT_DATE, INTERVAL 5 DAY));
