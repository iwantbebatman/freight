<?php

session_start();


?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Costa Cargo | Logistics Solutions</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Inter:wght@300;400;600;700&display=swap');
        body { font-family: 'Inter', sans-serif; }
        .hero-bg {
            background: linear-gradient(rgba(0, 43, 91, 0.4), rgba(0, 43, 91, 0.4)),
                        url('https://images.unsplash.com/photo-1506704906740-c44001d3075d?auto=format&fit=crop&q=80&w=2000');
            background-size: cover;
            background-position: center;
        }
    </style>
</head>
<body class="bg-gray-50">

    <nav class="bg-[#002B5B] text-white px-8 py-4 flex justify-between items-center sticky top-0 z-50">
        <div class="flex items-center gap-2">
            <div class="w-10 h-10 bg-white rounded-full flex items-center justify-center text-[#002B5B] font-bold">CC</div>
            <span class="font-bold text-xl tracking-tight">COSTA <span class="text-cyan-400">CARGO</span></span>
        </div>
        <div class="hidden md:flex gap-8 text-sm font-semibold uppercase tracking-wider items-center">
            <a href="#home" class="hover:text-cyan-400">Home</a>
            <a href="#about" class="hover:text-cyan-400">About</a>
            <a href="#services" class="hover:text-cyan-400">Services</a>
            <a href="careers.php" class="hover:text-cyan-400">Careers</a>
            <a href="#contact" class="hover:text-cyan-400">Contact</a>
            <a href="../central_login/login.php" class="bg-cyan-400 text-[#002B5B] px-6 py-2 rounded-lg font-bold hover:bg-cyan-300 transition">Login</a>
        </div>
    </nav>

    <section class="hero-bg h-[500px] flex flex-col justify-center items-center text-white px-4 relative">
        <h1 class="text-3xl md:text-5xl font-bold text-center mb-4">When your cargo matters,<br>Costacargo delivers.</h1>

        <div class="absolute -bottom-16 w-full max-w-4xl bg-white rounded-lg shadow-xl overflow-hidden text-gray-800">
            <div class="flex border-b">
                <button class="flex-1 py-3 bg-gray-50 border-b-2 border-[#002B5B] font-bold text-[#002B5B]">
                    <i class="fas fa-crosshairs mr-2"></i> Tracking
                </button>
                <button class="flex-1 py-3 text-gray-500 hover:bg-gray-50">
                    <i class="fas fa-calendar-alt mr-2"></i> Schedules
                </button>
            </div>
            <div class="p-6 flex gap-4">
                <input type="text" placeholder="Container number or parcel ID" class="flex-1 border rounded px-4 py-2 focus:outline-none focus:ring-2 focus:ring-cyan-400">
                <button class="bg-[#002B5B] text-white px-8 py-2 rounded font-bold hover:bg-blue-900 transition">Track <i class="fas fa-arrow-right ml-2"></i></button>
            </div>
        </div>
    </section>

    <section class="bg-[#002B5B] pt-24 pb-12 text-white">
        <div class="max-w-6xl mx-auto grid grid-cols-1 md:grid-cols-3 gap-8 text-center">
            <div class="flex flex-col items-center">
                <i class="fas fa-clock text-cyan-400 text-2xl mb-2"></i>
                <p class="font-semibold">On-Time Guaranteed Delivery</p>
            </div>
            <div class="flex flex-col items-center">
                <i class="fas fa-shield-alt text-cyan-400 text-2xl mb-2"></i>
                <p class="font-semibold">Secure Cargo Handling</p>
            </div>
            <div class="flex flex-col items-center">
                <i class="fas fa-shipping-fast text-cyan-400 text-2xl mb-2"></i>
                <p class="font-semibold">Fast & Reliable Shipping</p>
            </div>
        </div>
    </section>

    <section class="max-w-6xl mx-auto py-20 px-4 grid md:grid-cols-2 gap-12 items-center">
        <div>
            <img src="https://illustrations.popsy.co/blue/logistics-delivery.svg" alt="About Illustration" class="w-full h-auto">
        </div>
        <div>
            <h2 class="text-4xl font-bold text-gray-800 mb-6">About Us</h2>
            <p class="text-gray-600 mb-8 leading-relaxed">
                Lorem ipsum dolor sit amet, consectetur adipiscing elit. Sed do eiusmod tempor incididunt ut labore et dolore magna aliqua. Ut enim ad minim veniam, quis nostrud exercitation ullamco laboris nisi ut aliquip ex ea commodo consequat.
            </p>
            <button class="border-2 border-gray-300 px-8 py-2 font-bold hover:bg-gray-100 transition">Learn More</button>
        </div>
    </section>

    <section class="bg-gray-100 py-20 px-4">
        <div class="max-w-6xl mx-auto">
            <h2 class="text-4xl font-bold text-gray-800 mb-2">Services</h2>
            <p class="text-gray-500 mb-12">Business Scope</p>

            <div class="grid md:grid-cols-3 gap-8">
                <div class="bg-white p-8 rounded-xl shadow-sm text-center hover:shadow-md transition">
                    <img src="https://illustrations.popsy.co/blue/paper-plane.svg" class="h-32 mx-auto mb-6">
                    <h3 class="font-bold text-xl mb-4">Air Transport</h3>
                    <button class="bg-cyan-400 text-white px-6 py-2 rounded-lg font-bold">Learn More</button>
                </div>
                <div class="bg-white p-8 rounded-xl shadow-sm text-center hover:shadow-md transition">
                    <img src="https://illustrations.popsy.co/blue/creative-work.svg" class="h-32 mx-auto mb-6">
                    <h3 class="font-bold text-xl mb-4">Water Transport</h3>
                    <button class="border border-gray-300 px-6 py-2 rounded-lg font-bold">Learn More</button>
                </div>
                <div class="bg-white p-8 rounded-xl shadow-sm text-center hover:shadow-md transition">
                    <img src="https://illustrations.popsy.co/blue/home-delivery.svg" class="h-32 mx-auto mb-6">
                    <h3 class="font-bold text-xl mb-4">Land Transport</h3>
                    <button class="border border-gray-300 px-6 py-2 rounded-lg font-bold">Learn More</button>
                </div>
            </div>
        </div>
    </section>

   
    <section id="careers" class="py-20 px-4 bg-white">
        <div class="max-w-6xl mx-auto">
            <div class="text-center mb-12">
                <h2 class="text-4xl font-bold text-gray-800 mb-4">Join Our Team</h2>
                <p class="text-gray-600 text-lg mb-8">Be part of a dynamic team that delivers excellence in logistics</p>
                <a href="careers.php" class="bg-[#002B5B] text-white px-8 py-3 rounded-lg font-bold hover:bg-blue-900 transition inline-flex items-center">
                    <i class="fas fa-briefcase mr-2"></i>View All Careers
                </a>
            </div>

           
            <div id="careers-list" class="grid md:grid-cols-2 lg:grid-cols-3 gap-6">

            </div>

            
            <div id="careers-loading" class="text-center py-12">
                <div class="loading-spinner mx-auto mb-4"></div>
                <p class="text-gray-600">Loading career opportunities...</p>
            </div>

            
            <div id="careers-empty" class="hidden text-center py-12">
                <i class="fas fa-briefcase text-4xl text-gray-400 mb-4"></i>
                <h3 class="text-lg font-medium text-gray-900 mb-2">No Current Openings</h3>
                <p class="text-gray-500">Check back later for new opportunities.</p>
            </div>
        </div>
    </section>

    <section class="bg-[#002B5B] py-20 px-4 relative overflow-hidden">
        <div class="absolute top-0 left-0 w-64 h-64 bg-blue-900 rounded-full -translate-x-1/2 -translate-y-1/2 opacity-20"></div>

        <div class="max-w-6xl mx-auto grid md:grid-cols-2 gap-12 relative z-10">
            <div>
                <h2 class="text-3xl font-bold text-white mb-8">Inquiries</h2>
                <form class="space-y-4">
                    <div class="grid grid-cols-2 gap-4">
                        <input type="text" placeholder="Name *" class="p-3 rounded bg-white w-full">
                        <input type="email" placeholder="Email *" class="p-3 rounded bg-white w-full">
                    </div>
                    <textarea placeholder="Message..." class="p-3 rounded bg-white w-full h-32"></textarea>
                    <button class="w-full bg-cyan-400 text-[#002B5B] font-bold py-3 rounded hover:bg-cyan-300 transition">Send</button>
                </form>
            </div>

            <div class="bg-gray-100 rounded-lg p-8">
                <div class="flex items-center gap-3 mb-6">
                    <i class="fas fa-question-circle text-2xl text-gray-700"></i>
                    <h3 class="font-bold text-xl">Frequently Asked Questions</h3>
                </div>
                <ul class="space-y-4 text-gray-600">
                    <li class="border-b pb-2">Lorem ipsum dolor sit amet, adipiscing elit?</li>
                    <li class="border-b pb-2">Lorem ipsum dolor sit amet, adipiscing elit?</li>
                    <li class="border-b pb-2">Lorem ipsum dolor sit amet, adipiscing elit?</li>
                    <li class="pb-2">Lorem ipsum dolor sit amet, adipiscing elit?</li>
                </ul>
            </div>
        </div>
    </section>

    <footer class="py-16 px-4">
        <h2 class="text-center text-3xl font-bold mb-12">Contacts Us</h2>
        <div class="max-w-4xl mx-auto grid md:grid-cols-2 gap-8">
            <div class="flex items-start gap-4 p-6 bg-white shadow-sm border rounded">
                <div class="text-2xl text-gray-700"><i class="fas fa-user-headset"></i></div>
                <div>
                    <h4 class="font-bold uppercase text-sm">Customer Service</h4>
                    <p class="text-gray-500">cs@costacargo.com</p>
                </div>
            </div>
            <div class="flex items-start gap-4 p-6 bg-white shadow-sm border rounded">
                <div class="text-2xl text-gray-700"><i class="fas fa-globe"></i></div>
                <div>
                    <h4 class="font-bold uppercase text-sm">International Logistics</h4>
                    <p class="text-gray-500">global@costacargo.com</p>
                </div>
            </div>
        </div>
    </footer>

</body>
</html>
