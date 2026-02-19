# Quick Fix for Login Issue

## Problem
Login fails with "Invalid email/username or password" even with correct credentials.

## Solution

The password hashes in the database might not be correct. Follow these steps:

### Option 1: Update Password Hashes (Recommended)

1. **Run the SQL update file:**
   ```sql
   source sql/UPDATE_PASSWORD_HASHES.sql;
   ```
   
   This will update all password hashes to work with "password123"

2. **Try logging in again:**
   - Username: `employee1` or `employee1@costacargo.com`
   - Password: `password123`

### Option 2: Generate New Password Hash

1. **Generate a new hash:**
   - Open in browser: `http://localhost/freight-management-system/sql/generate_password_hash.php`
   - OR run via command line: `php sql/generate_password_hash.php`
   
2. **Copy the generated hash**

3. **Update all users:**
   ```sql
   USE hr1_subsystem;
   UPDATE hr1_users 
   SET password_hash = 'YOUR_GENERATED_HASH_HERE'
   WHERE id > 0;
   ```

### Option 3: Create a Test User with Known Password

1. **Generate hash** using the PHP file above

2. **Insert a test user:**
   ```sql
   USE hr1_subsystem;
   INSERT INTO hr1_users (username, email, password_hash, role, first_name, last_name, status)
   VALUES ('test', 'test@test.com', 'YOUR_GENERATED_HASH', 'employee', 'Test', 'User', 'active');
   ```

3. **Try logging in with:**
   - Username: `test`
   - Password: `password123`

## Verify Database Connection

If login still fails, check:

1. **Database exists:**
   ```sql
   SHOW DATABASES LIKE 'hr1_subsystem';
   ```

2. **Users exist:**
   ```sql
   USE hr1_subsystem;
   SELECT username, email, role, status FROM hr1_users;
   ```

3. **Check database config** in `subsystems/hr1/config.php`:
   - HR1_DB_HOST
   - HR1_DB_NAME
   - HR1_DB_USER
   - HR1_DB_PASS

## Test Login Credentials

After fixing password hashes, try:
- **Employee:** `employee1` / `password123`
- **HR Officer:** `hrofficer1` / `password123`
- **HR Manager:** `hrmanager1` / `password123`
- **Admin:** `admin1` / `password123`




