# HR1 Example Users Setup Guide

## Quick Start

1. **Create Database Structure**
   ```sql
   source sql/hr1_users.sql;
   ```

2. **Insert Example Users**
   ```sql
   source sql/hr1_example_users.sql;
   ```

## Default Login Credentials

All example users have the same default password: **`password123`**

### Employee Users
- **Username:** `employee1` | **Email:** employee1@costacargo.com
- **Username:** `employee2` | **Email:** employee2@costacargo.com
- **Username:** `employee3` | **Email:** employee3@costacargo.com

### HR Officer Users
- **Username:** `hrofficer1` | **Email:** hrofficer1@costacargo.com
- **Username:** `hrofficer2` | **Email:** hrofficer2@costacargo.com

### HR Manager Users
- **Username:** `hrmanager1` | **Email:** hrmanager1@costacargo.com
- **Username:** `hrmanager2` | **Email:** hrmanager2@costacargo.com

### System Admin Users
- **Username:** `admin1` | **Email:** admin1@costacargo.com
- **Username:** `admin2` | **Email:** admin2@costacargo.com

## What's Included

The example users SQL file includes:

1. **Users** - 10 example users across all roles
2. **Employee Records** - 3 employee records linked to employee users
3. **Job Postings** - 4 sample job postings
4. **Applicants** - 4 external applicants (no accounts)
5. **Job Applications** - 4 applications from external applicants
6. **Performance Evaluations** - 2 sample evaluations
7. **Recognitions** - 2 sample recognitions/awards
8. **Staff Request** - 1 sample staff request

## Generating New Password Hashes

If you need to create users with different passwords:

1. **Using PHP Helper:**
   ```bash
   php sql/hr1_password_helper.php
   ```

2. **Or in PHP code:**
   ```php
   $password = 'your_password';
   $hash = password_hash($password, PASSWORD_DEFAULT);
   echo $hash;
   ```

3. **Then use the hash in SQL:**
   ```sql
   INSERT INTO hr1_users (username, email, password_hash, role, first_name, last_name, status)
   VALUES ('newuser', 'newuser@email.com', '$2y$10$...your_hash_here...', 'employee', 'First', 'Last', 'active');
   ```

## Testing the System

After inserting the example users:

1. **Login as Employee:**
   - Go to: `central_login/login.php`
   - Username: `employee1`
   - Password: `password123`
   - Should redirect to: `subsystems/hr1/employee/dashboard.php`

2. **Login as HR Officer:**
   - Username: `hrofficer1`
   - Password: `password123`
   - Should redirect to: `subsystems/hr1/hr_officer/dashboard.php`

3. **Login as HR Manager:**
   - Username: `hrmanager1`
   - Password: `password123`
   - Should redirect to: `subsystems/hr1/hr_manager/dashboard.php`

4. **Login as Admin:**
   - Username: `admin1`
   - Password: `password123`
   - Should redirect to: `subsystems/hr1/admin/dashboard.php`

## Security Note

⚠️ **IMPORTANT:** Change all default passwords after first login in a production environment!

The default password `password123` is only for development/testing purposes.

## Sample Data Overview

- **3 Employees** with employee records
- **2 HR Officers** for screening and job posting
- **2 HR Managers** for final approval
- **2 System Admins** for system management
- **4 Job Postings** (Truck Driver, Warehouse Staff, Forklift Operator, Logistics Coordinator)
- **4 External Applicants** (no accounts, just form submissions)
- **4 Job Applications** in pending status
- **2 Performance Evaluations** (approved)
- **2 Recognitions/Awards** (public)
- **1 Staff Request** (pending)

## Troubleshooting

If you encounter issues:

1. **Check database connection** in `subsystems/hr1/config.php`
2. **Verify database exists:** `SHOW DATABASES LIKE 'hr1_subsystem';`
3. **Check tables exist:** `USE hr1_subsystem; SHOW TABLES;`
4. **Verify users were inserted:** `SELECT username, role FROM hr1_users;`




