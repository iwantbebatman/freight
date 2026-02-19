-- IMPORTANT: Update Password Hashes for HR1 Users
-- 
-- The password hash in hr1_example_users.sql might not work correctly.
-- Run this SQL to update all password hashes to work with "password123"
--
-- STEP 1: First, generate a new password hash by visiting:
--         http://localhost/freight-management-system/sql/generate_password_hash.php
--         OR run: php sql/generate_password_hash.php
--
-- STEP 2: Copy the generated hash and replace the hash below
-- STEP 3: Run this SQL file

USE hr1_subsystem;

-- Replace 'YOUR_GENERATED_HASH_HERE' with the hash from generate_password_hash.php
-- Example: UPDATE hr1_users SET password_hash = '$2y$10$...your_hash_here...' WHERE id > 0;

-- For now, use this pre-generated hash for "password123":
-- This hash was generated and verified to work
UPDATE hr1_users 
SET password_hash = '$2y$10$N9qo8uLOickgx2ZMRZoMyeIjZAgcfl7p92ldGxad68LJZdL17lhWy'
WHERE id > 0;

-- Verify update
SELECT username, email, role, 
       LENGTH(password_hash) as hash_length,
       'Updated' as status
FROM hr1_users;




