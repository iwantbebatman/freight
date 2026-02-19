-- HR1 Subsystem Database Structure
-- Users table for HR1 subsystem with role-based access

CREATE DATABASE IF NOT EXISTS hr1_subsystem;
USE hr1_subsystem;

-- Main users table for HR1 (no applicants - they don't have accounts)
CREATE TABLE IF NOT EXISTS hr1_users (
    id INT PRIMARY KEY AUTO_INCREMENT,
    username VARCHAR(100) UNIQUE NOT NULL,
    email VARCHAR(255) UNIQUE NOT NULL,
    password_hash VARCHAR(255) NOT NULL,
    role ENUM('employee', 'hr_officer', 'hr_manager', 'admin') NOT NULL,
    first_name VARCHAR(100),
    last_name VARCHAR(100),
    phone VARCHAR(20),
    status ENUM('active', 'inactive', 'pending') DEFAULT 'active',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    INDEX idx_role (role),
    INDEX idx_email (email)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Applicants table (external users - NO account needed, just form submissions)
CREATE TABLE IF NOT EXISTS applicants (
    id INT PRIMARY KEY AUTO_INCREMENT,
    first_name VARCHAR(100) NOT NULL,
    last_name VARCHAR(100) NOT NULL,
    email VARCHAR(255) NOT NULL,
    phone VARCHAR(20),
    resume_path VARCHAR(500),
    cover_letter TEXT,
    applied_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    INDEX idx_email (email)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Job Postings table
CREATE TABLE IF NOT EXISTS job_postings (
    id INT PRIMARY KEY AUTO_INCREMENT,
    job_title VARCHAR(255) NOT NULL,
    job_code VARCHAR(50) UNIQUE,
    department VARCHAR(100),
    description TEXT,
    requirements TEXT,
    location VARCHAR(255),
    employment_type ENUM('full-time', 'part-time', 'contract', 'temporary') DEFAULT 'full-time',
    salary_range VARCHAR(100),
    status ENUM('draft', 'active', 'closed', 'filled') DEFAULT 'draft',
    posted_by INT,
    posted_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    deadline DATE,
    FOREIGN KEY (posted_by) REFERENCES hr1_users(id) ON DELETE SET NULL,
    INDEX idx_status (status),
    INDEX idx_deadline (deadline)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Job Applications (applicant applies to job posting - NO login required)
CREATE TABLE IF NOT EXISTS job_applications (
    id INT PRIMARY KEY AUTO_INCREMENT,
    applicant_id INT NOT NULL,
    job_posting_id INT NOT NULL,
    application_status ENUM('pending', 'screening', 'hr_officer_approved', 'hr_manager_approved', 'rejected', 'hired') DEFAULT 'pending',
    applied_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    screened_by INT,
    screened_at TIMESTAMP NULL,
    hr_manager_reviewed_by INT,
    hr_manager_reviewed_at TIMESTAMP NULL,
    notes TEXT,
    FOREIGN KEY (applicant_id) REFERENCES applicants(id) ON DELETE CASCADE,
    FOREIGN KEY (job_posting_id) REFERENCES job_postings(id) ON DELETE CASCADE,
    FOREIGN KEY (screened_by) REFERENCES hr1_users(id) ON DELETE SET NULL,
    FOREIGN KEY (hr_manager_reviewed_by) REFERENCES hr1_users(id) ON DELETE SET NULL,
    UNIQUE KEY unique_application (applicant_id, job_posting_id),
    INDEX idx_status (application_status)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Employees table
CREATE TABLE IF NOT EXISTS employees (
    id INT PRIMARY KEY AUTO_INCREMENT,
    user_id INT NOT NULL,
    employee_id VARCHAR(50) UNIQUE,
    department VARCHAR(100),
    position VARCHAR(100),
    hire_date DATE,
    employment_status ENUM('active', 'on_leave', 'terminated', 'resigned') DEFAULT 'active',
    FOREIGN KEY (user_id) REFERENCES hr1_users(id) ON DELETE CASCADE,
    INDEX idx_employee_id (employee_id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Performance Evaluations
CREATE TABLE IF NOT EXISTS performance_evaluations (
    id INT PRIMARY KEY AUTO_INCREMENT,
    employee_id INT NOT NULL,
    evaluated_by INT,
    evaluation_period VARCHAR(50),
    evaluation_date DATE,
    overall_rating DECIMAL(3,2),
    comments TEXT,
    goals TEXT,
    status ENUM('draft', 'submitted', 'reviewed', 'approved') DEFAULT 'draft',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (employee_id) REFERENCES employees(id) ON DELETE CASCADE,
    FOREIGN KEY (evaluated_by) REFERENCES hr1_users(id) ON DELETE SET NULL,
    INDEX idx_employee (employee_id),
    INDEX idx_status (status)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Social Recognitions / Rewards
CREATE TABLE IF NOT EXISTS recognitions (
    id INT PRIMARY KEY AUTO_INCREMENT,
    employee_id INT NOT NULL,
    recognition_type ENUM('award', 'achievement', 'milestone', 'appreciation') NOT NULL,
    title VARCHAR(255) NOT NULL,
    description TEXT,
    awarded_by INT,
    awarded_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    is_public BOOLEAN DEFAULT TRUE,
    FOREIGN KEY (employee_id) REFERENCES employees(id) ON DELETE CASCADE,
    FOREIGN KEY (awarded_by) REFERENCES hr1_users(id) ON DELETE SET NULL,
    INDEX idx_employee (employee_id),
    INDEX idx_type (recognition_type)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Staff Requests (HR Officer requests new staff)
CREATE TABLE IF NOT EXISTS staff_requests (
    id INT PRIMARY KEY AUTO_INCREMENT,
    requested_by INT NOT NULL,
    position_title VARCHAR(255) NOT NULL,
    department VARCHAR(100),
    quantity INT DEFAULT 1,
    job_description TEXT,
    requirements TEXT,
    priority ENUM('low', 'medium', 'high', 'urgent') DEFAULT 'medium',
    status ENUM('pending', 'approved', 'rejected', 'in_progress', 'filled') DEFAULT 'pending',
    requested_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    approved_by INT,
    approved_at TIMESTAMP NULL,
    FOREIGN KEY (requested_by) REFERENCES hr1_users(id) ON DELETE CASCADE,
    FOREIGN KEY (approved_by) REFERENCES hr1_users(id) ON DELETE SET NULL,
    INDEX idx_status (status),
    INDEX idx_priority (priority)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Interview Schedules
CREATE TABLE IF NOT EXISTS interview_schedules (
    id INT PRIMARY KEY AUTO_INCREMENT,
    application_id INT NOT NULL,
    scheduled_by INT,
    interview_date DATETIME NOT NULL,
    interview_type ENUM('phone', 'video', 'in-person', 'panel') DEFAULT 'in-person',
    location VARCHAR(255),
    interviewer_notes TEXT,
    status ENUM('scheduled', 'completed', 'cancelled', 'rescheduled') DEFAULT 'scheduled',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (application_id) REFERENCES job_applications(id) ON DELETE CASCADE,
    FOREIGN KEY (scheduled_by) REFERENCES hr1_users(id) ON DELETE SET NULL,
    INDEX idx_date (interview_date),
    INDEX idx_status (status)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Screening Notes (HR Officer screening applicants)
CREATE TABLE IF NOT EXISTS screening_notes (
    id INT PRIMARY KEY AUTO_INCREMENT,
    application_id INT NOT NULL,
    screened_by INT,
    screening_date TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    qualification_score INT,
    notes TEXT,
    recommendation ENUM('proceed', 'reject', 'hold') DEFAULT 'hold',
    FOREIGN KEY (application_id) REFERENCES job_applications(id) ON DELETE CASCADE,
    FOREIGN KEY (screened_by) REFERENCES hr1_users(id) ON DELETE SET NULL,
    INDEX idx_application (application_id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
