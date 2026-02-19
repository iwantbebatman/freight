<?php

require_once dirname(__DIR__) . DIRECTORY_SEPARATOR . 'subsystems' . DIRECTORY_SEPARATOR . 'HR' . DIRECTORY_SEPARATOR . 'config.php';
startHR1Session();

$error = '';
$success = '';


if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = $_POST['email'] ?? '';
    $password = $_POST['password'] ?? '';
    
    if (empty($email) || empty($password)) {
        $error = 'Please enter both email and password.';
    } else {
       
        try {
            $conn = getHR1DBConnection();
            
           
            if ($conn->connect_error) {
                $error = 'Database connection failed. Please contact administrator.';
            } else {
                $stmt = $conn->prepare("SELECT id, username, email, password_hash, role, first_name, last_name, status 
                                        FROM hr1_users 
                                        WHERE (username = ? OR email = ?) AND status = 'active'");
                
                if (!$stmt) {
                    $error = 'Database query error: ' . $conn->error;
                } else {
                    $stmt->bind_param("ss", $email, $email);
                    $stmt->execute();
                    $result = $stmt->get_result();
                    
                    if ($result->num_rows === 0) {
                        $error = 'Invalid email/username or password. User not found or inactive.';
                    } else {
                        $user = $result->fetch_assoc();
                        
                        
                        if (empty($user['password_hash'])) {
                            $error = 'User account error: No password hash found. Please contact administrator.';
                        } else {
                           
                            if (password_verify($password, $user['password_hash'])) {
                               
                                startHR1Session();
                                
                              
                                $_SESSION['hr1_user_id'] = $user['id'];
                                $_SESSION['hr1_user_role'] = $user['role'];
                                $_SESSION['hr1_username'] = $user['username'];
                                $_SESSION['hr1_email'] = $user['email'];
                                $_SESSION['hr1_name'] = trim($user['first_name'] . ' ' . $user['last_name']);
                                
                                
                                $redirectPath = '../subsystems/HR/modules/Dashboard/views/dashboard.php';
                                header("Location: " . $redirectPath);
                                exit();
                            } else {
                                $error = 'Invalid password. Please check your password and try again.';
                            }
                        }
                    }
                }
            }
        } catch (Exception $e) {
            $error = 'Login error: ' . $e->getMessage();
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Costa Cargo - Login</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700&display=swap" rel="stylesheet">
    <style>
        body {
            font-family: 'Inter', sans-serif;
        }
       
        .bg-costa-navy { background-color: #003366; }
        .text-costa-navy { color: #003366; }
        
       
        .dots-pattern {
            background-image: radial-gradient(#ffffff33 2px, transparent 2px);
            background-size: 20px 20px;
        }
    </style>
</head>
<body class="bg-gray-50 flex items-center justify-center min-h-screen">

    <div class="flex flex-col md:flex-row w-full h-screen shadow-2xl overflow-hidden">
        
        <div class="w-full md:w-1/2 bg-white flex flex-col justify-center items-center px-8 md:px-24">
            <div class="w-full max-w-md">
                <div class="flex flex-col items-center mb-8">
                    <div class="w-80 h-80 bg-gray-100 rounded-full flex items-center justify-center mb-4 overflow-hidden shadow-sm">
                        <?php 
                        $logoPath = dirname(__DIR__) . DIRECTORY_SEPARATOR . 'assets' . DIRECTORY_SEPARATOR . 'images' . DIRECTORY_SEPARATOR . 'logo' . DIRECTORY_SEPARATOR . 'logo.jpg';
                        $logoUrl = '../assets/images/logo/logo.jpg';
                        
                        if (file_exists($logoPath)): 
                        ?>
                            <img src="<?php echo htmlspecialchars($logoUrl); ?>" alt="Costa Cargo Logo" class="w-auto h-auto max-w-[100%] max-h-[100%] object-contain">
                        <?php else: ?>
                            <span class="text-gray-400 italic text-xs text-center px-4">[Your CostaCargo Logo Here]</span>
                        <?php endif; ?>
                    </div>
                    <h2 class="text-2xl font-bold text-costa-navy tracking-tight mt-2">Sign In</h2>
                </div>

                <?php if ($error): ?>
                    <div class="mb-4 bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded">
                        <?php echo htmlspecialchars($error); ?>
                    </div>
                <?php endif; ?>
                
                <?php if ($success): ?>
                    <div class="mb-4 bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded">
                        <?php echo htmlspecialchars($success); ?>
                    </div>
                <?php endif; ?>

                <form class="space-y-5" method="POST" action="">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1.5">Email or Username</label>
                        <input type="text" name="email" placeholder="Enter your email or username" required
                            value="<?php echo isset($_POST['email']) ? htmlspecialchars($_POST['email']) : ''; ?>"
                            class="w-full px-4 py-3 border border-gray-200 rounded-md focus:ring-2 focus:ring-blue-500 focus:border-blue-500 focus:outline-none transition-all placeholder-gray-300 text-gray-900">
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1.5">Password</label>
                        <input type="password" name="password" placeholder="Enter your password" required
                            class="w-full px-4 py-3 border border-gray-200 rounded-md focus:ring-2 focus:ring-blue-500 focus:border-blue-500 focus:outline-none transition-all placeholder-gray-300 text-gray-900">
                    </div>

                    <button type="submit" 
                        class="w-full bg-costa-navy hover:bg-[#002855] text-white font-semibold py-3 rounded-md transition-colors duration-200 shadow-md mt-6">
                        Sign In
                    </button>
                </form>

                <a href="../landing/index.php" 
                    class="text-center text-sm text-gray-600 hover:text-gray-900 mt-4 block">
                    ← Back to Home
                </a>
            </div>
        </div>

        <div class="hidden md:flex w-1/2 bg-costa-navy relative items-center px-16 overflow-hidden">
            <div class="absolute top-10 left-10 w-32 h-32 dots-pattern opacity-40"></div>
            
            <div class="absolute -top-20 -right-20 w-80 h-80 border-[40px] border-white/5 rounded-full"></div>
            <div class="absolute -top-10 -right-10 w-64 h-64 border-[30px] border-white/5 rounded-full"></div>

            <div class="relative z-10">
                <h1 class="text-white text-6xl font-bold leading-tight tracking-tight">
                    Freight<br>
                    Management<br>
                    System
                </h1>
            </div>

            <div class="absolute bottom-0 right-0 w-64 h-64 overflow-hidden">
                <div class="absolute bottom-[-20%] right-[-20%] w-full h-12 bg-white/10 rotate-45"></div>
                <div class="absolute bottom-[0%] right-[-10%] w-full h-12 bg-white/10 rotate-45"></div>
                <div class="absolute bottom-[20%] right-[0%] w-full h-12 bg-white/10 rotate-45"></div>
            </div>
        </div>
    </div>

</body>
</html>
