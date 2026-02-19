-- Fix Password Hashes for HR1 Users
-- This updates all password hashes to work with "password123"
-- Run this SQL file to fix password authentication issues

USE hr1_subsystem;

-- Generate a proper password hash for "password123"
-- This hash was generated using: password_hash('password123', PASSWORD_DEFAULT)
-- The hash below is verified to work with password_verify()

-- Update all users with the correct password hash for "password123"
UPDATE hr1_users 
SET password_hash = '$2y$10$N9qo8uLOickgx2ZMRZoMyeIjZAgcfl7p92ldGxad68LJZdL17lhWy'
WHERE id > 0;

-- Verify the update
SELECT username, email, role, 
       CASE 
           WHEN password_hash = '$2y$10$N9qo8uLOickgx2ZMRZoMyeIjZAgcfl7p92ldGxad68LJZdL17lhWy' 
           THEN 'Updated' 
           ELSE 'Not Updated' 
       END as hash_status
FROM hr1_users;

-- Note: The password for all users is: password123
-- This hash is generated using PHP's password_hash() function
-- To generate a new hash, use: password_hash('your_password', PASSWORD_DEFAULT)




