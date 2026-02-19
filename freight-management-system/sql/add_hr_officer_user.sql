-- Add HR Officer User to HR1 System
-- This script adds a new HR Officer user to the hr1_users table
-- The user will be redirected to /subsystems/HR/hr_officer/dashboard.php after login

-- Password: password123 (hashed with PHP password_hash)
-- Username: hrofficer
-- Email: hrofficer@costacargo.com
-- Role: hr_officer

INSERT INTO hr1_users (
    username, 
    email, 
    password_hash, 
    role, 
    first_name, 
    last_name, 
    phone, 
    status, 
    created_at
) VALUES (
    'hrofficer',
    'hrofficer@costacargo.com',
    '$2y$10$YjM2Yk5VQm9uN1lSNThyQeoJfMBd2kXHZLvWJfvL5KnFZZ1x.XlDG', -- password: password123
    'hr_officer',
    'HR',
    'Officer',
    '+1-555-0101',
    'active',
    NOW()
) ON DUPLICATE KEY UPDATE status = 'active';

-- Verify the user was added
SELECT id, username, email, role, first_name, last_name, status FROM hr1_users WHERE username = 'hrofficer';

-- Additional HR Officer users (optional)
-- Uncomment to add more HR Officer users

-- INSERT INTO hr1_users (
--     username, 
--     email, 
--     password_hash, 
--     role, 
--     first_name, 
--     last_name, 
--     phone, 
--     status
-- ) VALUES (
--     'hrofficer2',
--     'hrofficer2@costacargo.com',
--     '$2y$10$YjM2Yk5VQm9uN1lSNThyQeoJfMBd2kXHZLvWJfvL5KnFZZ1x.XlDG', -- password: password123
--     'hr_officer',
--     'Jane',
--     'Doe',
--     '+1-555-0102',
--     'active'
-- );
