<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Guia Nalzaro Dental Clinic</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        :root {
            --primary: #38bdf8;
            --primary-dark: #0ea5e9;
            --secondary: #f0f9ff;
            --accent: #fb923c;
        }

        html {
            scroll-behavior: smooth;
        }

        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            overflow-x: hidden;
        }

        .nav-link {
            position: relative;
        }

        .nav-link::after {
            content: '';
            position: absolute;
            width: 0;
            height: 2px;
            bottom: 0;
            left: 0;
            background-color: var(--primary);
            transition: width 0.3s ease;
        }

        .nav-link:hover::after {
            width: 100%;
        }

        .hero-section {
            background: linear-gradient(rgba(0, 0, 0, 0.5), rgba(0, 0, 0, 0.5)), url('https://storage.googleapis.com/workspace-0f70711f-8b4e-4d94-86f1-2a93ccde5887/image/a2e1823b-7186-4d65-ace3-1b765fe5575c.png');
            background-size: cover;
            background-position: center;
        }

        .service-card {
            transition: all 0.3s ease;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
        }

        .service-card:hover {
            transform: translateY(-10px);
            box-shadow: 0 10px 20px rgba(0, 0, 0, 0.15);
        }

        .animate-on-scroll {
            opacity: 0;
            transform: translateY(20px);
            transition: opacity 0.8s ease, transform 0.8s ease;
        }

        .animate-on-scroll.visible {
            opacity: 1;
            transform: translateY(0);
        }

        .dentist-card:hover .dentist-img {
            transform: scale(1.05);
        }

        .dentist-img {
            transition: transform 0.5s ease;
        }

        .appointment-form {
            animation: fadeInUp 0.8s ease forwards;
        }

        @keyframes fadeInUp {
            from {
                opacity: 0;
                transform: translateY(20px);
            }

            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .floating {
            animation: floating 3s ease-in-out infinite;
        }

        @keyframes floating {
            0% {
                transform: translateY(0px);
            }

            50% {
                transform: translateY(-15px);
            }

            100% {
                transform: translateY(0px);
            }
        }
    </style>
</head>

<body class="bg-gray-50">
    <!-- Navigation -->
    <nav class="fixed w-full bg-white shadow-md z-50">
        <div class="container mx-auto px-6 py-4 flex justify-between items-center">
            <div class="flex items-center">
                <i class="fas fa-tooth text-3xl text-blue-400 mr-2"></i>
                <span class="text-2xl font-bold text-gray-800">Guia Nalzaro Dental Clinic</span>
            </div>
            <div class="hidden md:flex space-x-8">
                <a href="#home" class="nav-link text-gray-600 hover:text-blue-400 transition">Home</a>
                <a href="#about" class="nav-link text-gray-600 hover:text-blue-400 transition">About Us</a>
                <a href="#services" class="nav-link text-gray-600 hover:text-blue-400 transition">Services</a>
                <a href="#dentists" class="nav-link text-gray-600 hover:text-blue-400 transition">Dentists</a>
                <a href="#testimonials" class="nav-link text-gray-600 hover:text-blue-400 transition">Testimonials</a>
                <a href="#contact" class="nav-link text-gray-600 hover:text-blue-400 transition">Contact Us</a>
                <a href="/admin"
                    class="bg-blue-400 hover:bg-blue-500 text-white px-8 py-2 rounded-lg transition">
                    Login</a>
            </div>
            <button class="md:hidden text-gray-600 focus:outline-none">
                <i class="fas fa-bars text-2xl"></i>
            </button>
        </div>
    </nav>

    <!-- Hero Section -->
    <section id="home" class="hero-section min-h-screen flex items-center justify-center text-white pt-20">
        <div class="container mx-auto px-6 text-center animate-on-scroll">
            <h1 class="text-4xl md:text-6xl font-bold mb-6">Your Beautiful Smile Starts Here</h1>
            <p class="text-xl md:text-2xl mb-8 max-w-2xl mx-auto">Experience modern dental care in a comfortable,
                relaxing environment with our expert team.</p>
            <div class="flex flex-col sm:flex-row justify-center gap-4">
                <a href="#appointment"
                    class="bg-blue-400 hover:bg-blue-500 text-white px-8 py-3 rounded-lg transition text-lg font-medium">Book
                    Appointment</a>
                <a href="#services"
                    class="bg-white hover:bg-gray-100 text-blue-400 px-8 py-3 rounded-lg transition text-lg font-medium">Our
                    Services</a>
            </div>
        </div>
        <div class="absolute bottom-10 left-1/2 transform -translate-x-1/2">
            <a href="#about" class="text-white animate-bounce">
                <i class="fas fa-chevron-down text-2xl"></i>
            </a>
        </div>
    </section>

    <!-- About Us Section -->
    <section id="about" class="py-20 bg-white">
        <div class="container mx-auto px-6">
            <div class="text-center mb-16 animate-on-scroll">
                <h2 class="text-3xl md:text-4xl font-bold text-gray-800 mb-4">About Guia Nalzaro</h2>
                <div class="w-24 h-1 bg-blue-400 mx-auto"></div>
                <p class="text-gray-600 mt-6 max-w-3xl mx-auto">We've been serving the community with compassionate
                    dental care for over 20 years.</p>
            </div>

            <div class="flex flex-col lg:flex-row items-center gap-12">
                <div class="lg:w-1/2 animate-on-scroll">
                    <div class="relative overflow-hidden rounded-xl shadow-lg">
                        <img src="https://storage.googleapis.com/workspace-0f70711f-8b4e-4d94-86f1-2a93ccde5887/image/abb84538-d76d-442f-b415-a0913d94aaf4.png"
                            alt="Modern dental clinic interior with comfortable patient chairs and advanced equipment"
                            class="w-full h-auto">
                        <div class="absolute -bottom-10 -left-10 w-32 h-32 bg-blue-400 rounded-full opacity-20"></div>
                        <div class="absolute -top-10 -right-10 w-48 h-48 bg-orange-400 rounded-full opacity-20"></div>
                    </div>
                    <div class="mt-6 grid grid-cols-2 gap-4">
                        <div class="bg-blue-50 p-6 rounded-lg">
                            <i class="fas fa-medal text-3xl text-blue-400 mb-4"></i>
                            <h3 class="font-bold text-gray-800 mb-2">20+ Years Experience</h3>
                            <p class="text-gray-600">Trusted dental care since 2002</p>
                        </div>
                        <div class="bg-orange-50 p-6 rounded-lg">
                            <i class="fas fa-users text-3xl text-orange-400 mb-4"></i>
                            <h3 class="font-bold text-gray-800 mb-2">10,000+ Patients</h3>
                            <p class="text-gray-600">Happy smiles cared for</p>
                        </div>
                    </div>
                </div>

                <div class="lg:w-1/2 animate-on-scroll">
                    <h3 class="text-2xl font-bold text-gray-800 mb-6">Why Choose Our Clinic?</h3>
                    <div class="space-y-6">
                        <div class="flex items-start">
                            <div class="bg-blue-100 p-3 rounded-full mr-4">
                                <i class="fas fa-check text-blue-400"></i>
                            </div>
                            <div>
                                <h4 class="font-bold text-gray-800 mb-2">Modern Technology</h4>
                                <p class="text-gray-600">We use the latest dental equipment to ensure precise diagnosis
                                    and comfortable treatments.</p>
                            </div>
                        </div>
                        <div class="flex items-start">
                            <div class="bg-blue-100 p-3 rounded-full mr-4">
                                <i class="fas fa-check text-blue-400"></i>
                            </div>
                            <div>
                                <h4 class="font-bold text-gray-800 mb-2">Expert Team</h4>
                                <p class="text-gray-600">Our dentists are highly qualified and continuously trained in
                                    advanced procedures.</p>
                            </div>
                        </div>
                        <div class="flex items-start">
                            <div class="bg-blue-100 p-3 rounded-full mr-4">
                                <i class="fas fa-check text-blue-400"></i>
                            </div>
                            <div>
                                <h4 class="font-bold text-gray-800 mb-2">Comfortable Environment</h4>
                                <p class="text-gray-600">We've designed our clinic to reduce anxiety and make your visit
                                    as pleasant as possible.</p>
                            </div>
                        </div>
                    </div>

                    <div class="mt-8 bg-gray-50 p-6 rounded-xl">
                        <div class="flex items-center">
                            <img src="https://storage.googleapis.com/workspace-0f70711f-8b4e-4d94-86f1-2a93ccde5887/image/b978646c-1745-456f-8182-f6cc6112d017.png"
                                alt="Portrait of Dr. Sarah Johnson, a professional female dentist smiling warmly"
                                class="w-16 h-16 rounded-full object-cover mr-4">
                            <div>
                                <h4 class="font-bold text-gray-800">Dr. Sarah Johnson</h4>
                                <p class="text-gray-600">Chief Dental Surgeon</p>
                            </div>
                        </div>
                        <p class="mt-4 text-gray-600 italic">"Our mission is to provide personalized care that exceeds
                            expectations while making patients feel at home."</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Services Section -->
    <section id="services" class="py-20 bg-gray-50">
        <div class="container mx-auto px-6">
            <div class="text-center mb-16 animate-on-scroll">
                <h2 class="text-3xl md:text-4xl font-bold text-gray-800 mb-4">Our Dental Services</h2>
                <div class="w-24 h-1 bg-blue-400 mx-auto"></div>
                <p class="text-gray-600 mt-6 max-w-3xl mx-auto">Comprehensive dental care for the whole family with a
                    gentle touch.</p>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
                <div class="service-card bg-white p-8 rounded-xl animate-on-scroll">
                    <div class="w-16 h-16 bg-blue-100 rounded-full flex items-center justify-center mb-6 mx-auto">
                        <i class="fas fa-tooth text-blue-400 text-2xl"></i>
                    </div>
                    <h3 class="text-xl font-bold text-center text-gray-800 mb-4">General Dentistry</h3>
                    <p class="text-gray-600 text-center mb-4">Routine checkups, cleanings, and preventive care to
                        maintain optimal oral health.</p>
                    <ul class="space-y-2">
                        <li class="flex items-center">
                            <i class="fas fa-check text-blue-400 mr-2"></i>
                            <span class="text-gray-600">Dental examinations</span>
                        </li>
                        <li class="flex items-center">
                            <i class="fas fa-check text-blue-400 mr-2"></i>
                            <span class="text-gray-600">Teeth cleaning</span>
                        </li>
                        <li class="flex items-center">
                            <i class="fas fa-check text-blue-400 mr-2"></i>
                            <span class="text-gray-600">Fluoride treatments</span>
                        </li>
                    </ul>
                </div>

                <div class="service-card bg-white p-8 rounded-xl animate-on-scroll" style="transition-delay: 0.2s;">
                    <div class="w-16 h-16 bg-orange-100 rounded-full flex items-center justify-center mb-6 mx-auto">
                        <i class="fas fa-teeth text-orange-400 text-2xl"></i>
                    </div>
                    <h3 class="text-xl font-bold text-center text-gray-800 mb-4">Cosmetic Dentistry</h3>
                    <p class="text-gray-600 text-center mb-4">Enhance your smile with our cosmetic procedures for a
                        more confident you.</p>
                    <ul class="space-y-2">
                        <li class="flex items-center">
                            <i class="fas fa-check text-orange-400 mr-2"></i>
                            <span class="text-gray-600">Teeth whitening</span>
                        </li>
                        <li class="flex items-center">
                            <i class="fas fa-check text-orange-400 mr-2"></i>
                            <span class="text-gray-600">Veneers</span>
                        </li>
                        <li class="flex items-center">
                            <i class="fas fa-check text-orange-400 mr-2"></i>
                            <span class="text-gray-600">Composite bonding</span>
                        </li>
                    </ul>
                </div>

                <div class="service-card bg-white p-8 rounded-xl animate-on-scroll" style="transition-delay: 0.4s;">
                    <div class="w-16 h-16 bg-blue-100 rounded-full flex items-center justify-center mb-6 mx-auto">
                        <i class="fas fa-tooth-open text-blue-400 text-2xl"></i>
                    </div>
                    <h3 class="text-xl font-bold text-center text-gray-800 mb-4">Orthodontics</h3>
                    <p class="text-gray-600 text-center mb-4">Modern solutions for straighter teeth and proper bite
                        alignment.</p>
                    <ul class="space-y-2">
                        <li class="flex items-center">
                            <i class="fas fa-check text-blue-400 mr-2"></i>
                            <span class="text-gray-600">Traditional braces</span>
                        </li>
                        <li class="flex items-center">
                            <i class="fas fa-check text-blue-400 mr-2"></i>
                            <span class="text-gray-600">Invisalign</span>
                        </li>
                        <li class="flex items-center">
                            <i class="fas fa-check text-blue-400 mr-2"></i>
                            <span class="text-gray-600">Retainers</span>
                        </li>
                    </ul>
                </div>

                <div class="service-card bg-white p-8 rounded-xl animate-on-scroll" style="transition-delay: 0.6s;">
                    <div class="w-16 h-16 bg-orange-100 rounded-full flex items-center justify-center mb-6 mx-auto">
                        <i class="fas fa-tooth text-orange-400 text-2xl"></i>
                    </div>
                    <h3 class="text-xl font-bold text-center text-gray-800 mb-4">Restorative Dentistry</h3>
                    <p class="text-gray-600 text-center mb-4">Solutions to repair damaged teeth and restore full
                        function.</p>
                    <ul class="space-y-2">
                        <li class="flex items-center">
                            <i class="fas fa-check text-orange-400 mr-2"></i>
                            <span class="text-gray-600">Fillings</span>
                        </li>
                        <li class="flex items-center">
                            <i class="fas fa-check text-orange-400 mr-2"></i>
                            <span class="text-gray-600">Crowns & bridges</span>
                        </li>
                        <li class="flex items-center">
                            <i class="fas fa-check text-orange-400 mr-2"></i>
                            <span class="text-gray-600">Dentures</span>
                        </li>
                    </ul>
                </div>

                <div class="service-card bg-white p-8 rounded-xl animate-on-scroll" style="transition-delay: 0.8s;">
                    <div class="w-16 h-16 bg-blue-100 rounded-full flex items-center justify-center mb-6 mx-auto">
                        <i class="fas fa-teeth-open text-blue-400 text-2xl"></i>
                    </div>
                    <h3 class="text-xl font-bold text-center text-gray-800 mb-4">Periodontics</h3>
                    <p class="text-gray-600 text-center mb-4">Specialized care for your gums and the supporting
                        structures of teeth.</p>
                    <ul class="space-y-2">
                        <li class="flex items-center">
                            <i class="fas fa-check text-blue-400 mr-2"></i>
                            <span class="text-gray-600">Gum disease treatment</span>
                        </li>
                        <li class="flex items-center">
                            <i class="fas fa-check text-blue-400 mr-2"></i>
                            <span class="text-gray-600">Scaling & root planing</span>
                        </li>
                        <li class="flex items-center">
                            <i class="fas fa-check text-blue-400 mr-2"></i>
                            <span class="text-gray-600">Gum grafting</span>
                        </li>
                    </ul>
                </div>

                <div class="service-card bg-white p-8 rounded-xl animate-on-scroll" style="transition-delay: 1s;">
                    <div class="w-16 h-16 bg-orange-100 rounded-full flex items-center justify-center mb-6 mx-auto">
                        <i class="fas fa-teeth text-orange-400 text-2xl"></i>
                    </div>
                    <h3 class="text-xl font-bold text-center text-gray-800 mb-4">Dental Implants</h3>
                    <p class="text-gray-600 text-center mb-4">Permanent solution for missing teeth that look and
                        function naturally.</p>
                    <ul class="space-y-2">
                        <li class="flex items-center">
                            <i class="fas fa-check text-orange-400 mr-2"></i>
                            <span class="text-gray-600">Single tooth implants</span>
                        </li>
                        <li class="flex items-center">
                            <i class="fas fa-check text-orange-400 mr-2"></i>
                            <span class="text-gray-600">Implant-supported bridges</span>
                        </li>
                        <li class="flex items-center">
                            <i class="fas fa-check text-orange-400 mr-2"></i>
                            <span class="text-gray-600">All-on-4 implants</span>
                        </li>
                    </ul>
                </div>
            </div>
        </div>
    </section>

    <!-- Team Section -->
    <section id="dentists" class="py-20 bg-white">
        <div class="container mx-auto px-6">
            <div class="text-center mb-16 animate-on-scroll">
                <h2 class="text-3xl md:text-4xl font-bold text-gray-800 mb-4">Meet Our Dentists</h2>
                <div class="w-24 h-1 bg-blue-400 mx-auto"></div>
                <p class="text-gray-600 mt-6 max-w-3xl mx-auto">Our team of experienced professionals is dedicated to
                    providing exceptional dental care.</p>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-8">
                <div class="dentist-card bg-gray-50 rounded-xl overflow-hidden animate-on-scroll">
                    <div class="dentist-img overflow-hidden">
                        <img src="https://storage.googleapis.com/workspace-0f70711f-8b4e-4d94-86f1-2a93ccde5887/image/f1011191-c71c-40d8-9087-ed8e5ac55301.png"
                            alt="Dr. Michael Chen, Asian male dentist in white coat smiling confidently"
                            class="w-full h-80 object-cover">
                    </div>
                    <div class="p-6">
                        <h3 class="text-xl font-bold text-gray-800">Dr. Michael Chen</h3>
                        <p class="text-blue-400 mb-4">Orthodontist</p>
                        <p class="text-gray-600">Specializing in Invisalign and pediatric orthodontics with 15 years of
                            experience.</p>
                        <div class="flex mt-4 space-x-3">
                            <a href="#" class="text-blue-400 hover:text-blue-500"><i
                                    class="fab fa-linkedin"></i></a>
                            <a href="#" class="text-blue-400 hover:text-blue-500"><i
                                    class="fab fa-twitter"></i></a>
                        </div>
                    </div>
                </div>

                <div class="dentist-card bg-gray-50 rounded-xl overflow-hidden animate-on-scroll"
                    style="transition-delay: 0.2s;">
                    <div class="dentist-img overflow-hidden">
                        <img src="https://storage.googleapis.com/workspace-0f70711f-8b4e-4d94-86f1-2a93ccde5887/image/1e1521ec-f41e-4265-991a-17fdefe5d601.png"
                            alt="Dr. Jessica Williams, African-American female dentist with curly hair looking professional"
                            class="w-full h-80 object-cover">
                    </div>
                    <div class="p-6">
                        <h3 class="text-xl font-bold text-gray-800">Dr. Jessica Williams</h3>
                        <p class="text-blue-400 mb-4">Periodontist</p>
                        <p class="text-gray-600">Expert in gum disease treatment and cosmetic gum procedures.</p>
                        <div class="flex mt-4 space-x-3">
                            <a href="#" class="text-blue-400 hover:text-blue-500"><i
                                    class="fab fa-linkedin"></i></a>
                            <a href="#" class="text-blue-400 hover:text-blue-500"><i
                                    class="fab fa-twitter"></i></a>
                        </div>
                    </div>
                </div>

                <div class="dentist-card bg-gray-50 rounded-xl overflow-hidden animate-on-scroll"
                    style="transition-delay: 0.4s;">
                    <div class="dentist-img overflow-hidden">
                        <img src="https://storage.googleapis.com/workspace-0f70711f-8b4e-4d94-86f1-2a93ccde5887/image/c566bdfa-a472-4f9c-8484-d9d503738068.png"
                            alt="Dr. David Kim, young Asian male dentist looking friendly and approachable"
                            class="w-full h-80 object-cover">
                    </div>
                    <div class="p-6">
                        <h3 class="text-xl font-bold text-gray-800">Dr. David Kim</h3>
                        <p class="text-blue-400 mb-4">General Dentist</p>
                        <p class="text-gray-600">Specializes in preventive care and cosmetic dentistry.</p>
                        <div class="flex mt-4 space-x-3">
                            <a href="#" class="text-blue-400 hover:text-blue-500"><i
                                    class="fab fa-linkedin"></i></a>
                            <a href="#" class="text-blue-400 hover:text-blue-500"><i
                                    class="fab fa-twitter"></i></a>
                        </div>
                    </div>
                </div>

                <div class="dentist-card bg-gray-50 rounded-xl overflow-hidden animate-on-scroll"
                    style="transition-delay: 0.6s;">
                    <div class="dentist-img overflow-hidden">
                        <img src="https://storage.googleapis.com/workspace-0f70711f-8b4e-4d94-86f1-2a93ccde5887/image/95ffd599-3f57-4436-9d09-99068d63e08d.png"
                            alt="Dr. Maria Rodriguez, Hispanic female dentist with warm smile and professional demeanor"
                            class="w-full h-80 object-cover">
                    </div>
                    <div class="p-6">
                        <h3 class="text-xl font-bold text-gray-800">Dr. Maria Rodriguez</h3>
                        <p class="text-blue-400 mb-4">Prosthodontist</p>
                        <p class="text-gray-600">Expert in dental implants and complex restorative cases.</p>
                        <div class="flex mt-4 space-x-3">
                            <a href="#" class="text-blue-400 hover:text-blue-500"><i
                                    class="fab fa-linkedin"></i></a>
                            <a href="#" class="text-blue-400 hover:text-blue-500"><i
                                    class="fab fa-twitter"></i></a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Appointment Section -->
    <section id="appointment" class="py-20 bg-blue-50">
        <div class="container mx-auto px-6">
            <div class="text-center mb-16 animate-on-scroll">
                <h2 class="text-3xl md:text-4xl font-bold text-gray-800 mb-4">Book an Appointment</h2>
                <div class="w-24 h-1 bg-blue-400 mx-auto"></div>
                <p class="text-gray-600 mt-6 max-w-3xl mx-auto">Schedule your visit today and take the first step
                    toward a healthier smile.</p>
            </div>

            <div class="max-w-4xl mx-auto">
                <div class="bg-white rounded-xl shadow-lg overflow-hidden">
                    <div class="md:flex">
                        <div
                            class="md:w-1/2 bg-gradient-to-br from-blue-400 to-blue-500 flex items-center justify-center p-10">
                            <div class="text-white text-center">
                                <h3 class="text-2xl font-bold mb-4">Ready to Book?</h3>
                                <p class="mb-8">Fill out our quick appointment form and we'll get back to you
                                    promptly.</p>
                                <div class="flex flex-col space-y-4">
                                    <div class="flex items-center">
                                        <i class="fas fa-phone-alt mr-3"></i>
                                        <span>(123) 456-7890</span>
                                    </div>
                                    <div class="flex items-center">
                                        <i class="fas fa-envelope mr-3"></i>
                                        <span>guia_nalzaro@gmail.com</span>
                                    </div>
                                    <div class="flex items-center">
                                        <i class="fas fa-map-marker-alt mr-3"></i>
                                        <span>123 Dental Avenue, Suite 200</span>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="md:w-1/2 p-10 appointment-form">
                            <form id="appointmentForm" class="space-y-6">
                                <div>
                                    <label for="name" class="block text-sm font-medium text-gray-700 mb-1">Full
                                        Name</label>
                                    <input type="text" id="name"
                                        class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-blue-400 focus:border-blue-400"
                                        placeholder="Your name">
                                </div>
                                <div>
                                    <label for="email"
                                        class="block text-sm font-medium text-gray-700 mb-1">Email</label>
                                    <input type="email" id="email"
                                        class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-blue-400 focus:border-blue-400"
                                        placeholder="your.email@example.com">
                                </div>
                                <div>
                                    <label for="phone" class="block text-sm font-medium text-gray-700 mb-1">Phone
                                        Number</label>
                                    <input type="tel" id="phone"
                                        class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-blue-400 focus:border-blue-400"
                                        placeholder="(123) 456-7890">
                                </div>
                                <div>
                                    <label for="service" class="block text-sm font-medium text-gray-700 mb-1">Service
                                        Needed</label>
                                    <select id="service"
                                        class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-blue-400 focus:border-blue-400">
                                        <option value="">Select a service</option>
                                        <option value="general">General Dentistry</option>
                                        <option value="cosmetic">Cosmetic Dentistry</option>
                                        <option value="orthodontics">Orthodontics</option>
                                        <option value="implants">Dental Implants</option>
                                        <option value="other">Other Services</option>
                                    </select>
                                </div>
                                <div>
                                    <label for="date"
                                        class="block text-sm font-medium text-gray-700 mb-1">Preferred Date</label>
                                    <input type="date" id="date"
                                        class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-blue-400 focus:border-blue-400">
                                </div>
                                <div>
                                    <label for="message"
                                        class="block text-sm font-medium text-gray-700 mb-1">Additional Notes</label>
                                    <textarea id="message" rows="3"
                                        class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-blue-400 focus:border-blue-400"
                                        placeholder="Any specific concerns or requests"></textarea>
                                </div>
                                <button type="submit"
                                    class="w-full bg-blue-400 hover:bg-blue-500 text-white font-medium py-3 px-4 rounded-lg transition duration-300">Request
                                    Appointment</button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Testimonials -->
    <section id="testimonials" class="py-20 bg-white">
        <div class="container mx-auto px-6">
            <div class="text-center mb-16 animate-on-scroll">
                <h2 class="text-3xl md:text-4xl font-bold text-gray-800 mb-4">What Our Patients Say</h2>
                <div class="w-24 h-1 bg-blue-400 mx-auto"></div>
                <p class="text-gray-600 mt-6 max-w-3xl mx-auto">We're proud of the positive feedback from our patients.
                </p>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
                <div class="bg-gray-50 p-8 rounded-xl animate-on-scroll">
                    <div class="flex items-center mb-4">
                        <div class="flex items-center">
                            <i class="fas fa-star text-yellow-400"></i>
                            <i class="fas fa-star text-yellow-400"></i>
                            <i class="fas fa-star text-yellow-400"></i>
                            <i class="fas fa-star text-yellow-400"></i>
                            <i class="fas fa-star text-yellow-400"></i>
                        </div>
                    </div>
                    <p class="text-gray-600 italic mb-6">"The staff is amazing and made me feel comfortable throughout
                        my entire visit. I was terrified of dentists before coming here, but they completely changed my
                        perspective."</p>
                    <div class="flex items-center">
                        <img src="https://storage.googleapis.com/workspace-0f70711f-8b4e-4d94-86f1-2a93ccde5887/image/2861e3ec-9cd4-445c-857f-28bb55ab6e69.png"
                            alt="Portrait of a satisfied male patient in his 40s smiling"
                            class="w-12 h-12 rounded-full object-cover mr-4">
                        <div>
                            <h4 class="font-bold text-gray-800">Robert Johnson</h4>
                            <p class="text-gray-600">Patient since 2018</p>
                        </div>
                    </div>
                </div>

                <div class="bg-gray-50 p-8 rounded-xl animate-on-scroll" style="transition-delay: 0.2s;">
                    <div class="flex items-center mb-4">
                        <div class="flex items-center">
                            <i class="fas fa-star text-yellow-400"></i>
                            <i class="fas fa-star text-yellow-400"></i>
                            <i class="fas fa-star text-yellow-400"></i>
                            <i class="fas fa-star text-yellow-400"></i>
                            <i class="fas fa-star text-yellow-400"></i>
                        </div>
                    </div>
                    <p class="text-gray-600 italic mb-6">"Dr. Chen transformed my smile with Invisalign. The entire
                        process was seamless, and I couldn't be happier with the results. Highly recommend!"</p>
                    <div class="flex items-center">
                        <img src="https://storage.googleapis.com/workspace-0f70711f-8b4e-4d94-86f1-2a93ccde5887/image/e6afffee-d1fe-46e4-ab56-839e7dad12da.png"
                            alt="Portrait of a happy young female patient showing her beautiful smile"
                            class="w-12 h-12 rounded-full object-cover mr-4">
                        <div>
                            <h4 class="font-bold text-gray-800">Lisa Thompson</h4>
                            <p class="text-gray-600">Patient since 2020</p>
                        </div>
                    </div>
                </div>

                <div class="bg-gray-50 p-8 rounded-xl animate-on-scroll" style="transition-delay: 0.4s;">
                    <div class="flex items-center mb-4">
                        <div class="flex items-center">
                            <i class="fas fa-star text-yellow-400"></i>
                            <i class="fas fa-star text-yellow-400"></i>
                            <i class="fas fa-star text-yellow-400"></i>
                            <i class="fas fa-star text-yellow-400"></i>
                            <i class="fas fa-star text-yellow-400"></i>
                        </div>
                    </div>
                    <p class="text-gray-600 italic mb-6">"From emergency toothache to routine cleanings, Guia Nalzaro
                        has
                        been my dental home for years. The team is professional, friendly, and genuinely cares."</p>
                    <div class="flex items-center">
                        <img src="https://storage.googleapis.com/workspace-0f70711f-8b4e-4d94-86f1-2a93ccde5887/image/b730b5da-a23b-4f41-8b29-0247e9aa53cb.png"
                            alt="Portrait of an elderly male patient with a grateful expression"
                            class="w-12 h-12 rounded-full object-cover mr-4">
                        <div>
                            <h4 class="font-bold text-gray-800">James Wilson</h4>
                            <p class="text-gray-600">Patient since 2015</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Contact Section -->
    <section id="contact" class="py-20 bg-gray-50">
        <div class="container mx-auto px-6">
            <div class="text-center mb-16 animate-on-scroll">
                <h2 class="text-3xl md:text-4xl font-bold text-gray-800 mb-4">Contact Us</h2>
                <div class="w-24 h-1 bg-blue-400 mx-auto"></div>
                <p class="text-gray-600 mt-6 max-w-3xl mx-auto">We'd love to hear from you. Get in touch with any
                    questions or concerns.</p>
            </div>

            <div class="max-w-6xl mx-auto">
                <div class="bg-white rounded-xl shadow-lg overflow-hidden">
                    <div class="md:flex">
                        <div class="md:w-1/2 p-10">
                            <h3 class="text-2xl font-bold text-gray-800 mb-6">Contact Information</h3>
                            <div class="space-y-6 mb-8">
                                <div class="flex items-start">
                                    <div class="bg-blue-100 p-3 rounded-full mr-4">
                                        <i class="fas fa-map-marker-alt text-blue-400"></i>
                                    </div>
                                    <div>
                                        <h4 class="font-bold text-gray-800 mb-1">Our Location</h4>
                                        <p class="text-gray-600">123 Dental Avenue, Suite 200<br>San Francisco, CA
                                            94107</p>
                                    </div>
                                </div>
                                <div class="flex items-start">
                                    <div class="bg-blue-100 p-3 rounded-full mr-4">
                                        <i class="fas fa-phone-alt text-blue-400"></i>
                                    </div>
                                    <div>
                                        <h4 class="font-bold text-gray-800 mb-1">Phone Numbers</h4>
                                        <p class="text-gray-600">Appointments: (123) 456-7890<br>Emergency: (123)
                                            456-7891</p>
                                    </div>
                                </div>
                                <div class="flex items-start">
                                    <div class="bg-blue-100 p-3 rounded-full mr-4">
                                        <i class="fas fa-envelope text-blue-400"></i>
                                    </div>
                                    <div>
                                        <h4 class="font-bold text-gray-800 mb-1">Email Addresses</h4>
                                        <p class="text-gray-600">General: info@smilecare.com<br>Support:
                                            help@smilecare.com</p>
                                    </div>
                                </div>
                                <div class="flex items-start">
                                    <div class="bg-blue-100 p-3 rounded-full mr-4">
                                        <i class="fas fa-clock text-blue-400"></i>
                                    </div>
                                    <div>
                                        <h4 class="font-bold text-gray-800 mb-1">Office Hours</h4>
                                        <p class="text-gray-600">Monday-Friday: 8:00 AM - 6:00 PM<br>Saturday: 9:00 AM
                                            - 2:00 PM<br>Sunday: Closed</p>
                                    </div>
                                </div>
                            </div>

                            <h3 class="text-2xl font-bold text-gray-800 mb-6">Follow Us</h3>
                            <div class="flex space-x-4">
                                <a href="#"
                                    class="w-10 h-10 bg-blue-400 rounded-full flex items-center justify-center text-white hover:bg-blue-500 transition">
                                    <i class="fab fa-facebook-f"></i>
                                </a>
                                <a href="#"
                                    class="w-10 h-10 bg-blue-400 rounded-full flex items-center justify-center text-white hover:bg-blue-500 transition">
                                    <i class="fab fa-twitter"></i>
                                </a>
                                <a href="#"
                                    class="w-10 h-10 bg-blue-400 rounded-full flex items-center justify-center text-white hover:bg-blue-500 transition">
                                    <i class="fab fa-instagram"></i>
                                </a>
                                <a href="#"
                                    class="w-10 h-10 bg-blue-400 rounded-full flex items-center justify-center text-white hover:bg-blue-500 transition">
                                    <i class="fab fa-linkedin-in"></i>
                                </a>
                            </div>
                        </div>

                        <div class="md:w-1/2 p-10 bg-gray-50">
                            <h3 class="text-2xl font-bold text-gray-800 mb-6">Send Us a Message</h3>
                            <form id="contactForm" class="space-y-6">
                                <div>
                                    <label for="contact-name"
                                        class="block text-sm font-medium text-gray-700 mb-1">Your Name</label>
                                    <input type="text" id="contact-name"
                                        class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-blue-400 focus:border-blue-400"
                                        placeholder="John Doe">
                                </div>
                                <div>
                                    <label for="contact-email"
                                        class="block text-sm font-medium text-gray-700 mb-1">Email Address</label>
                                    <input type="email" id="contact-email"
                                        class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-blue-400 focus:border-blue-400"
                                        placeholder="john@example.com">
                                </div>
                                <div>
                                    <label for="contact-subject"
                                        class="block text-sm font-medium text-gray-700 mb-1">Subject</label>
                                    <input type="text" id="contact-subject"
                                        class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-blue-400 focus:border-blue-400"
                                        placeholder="Subject">
                                </div>
                                <div>
                                    <label for="contact-message"
                                        class="block text-sm font-medium text-gray-700 mb-1">Message</label>
                                    <textarea id="contact-message" rows="4"
                                        class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-blue-400 focus:border-blue-400"
                                        placeholder="Your message here"></textarea>
                                </div>
                                <button type="submit"
                                    class="w-full bg-blue-400 hover:bg-blue-500 text-white font-medium py-3 px-4 rounded-lg transition duration-300">Send
                                    Message</button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Footer -->
    <footer class="bg-gray-800 text-white py-12">
        <div class="container mx-auto px-6">
            <div class="grid grid-cols-1 md:grid-cols-4 gap-10">
                <div class="animate-on-scroll">
                    <div class="flex items-center mb-4">
                        <i class="fas fa-tooth text-3xl text-blue-400 mr-2"></i>
                        <span class="text-2xl font-bold">Guia Nalzaro Dental Clinic</span>
                    </div>
                    <p class="text-gray-300 mb-4">Providing exceptional dental care with compassion and advanced
                        technology.</p>
                    <div class="flex space-x-4">
                        <a href="#" class="text-gray-300 hover:text-blue-400"><i
                                class="fab fa-facebook-f"></i></a>
                        <a href="#" class="text-gray-300 hover:text-blue-400"><i
                                class="fab fa-twitter"></i></a>
                        <a href="#" class="text-gray-300 hover:text-blue-400"><i
                                class="fab fa-instagram"></i></a>
                        <a href="#" class="text-gray-300 hover:text-blue-400"><i
                                class="fab fa-linkedin-in"></i></a>
                    </div>
                </div>

                <div class="animate-on-scroll" style="transition-delay: 0.2s;">
                    <h3 class="text-lg font-bold mb-4">Quick Links</h3>
                    <ul class="space-y-2">
                        <li><a href="#home" class="text-gray-300 hover:text-blue-400 transition">Home</a></li>
                        <li><a href="#about" class="text-gray-300 hover:text-blue-400 transition">About Us</a></li>
                        <li><a href="#services" class="text-gray-300 hover:text-blue-400 transition">Services</a></li>
                        <li><a href="#team" class="text-gray-300 hover:text-blue-400 transition">Our Team</a></li>
                        <li><a href="#contact" class="text-gray-300 hover:text-blue-400 transition">Contact</a></li>
                    </ul>
                </div>

                <div class="animate-on-scroll" style="transition-delay: 0.4s;">
                    <h3 class="text-lg font-bold mb-4">Our Services</h3>
                    <ul class="space-y-2">
                        <li><a href="#" class="text-gray-300 hover:text-blue-400 transition">General
                                Dentistry</a></li>
                        <li><a href="#" class="text-gray-300 hover:text-blue-400 transition">Cosmetic
                                Dentistry</a></li>
                        <li><a href="#" class="text-gray-300 hover:text-blue-400 transition">Orthodontics</a>
                        </li>
                        <li><a href="#" class="text-gray-300 hover:text-blue-400 transition">Dental Implants</a>
                        </li>
                        <li><a href="#" class="text-gray-300 hover:text-blue-400 transition">Periodontics</a>
                        </li>
                    </ul>
                </div>

                <div class="animate-on-scroll" style="transition-delay: 0.6s;">
                    <h3 class="text-lg font-bold mb-4">Newsletter</h3>
                    <p class="text-gray-300 mb-4">Subscribe to our newsletter for dental tips and special offers.</p>
                    <form class="flex">
                        <input type="email" placeholder="Your email"
                            class="px-4 py-2 w-full rounded-l-lg focus:outline-none text-gray-800">
                        <button type="submit" class="bg-blue-400 hover:bg-blue-500 px-4 py-2 rounded-r-lg">
                            <i class="fas fa-paper-plane"></i>
                        </button>
                    </form>
                </div>
            </div>

            <div class="border-t border-gray-700 mt-10 pt-6 flex flex-col md:flex-row justify-between items-center">
                <p class="text-gray-300 text-sm mb-4 md:mb-0">© 2025 Guia Nalzaro Dental Clinic. All rights reserved.
                </p>
                <div class="flex space-x-6">
                    <a href="#" class="text-gray-300 hover:text-blue-400 text-sm">Privacy Policy</a>
                    <a href="#" class="text-gray-300 hover:text-blue-400 text-sm">Terms of Service</a>
                </div>
            </div>
        </div>
    </footer>

    <script>
        // Handle form submissions with animation
        document.getElementById('appointmentForm').addEventListener('submit', function(e) {
            e.preventDefault();
            const form = this;

            form.classList.add('animate-pulse');

            setTimeout(() => {
                alert(
                    'Thank you for your appointment request! We will contact you shortly to confirm your booking.'
                );
                form.reset();
                form.classList.remove('animate-pulse');
            }, 1000);
        });

        document.getElementById('contactForm').addEventListener('submit', function(e) {
            e.preventDefault();
            const form = this;

            form.classList.add('animate-pulse');

            setTimeout(() => {
                alert('Thank you for your message! Our team will get back to you soon.');
                form.reset();
                form.classList.remove('animate-pulse');
            }, 1000);
        });

        // Scroll animations
        function checkScroll() {
            const elements = document.querySelectorAll('.animate-on-scroll');

            elements.forEach(element => {
                const elementPosition = element.getBoundingClientRect().top;
                const windowHeight = window.innerHeight;

                if (elementPosition < windowHeight - 100) {
                    element.classList.add('visible');
                }
            });
        }

        // Initial check
        checkScroll();

        // Listen for scroll events
        window.addEventListener('scroll', checkScroll);

        // Mobile menu toggle (just for demonstration)
        document.querySelector('nav button').addEventListener('click', function() {
            alert('Mobile menu would open here in a full implementation.');
        });
    </script>
</body>

</html>