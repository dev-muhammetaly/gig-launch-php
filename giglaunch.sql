-- ============================================================
-- GigLaunch Database Setup Script
-- Run this in phpMyAdmin or MySQL CLI
-- ============================================================

CREATE DATABASE IF NOT EXISTS giglaunch CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE giglaunch;

-- ============================================================
-- USERS TABLE
-- ============================================================
CREATE TABLE IF NOT EXISTS users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    email VARCHAR(150) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    role ENUM('worker', 'employer', 'admin') NOT NULL DEFAULT 'worker',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- ============================================================
-- JOBS TABLE
-- ============================================================
CREATE TABLE IF NOT EXISTS jobs (
    id INT AUTO_INCREMENT PRIMARY KEY,
    title VARCHAR(200) NOT NULL,
    description TEXT NOT NULL,
    location VARCHAR(150) NOT NULL,
    salary DECIMAL(10,2) NOT NULL DEFAULT 0.00,
    employer_id INT NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (employer_id) REFERENCES users(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- ============================================================
-- APPLICATIONS TABLE
-- ============================================================
CREATE TABLE IF NOT EXISTS applications (
    id INT AUTO_INCREMENT PRIMARY KEY,
    job_id INT NOT NULL,
    worker_id INT NOT NULL,
    message TEXT,
    status ENUM('pending', 'reviewed', 'accepted', 'rejected') NOT NULL DEFAULT 'pending',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (job_id) REFERENCES jobs(id) ON DELETE CASCADE,
    FOREIGN KEY (worker_id) REFERENCES users(id) ON DELETE CASCADE,
    UNIQUE KEY unique_application (job_id, worker_id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- ============================================================
-- DEFAULT ADMIN ACCOUNT
-- Password: admin123  (change after setup!)
-- ============================================================
INSERT INTO users (name, email, password, role) VALUES
('Admin', 'admin@giglaunch.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'admin');

-- ============================================================
-- SAMPLE DATA
-- ============================================================
INSERT INTO users (name, email, password, role) VALUES
('Jane Employer', 'employer@demo.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'employer'),
('John Worker', 'worker@demo.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'worker');

INSERT INTO jobs (title, description, location, salary, employer_id) VALUES
('Full-Stack Web Developer', 'We are looking for an experienced full-stack developer proficient in PHP and JavaScript. You will design and implement scalable web applications and work closely with our product team.', 'Kuala Lumpur, MY', 8500.00, 2),
('UI/UX Designer', 'Seeking a creative UI/UX Designer to craft beautiful and intuitive digital experiences. Must have a strong portfolio and proficiency in Figma.', 'Remote', 6000.00, 2),
('Digital Marketing Specialist', 'Manage our online marketing campaigns, SEO, and social media presence. Proven experience in Google Ads and Meta Ads required.', 'Petaling Jaya, MY', 5500.00, 2),
('Data Analyst', 'Analyse business data to generate actionable insights. Proficiency in SQL, Python, and Power BI is essential.', 'Shah Alam, MY', 7000.00, 2);
