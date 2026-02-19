-- HR1 Example Users
-- Insert example users for each role in the HR1 subsystem
-- Default password for all users: password123 (change after first login)

USE hr1_subsystem;

-- Note: Passwords are hashed using PHP password_hash() function
-- Default password: "password123"
-- To generate new password hash, use: password_hash('your_password', PASSWORD_DEFAULT)

-- Employee Users
INSERT INTO hr1_users (username, email, password_hash, role, first_name, last_name, phone, status) VALUES
('employee1', 'employee1@costacargo.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'employee', 'Juan', 'Dela Cruz', '09123456789', 'active'),
('employee2', 'employee2@costacargo.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'employee', 'Maria', 'Santos', '09123456790', 'active'),
('employee3', 'employee3@costacargo.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'employee', 'Pedro', 'Garcia', '09123456791', 'active');

-- HR Officer Users
INSERT INTO hr1_users (username, email, password_hash, role, first_name, last_name, phone, status) VALUES
('hrofficer1', 'hrofficer1@costacargo.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'hr_officer', 'Ana', 'Reyes', '09123456792', 'active'),
('hrofficer2', 'hrofficer2@costacargo.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'hr_officer', 'Carlos', 'Lopez', '09123456793', 'active');

-- HR Manager Users
INSERT INTO hr1_users (username, email, password_hash, role, first_name, last_name, phone, status) VALUES
('hrmanager1', 'hrmanager1@costacargo.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'hr_manager', 'Roberto', 'Fernandez', '09123456794', 'active'),
('hrmanager2', 'hrmanager2@costacargo.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'hr_manager', 'Lisa', 'Torres', '09123456795', 'active');

-- System Admin Users
INSERT INTO hr1_users (username, email, password_hash, role, first_name, last_name, phone, status) VALUES
('admin1', 'admin1@costacargo.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'admin', 'Admin', 'User', '09123456796', 'active'),
('admin2', 'admin2@costacargo.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'admin', 'System', 'Administrator', '09123456797', 'active');

-- Create Employee Records for Employee Users
INSERT INTO employees (user_id, employee_id, department, position, hire_date, employment_status) VALUES
((SELECT id FROM hr1_users WHERE username = 'employee1'), 'EMP001', 'Operations', 'Truck Driver', '2023-01-15', 'active'),
((SELECT id FROM hr1_users WHERE username = 'employee2'), 'EMP002', 'Logistics', 'Warehouse Staff', '2023-03-20', 'active'),
((SELECT id FROM hr1_users WHERE username = 'employee3'), 'EMP003', 'Operations', 'Forklift Operator', '2023-05-10', 'active');

-- Create Sample Job Postings (posted by HR Officer)
INSERT INTO job_postings (job_title, job_code, department, description, requirements, location, employment_type, salary_range, status, posted_by, posted_at, deadline) VALUES
('Truck Driver', 'JD-TD-001', 'Operations', 'We are looking for experienced truck drivers to join our logistics team. Responsibilities include safe transportation of cargo, maintaining vehicle condition, and following delivery schedules.', 
'Valid professional driver\'s license, minimum 3 years experience, good driving record, physical fitness certificate', 
'Manila', 'full-time', '₱25,000 - ₱35,000', 'active', 
(SELECT id FROM hr1_users WHERE username = 'hrofficer1'), NOW(), DATE_ADD(NOW(), INTERVAL 30 DAY)),

('Warehouse Staff', 'JD-WS-002', 'Logistics', 'Warehouse staff needed for inventory management, loading/unloading, and maintaining warehouse organization.', 
'High school diploma, physical fitness, attention to detail, basic computer skills', 
'Quezon City', 'full-time', '₱18,000 - ₱22,000', 'active', 
(SELECT id FROM hr1_users WHERE username = 'hrofficer1'), NOW(), DATE_ADD(NOW(), INTERVAL 30 DAY)),

('Forklift Operator', 'JD-FO-003', 'Operations', 'Experienced forklift operator needed for warehouse operations. Must be certified and have experience in cargo handling.', 
'Forklift certification, minimum 2 years experience, safety training certificate', 
'Caloocan', 'full-time', '₱20,000 - ₱25,000', 'active', 
(SELECT id FROM hr1_users WHERE username = 'hrofficer1'), NOW(), DATE_ADD(NOW(), INTERVAL 30 DAY)),

('Logistics Coordinator', 'JD-LC-004', 'Logistics', 'Coordinate shipping schedules, manage documentation, and communicate with clients and drivers.', 
'Bachelor\'s degree in Logistics or related field, 2 years experience, excellent communication skills', 
'Makati', 'full-time', '₱30,000 - ₱40,000', 'active', 
(SELECT id FROM hr1_users WHERE username = 'hrofficer1'), NOW(), DATE_ADD(NOW(), INTERVAL 30 DAY));

-- Create Sample Applicants (External - No Account)
INSERT INTO applicants (first_name, last_name, email, phone, cover_letter) VALUES
('John', 'Smith', 'john.smith@email.com', '09111111111', 'I am interested in the Truck Driver position. I have 5 years of experience in cargo transportation.'),
('Jane', 'Doe', 'jane.doe@email.com', '09111111112', 'I would like to apply for the Warehouse Staff position. I have experience in inventory management.'),
('Michael', 'Johnson', 'michael.j@email.com', '09111111113', 'I am applying for the Forklift Operator position. I am certified and have 3 years of experience.'),
('Sarah', 'Williams', 'sarah.w@email.com', '09111111114', 'I am interested in the Logistics Coordinator role. I have a degree in Logistics and relevant experience.');

-- Create Sample Job Applications (from external applicants)
INSERT INTO job_applications (applicant_id, job_posting_id, application_status, applied_at) VALUES
((SELECT id FROM applicants WHERE email = 'john.smith@email.com'), 
 (SELECT id FROM job_postings WHERE job_code = 'JD-TD-001'), 'pending', NOW()),

((SELECT id FROM applicants WHERE email = 'jane.doe@email.com'), 
 (SELECT id FROM job_postings WHERE job_code = 'JD-WS-002'), 'pending', NOW()),

((SELECT id FROM applicants WHERE email = 'michael.j@email.com'), 
 (SELECT id FROM job_postings WHERE job_code = 'JD-FO-003'), 'pending', NOW()),

((SELECT id FROM applicants WHERE email = 'sarah.w@email.com'), 
 (SELECT id FROM job_postings WHERE job_code = 'JD-LC-004'), 'pending', NOW());

-- Create Sample Performance Evaluations
INSERT INTO performance_evaluations (employee_id, evaluated_by, evaluation_period, evaluation_date, overall_rating, comments, goals, status) VALUES
((SELECT id FROM employees WHERE employee_id = 'EMP001'), 
 (SELECT id FROM hr1_users WHERE username = 'hrofficer1'), 
 'Q4 2024', '2024-12-15', 4.5, 
 'Excellent performance. Always on time and maintains good safety record.', 
 'Continue maintaining safety standards, complete additional training courses', 
 'approved'),

((SELECT id FROM employees WHERE employee_id = 'EMP002'), 
 (SELECT id FROM hr1_users WHERE username = 'hrofficer1'), 
 'Q4 2024', '2024-12-15', 4.2, 
 'Good work performance. Shows initiative in warehouse organization.', 
 'Improve inventory accuracy, lead team training sessions', 
 'approved');

-- Create Sample Recognitions
INSERT INTO recognitions (employee_id, recognition_type, title, description, awarded_by, awarded_at, is_public) VALUES
((SELECT id FROM employees WHERE employee_id = 'EMP001'), 
 'award', 'Employee of the Month', 
 'Outstanding performance in cargo delivery with zero accidents for 6 consecutive months.', 
 (SELECT id FROM hr1_users WHERE username = 'hrofficer1'), 
 DATE_SUB(NOW(), INTERVAL 15 DAY), TRUE),

((SELECT id FROM employees WHERE employee_id = 'EMP002'), 
 'achievement', 'Perfect Attendance', 
 'Perfect attendance record for the entire year 2024.', 
 (SELECT id FROM hr1_users WHERE username = 'hrofficer1'), 
 DATE_SUB(NOW(), INTERVAL 10 DAY), TRUE);

-- Create Sample Staff Request
INSERT INTO staff_requests (requested_by, position_title, department, quantity, job_description, requirements, priority, status, requested_at) VALUES
((SELECT id FROM hr1_users WHERE username = 'hrofficer1'), 
 'Truck Driver', 'Operations', 10, 
 'Need 10 new truck drivers to support expanding delivery routes. Drivers will handle long-distance cargo transportation.', 
 'Valid professional driver\'s license, minimum 3 years experience, clean driving record', 
 'high', 'pending', NOW());

-- Display Summary
SELECT 'Example users created successfully!' AS message;
SELECT role, COUNT(*) as count FROM hr1_users GROUP BY role;
SELECT 'Total Users: ' || COUNT(*) as total_users FROM hr1_users;
SELECT 'Total Job Postings: ' || COUNT(*) as total_jobs FROM job_postings;
SELECT 'Total Applications: ' || COUNT(*) as total_applications FROM job_applications;




