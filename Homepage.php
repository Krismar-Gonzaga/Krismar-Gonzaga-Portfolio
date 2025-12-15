<?php
// config.php - Basic configuration and session management
session_start();

// Portfolio data - in a real application this might come from a database
$portfolio_items = [
    [
        'id' => 1,
        'title' => 'Church Management System',
        'category' => 'Web Development',
        'image' => 'project1.jpg',
        'description' => 'A full-featured church management system with member tracking, event planning, and donation management.',
        'technologies' => ['PHP', 'MySQL', 'JavaScript', 'Bootstrap'],
        'link' => 'https://github.com/Krismar-Gonzaga/Church-Management-System'
    ],
    [
        'id' => 2,
        'title' => 'Mobile To_Do_List App',
        'category' => 'Mobile Development',
        'image' => 'images/ToDoList.jpg',
        'description' => 'A cross-platform To_Do_List application with Task tracking, meal planning, and Priority management.',
        'technologies' => ['Flutter', 'SQLite', 'Node.js'],
        'link' => 'https://github.com/Krismar-Gonzaga/Final_Project-To_Do_List'
    ],
    [
        'id' => 3,
        'title' => 'Brand Identity Design',
        'category' => 'Graphic Design',
        'image' => 'images/figma.jpg',
        'description' => 'Complete brand identity package including logo, style guide, and marketing materials for a tech startup.',
        'technologies' => ['Adobe Creative Suite', 'Figma', 'Illustrator'],
        'link' => '#'
    ],
    [
        'id' => 4,
        'title' => 'Data Visualization Dashboard',
        'category' => 'Data Science',
        'image' => 'project4.jpg',
        'description' => 'Interactive dashboard for real-time data visualization with predictive analytics capabilities.',
        'technologies' => ['Python', 'D3.js', 'Flask', 'MongoDB'],
        'link' => '#'
    ],
    [
        'id' => 5,
        'title' => 'Bodega',
        'category' => 'Mobile Development',
        'image' => 'project5.jpg',
        'description' => 'A mobile application for managing a local bodega with inventory tracking, sales reporting, and customer management.',
        'technologies' => ['Java', 'SQLite', 'XML', 'Android Studio'],
        'link' => 'https://github.com/Krismar-Gonzaga/PROJECT_2'
    ],
    [
        'id' => 6,
        'title' => 'Responsive Corporate Website',
        'category' => 'Web Development',
        'image' => 'project6.jpg',
        'description' => 'Modern, responsive website for a corporate client with CMS integration and multilingual support.',
        'technologies' => ['WordPress', 'PHP', 'Sass', 'jQuery'],
        'link' => '#'
    ]
];

$skills = [
    'Web Development' => 95,
    'UI/UX Design' => 88,
    'Mobile Development' => 82,
    'Database Design' => 90,
    'API Development' => 85,
    'DevOps & Cloud' => 78
];

// Contact form handling
$contact_message = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['contact_submit'])) {
    $name = htmlspecialchars($_POST['name']);
    $email = htmlspecialchars($_POST['email']);
    $subject = htmlspecialchars($_POST['subject']);
    $message = htmlspecialchars($_POST['message']);
    
    // In a real application, you would process the form here (send email, save to DB, etc.)
    $contact_message = "<div class='alert alert-success'>Thank you, $name! Your message has been sent successfully. I'll get back to you soon.</div>";
    $_SESSION['contact_message'] = $contact_message;
    
    // Redirect to prevent form resubmission
    header('Location: ' . $_SERVER['PHP_SELF'] . '#contact');
    exit();
}

// Check for stored message from redirect
if (isset($_SESSION['contact_message'])) {
    $contact_message = $_SESSION['contact_message'];
    unset($_SESSION['contact_message']);
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Alex Morgan | Portfolio</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&family=Montserrat:wght@800;900&display=swap" rel="stylesheet">
    <style>
        :root {
            --primary: #6C63FF;
            --primary-dark: #554fd8;
            --secondary: #FF6584;
            --dark: #2A2D3E;
            --light: #F9F9FF;
            --gray: #8C8C9B;
            --shadow: 0 10px 30px rgba(108, 99, 255, 0.1);
            --transition: all 0.3s ease;
        }
        
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        
        body {
            font-family: 'Poppins', sans-serif;
            line-height: 1.6;
            color: var(--dark);
            background-color: var(--light);
            overflow-x: hidden;
        }
        
        h1, h2, h3, h4 {
            font-weight: 700;
            line-height: 1.2;
            margin-bottom: 1rem;
        }
        
        h1 {
            font-size: 3.5rem;
            font-family: 'Montserrat', sans-serif;
        }
        
        h2 {
            font-size: 2.5rem;
            position: relative;
            display: inline-block;
            margin-bottom: 3rem;
        }
        
        h2:after {
            content: '';
            position: absolute;
            width: 70%;
            height: 4px;
            background: linear-gradient(to right, var(--primary), var(--secondary));
            bottom: -10px;
            left: 0;
            border-radius: 2px;
        }
        
        .container {
            width: 90%;
            max-width: 1200px;
            margin: 0 auto;
            padding: 0 15px;
        }
        
        section {
            padding: 100px 0;
        }
        
        /* Header & Navigation */
        header {
            position: fixed;
            width: 100%;
            top: 0;
            z-index: 1000;
            background-color: rgba(255, 255, 255, 0.95);
            box-shadow: var(--shadow);
            transition: var(--transition);
        }
        
        .header-scrolled {
            padding: 10px 0;
        }
        
        nav {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 20px 0;
        }
        
        .logo {
            font-size: 1.8rem;
            font-weight: 900;
            font-family: 'Montserrat', sans-serif;
            color: var(--primary);
            text-decoration: none;
        }
        
        .logo span {
            color: var(--secondary);
        }
        
        .nav-links {
            display: flex;
            list-style: none;
        }
        
        .nav-links li {
            margin-left: 2rem;
        }
        
        .nav-links a {
            color: var(--dark);
            text-decoration: none;
            font-weight: 500;
            transition: var(--transition);
            position: relative;
        }
        
        .nav-links a:hover {
            color: var(--primary);
        }
        
        .nav-links a:after {
            content: '';
            position: absolute;
            width: 0;
            height: 2px;
            background: var(--primary);
            left: 0;
            bottom: -5px;
            transition: var(--transition);
        }
        
        .nav-links a:hover:after {
            width: 100%;
        }
        
        .mobile-menu-btn {
            display: none;
            font-size: 1.5rem;
            background: none;
            border: none;
            color: var(--dark);
            cursor: pointer;
        }
        
        /* Hero Section */
        .hero {
            padding-top: 180px;
            background: linear-gradient(135deg, rgba(108, 99, 255, 0.05) 0%, rgba(255, 101, 132, 0.05) 100%);
            position: relative;
            overflow: hidden;
        }
        
        .hero-content {
            display: flex;
            align-items: center;
            justify-content: space-between;
        }
        
        .hero-text {
            flex: 1;
            padding-right: 2rem;
        }
        
        .hero-image {
            flex: 1;
            text-align: center;
        }
        
        .hero-image img {
            max-width: 100%;
            border-radius: 30% 70% 70% 30% / 30% 30% 70% 70%;
            box-shadow: var(--shadow);
            animation: morphing 10s infinite;
        }
        
        @keyframes morphing {
            0% { border-radius: 30% 70% 70% 30% / 30% 30% 70% 70%; }
            25% { border-radius: 58% 42% 75% 25% / 76% 46% 54% 24%; }
            50% { border-radius: 50% 50% 33% 67% / 55% 27% 73% 45%; }
            75% { border-radius: 33% 67% 58% 42% / 63% 68% 32% 37%; }
            100% { border-radius: 30% 70% 70% 30% / 30% 30% 70% 70%; }
        }
        
        .highlight {
            color: var(--primary);
        }
        
        .tagline {
            font-size: 1.2rem;
            color: var(--gray);
            margin-bottom: 2rem;
        }
        
        .btn {
            display: inline-block;
            padding: 12px 30px;
            background: linear-gradient(to right, var(--primary), var(--primary-dark));
            color: white;
            border-radius: 50px;
            text-decoration: none;
            font-weight: 600;
            transition: var(--transition);
            border: none;
            cursor: pointer;
        }
        
        .btn:hover {
            transform: translateY(-3px);
            box-shadow: 0 10px 20px rgba(108, 99, 255, 0.2);
        }
        
        .btn-secondary {
            background: linear-gradient(to right, var(--secondary), #ff4d6d);
            margin-left: 15px;
        }
        
        /* About Section */
        .about-content {
            display: flex;
            align-items: center;
            gap: 50px;
        }
        
        .about-text {
            flex: 1;
        }
        
        .about-stats {
            flex: 1;
        }
        
        .skill-item {
            margin-bottom: 25px;
        }
        
        .skill-header {
            display: flex;
            justify-content: space-between;
            margin-bottom: 8px;
        }
        
        .skill-bar {
            height: 10px;
            background-color: #e0e0e0;
            border-radius: 5px;
            overflow: hidden;
        }
        
        .skill-progress {
            height: 100%;
            background: linear-gradient(to right, var(--primary), var(--secondary));
            border-radius: 5px;
            width: 0;
            transition: width 1.5s ease;
        }
        
        /* Portfolio Section */
        .portfolio {
            background-color: #f5f5ff;
        }
        
        .portfolio-filter {
            display: flex;
            justify-content: center;
            flex-wrap: wrap;
            margin-bottom: 40px;
        }
        
        .filter-btn {
            padding: 8px 20px;
            margin: 5px;
            background: white;
            border: 1px solid #ddd;
            border-radius: 50px;
            cursor: pointer;
            transition: var(--transition);
        }
        
        .filter-btn.active, .filter-btn:hover {
            background: var(--primary);
            color: white;
            border-color: var(--primary);
        }
        
        .portfolio-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(350px, 1fr));
            gap: 30px;
        }
        
        .portfolio-item {
            background: white;
            border-radius: 15px;
            overflow: hidden;
            box-shadow: var(--shadow);
            transition: var(--transition);
        }
        
        .portfolio-item:hover {
            transform: translateY(-10px);
        }
        
        .portfolio-img {
            height: 220px;
            background: linear-gradient(45deg, var(--primary), var(--secondary));
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-size: 3rem;
        }
        
        .portfolio-content {
            padding: 25px;
        }
        
        .portfolio-tags {
            display: flex;
            flex-wrap: wrap;
            gap: 8px;
            margin-top: 15px;
        }
        
        .tag {
            background: rgba(108, 99, 255, 0.1);
            color: var(--primary);
            padding: 5px 12px;
            border-radius: 50px;
            font-size: 0.8rem;
            font-weight: 500;
        }
        
        /* Contact Section */
        .contact-content {
            display: flex;
            gap: 50px;
        }
        
        .contact-info {
            flex: 1;
        }
        
        .contact-form {
            flex: 1;
        }
        
        .contact-item {
            display: flex;
            align-items: center;
            margin-bottom: 30px;
        }
        
        .contact-icon {
            width: 60px;
            height: 60px;
            background: linear-gradient(45deg, var(--primary), var(--primary-dark));
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-size: 1.5rem;
            margin-right: 20px;
        }
        
        .form-group {
            margin-bottom: 25px;
        }
        
        .form-control {
            width: 100%;
            padding: 15px;
            border: 1px solid #ddd;
            border-radius: 10px;
            font-family: 'Poppins', sans-serif;
            transition: var(--transition);
        }
        
        .form-control:focus {
            outline: none;
            border-color: var(--primary);
            box-shadow: 0 0 0 3px rgba(108, 99, 255, 0.1);
        }
        
        textarea.form-control {
            min-height: 150px;
            resize: vertical;
        }
        
        /* Footer */
        footer {
            background: var(--dark);
            color: white;
            padding: 70px 0 30px;
        }
        
        .footer-content {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 40px;
        }
        
        .social-links {
            display: flex;
            gap: 20px;
        }
        
        .social-link {
            width: 40px;
            height: 40px;
            background: rgba(255, 255, 255, 0.1);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            text-decoration: none;
            transition: var(--transition);
        }
        
        .social-link:hover {
            background: var(--primary);
            transform: translateY(-5px);
        }
        
        .copyright {
            text-align: center;
            padding-top: 30px;
            border-top: 1px solid rgba(255, 255, 255, 0.1);
            color: var(--gray);
            font-size: 0.9rem;
        }
        
        /* Dialog Styles - Fixed */
        .dialog-backdrop {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(0, 0, 0, 0.7);
            display: none;
            justify-content: center;
            align-items: center;
            z-index: 2000;
            opacity: 0;
            transition: opacity 0.3s ease;
        }
        
        .dialog-backdrop.active {
            display: flex;
            opacity: 1;
        }
        
        .dialog-container {
            background: white;
            border-radius: 15px;
            width: 90%;
            max-width: 600px;
            max-height: 80vh;
            overflow-y: auto;
            box-shadow: 0 20px 60px rgba(0,0,0,0.3);
            animation: dialogSlideIn 0.4s ease;
            transform: translateY(20px);
        }
        
        @keyframes dialogSlideIn {
            from {
                opacity: 0;
                transform: translateY(40px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }
        
        .dialog-header {
            padding: 20px 30px;
            border-bottom: 1px solid #eee;
            display: flex;
            justify-content: space-between;
            align-items: center;
            background: linear-gradient(to right, var(--primary), var(--primary-dark));
            color: white;
        }
        
        .dialog-header h2 {
            margin: 0;
            color: white;
        }
        
        .dialog-header h2:after {
            display: none;
        }
        
        .dialog-body {
            padding: 30px;
        }
        
        .dialog-footer {
            padding: 20px 30px;
            border-top: 1px solid #eee;
            text-align: right;
        }
        
        .close-btn {
            background: rgba(255, 255, 255, 0.2);
            border: none;
            width: 36px;
            height: 36px;
            border-radius: 50%;
            color: white;
            font-size: 20px;
            cursor: pointer;
            display: flex;
            align-items: center;
            justify-content: center;
            transition: var(--transition);
        }
        
        .close-btn:hover {
            background: rgba(255, 255, 255, 0.3);
            transform: rotate(90deg);
        }
        
        .dialog-category {
            display: inline-block;
            background: rgba(108, 99, 255, 0.1);
            color: var(--primary);
            padding: 5px 15px;
            border-radius: 50px;
            font-size: 0.9rem;
            font-weight: 500;
            margin-bottom: 15px;
        }
        
        .dialog-image {
            width: 100%;
            height: 250px;
            background: linear-gradient(45deg, var(--primary), var(--secondary));
            border-radius: 10px;
            margin-bottom: 20px;
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-size: 4rem;
        }
        
        .dialog-technologies {
            display: flex;
            flex-wrap: wrap;
            gap: 10px;
            margin: 20px 0;
        }
        
        .dialog-tech-tag {
            background: rgba(108, 99, 255, 0.1);
            color: var(--primary);
            padding: 8px 16px;
            border-radius: 50px;
            font-size: 0.9rem;
            font-weight: 500;
        }
        
        /* Responsive Design */
        @media (max-width: 992px) {
            h1 {
                font-size: 2.8rem;
            }
            
            h2 {
                font-size: 2.2rem;
            }
            
            .hero-content, .about-content, .contact-content {
                flex-direction: column;
            }
            
            .hero-text, .about-text, .contact-info {
                padding-right: 0;
                margin-bottom: 50px;
            }
            
            .dialog-container {
                width: 95%;
            }
        }
        
        @media (max-width: 768px) {
            .nav-links {
                position: fixed;
                top: 80px;
                left: -100%;
                width: 100%;
                height: calc(100vh - 80px);
                background: white;
                flex-direction: column;
                align-items: center;
                justify-content: flex-start;
                padding-top: 50px;
                transition: var(--transition);
            }
            
            .nav-links.active {
                left: 0;
            }
            
            .nav-links li {
                margin: 15px 0;
            }
            
            .mobile-menu-btn {
                display: block;
            }
            
            .portfolio-grid {
                grid-template-columns: 1fr;
            }
        }
        
        @media (max-width: 576px) {
            h1 {
                font-size: 2.2rem;
            }
            
            h2 {
                font-size: 1.8rem;
            }
            
            section {
                padding: 70px 0;
            }
            
            .btn {
                display: block;
                width: 100%;
                margin-bottom: 15px;
                text-align: center;
            }
            
            .btn-secondary {
                margin-left: 0;
            }
            
            .dialog-header {
                padding: 15px 20px;
            }
            
            .dialog-body {
                padding: 20px;
            }
            
            .dialog-footer {
                padding: 15px 20px;
            }
        }
    </style>
</head>
<body>
    <!-- Header & Navigation -->
    <header id="header">
        <div class="container">
            <nav>
                <a href="#home" class="logo">Port<span>folio</span></a>
                <button class="mobile-menu-btn" id="mobileMenuBtn">
                    <i class="fas fa-bars"></i>
                </button>
                <ul class="nav-links" id="navLinks">
                    <li><a href="#home">Home</a></li>
                    <li><a href="#about">About</a></li>
                    <li><a href="#portfolio">Portfolio</a></li>
                    <li><a href="#contact">Contact</a></li>
                </ul>
            </nav>
        </div>
    </header>

    <!-- Hero Section -->
    <section class="hero" id="home">
        <div class="container">
            <div class="hero-content">
                <div class="hero-text">
                    <h1>Hi, I'm <span class="highlight">Krismar C. Gonzaga</span></h1>
                    <h2>Full-Stack Developer & UI/UX Designer</h2>
                    <p class="tagline">I create beautiful, functional digital experiences that solve real-world problems and drive business growth. With over 3 years of experience in web and mobile development.</p>
                    <a href="#portfolio" class="btn">View My Work</a>
                    <a href="#contact" class="btn btn-secondary">Hire Me</a>
                </div>
                <div class="hero-image">
                    <!-- Placeholder for profile image -->
                    <div style="width: 400px; height: 400px; background: linear-gradient(45deg, var(--primary), var(--secondary)); border-radius: 50%; display: flex; align-items: center; justify-content: center; color: white; font-size: 5rem;">
                        <img src="https://scontent.fcgy3-1.fna.fbcdn.net/v/t39.30808-6/480583152_2050718702021145_3503346111269697354_n.jpg?_nc_cat=107&ccb=1-7&_nc_sid=a5f93a&_nc_eui2=AeFDS4a7NdomKrX6OkYaf_218r6M1fljngXyvozV-WOeBX6w413b4cP-_BiWysQ5647OL5hCwUq0bHfxtjs5N_6k&_nc_ohc=_WBEpnD8GDsQ7kNvwH6vjwV&_nc_oc=Admx0t7mjqpYZPHlRdr9G266guFtywDeP6igrCVv0WISrxYg-9RfrcC7OQsMcV-LS30&_nc_zt=23&_nc_ht=scontent.fcgy3-1.fna&_nc_gid=3FPfFrcJPpiaG-s5EQ-Kbg&oh=00_Afn5uipaGwkm14CFNBn23HZ5Pc32VIAiUKmwh0KtSGYcoQ&oe=6943FCDC" alt="Krismar C. Gonzaga" style="width: 100%; height: 100%; border-radius: 50%; object-fit: cover;">
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- About Section -->
    <section class="about" id="about">
        <div class="container">
            <h2>About Me</h2>
            <div class="about-content">
                <div class="about-text">
                    <p>I'm a passionate full-stack developer specializing in creating exceptional digital experiences. My expertise spans across both frontend and backend technologies, allowing me to build complete, scalable solutions.</p>
                    <p>My approach combines technical expertise with a keen eye for design, ensuring that every project not only functions flawlessly but also provides an intuitive and engaging user experience.</p>
                    <p>When I'm not coding, you can find me exploring new technologies, contributing to open-source projects, or sharing knowledge through tech blogs and workshops.</p>
                </div>
                <div class="about-stats">
                    <?php foreach ($skills as $skill => $percentage): ?>
                    <div class="skill-item">
                        <div class="skill-header">
                            <span class="skill-name"><?php echo $skill; ?></span>
                            <span class="skill-percentage"><?php echo $percentage; ?>%</span>
                        </div>
                        <div class="skill-bar">
                            <div class="skill-progress" data-width="<?php echo $percentage; ?>"></div>
                        </div>
                    </div>
                    <?php endforeach; ?>
                </div>
            </div>
        </div>
    </section>

    <!-- Portfolio Section -->
    <section class="portfolio" id="portfolio">
        <div class="container">
            <h2>My Portfolio</h2>
            <div class="portfolio-filter">
                <button class="filter-btn active" data-filter="all">All</button>
                <button class="filter-btn" data-filter="web">Web Development</button>
                <button class="filter-btn" data-filter="mobile">Mobile Development</button>
                <button class="filter-btn" data-filter="design">Design</button>
                <button class="filter-btn" data-filter="data">Data Science</button>
            </div>
            <div class="portfolio-grid">
                <?php foreach ($portfolio_items as $item): 
                    // Determine category class for filtering
                    $category_class = strtolower(str_replace(' ', '-', $item['category']));
                    if (strpos($category_class, 'web') !== false) $filter = 'web';
                    elseif (strpos($category_class, 'mobile') !== false) $filter = 'mobile';
                    elseif (strpos($category_class, 'design') !== false) $filter = 'design';
                    elseif (strpos($category_class, 'data') !== false) $filter = 'data';
                    else $filter = 'other';
                    
                    // Determine icon based on category
                    $icon = 'fa-code';
                    if ($filter === 'mobile') $icon = 'fa-mobile-alt';
                    if ($filter === 'design') $icon = 'fa-paint-brush';
                    if ($filter === 'data') $icon = 'fa-chart-line';
                ?>
                <div class="portfolio-item" data-category="<?php echo $filter; ?>">
                    <div class="portfolio-img" style="
                        background-image: 
                            linear-gradient(45deg, 
                                <?php echo $filter === 'web' ? '#6C63FF' : ($filter === 'mobile' ? 'rgba(255, 101, 132, 0.8)' : ($filter === 'design' ? '#36D1DC' : '#5B86E5')); ?>, 
                                <?php echo $filter === 'web' ? '#554fd8' : ($filter === 'mobile' ? 'rgba(255, 77, 109, 0.8)' : ($filter === 'design' ? '#5B86E5' : '#36D1DC')); ?>
                            ), 
                            url('<?php 
                                // Determine image based on project title
                                $image_file = 'images/default.jpg';
                                
                                if ($item['title'] === 'Mobile To_Do_List App') {
                                    $image_file = 'images/ToDoList.jpg';
                                } elseif ($item['title'] === 'Bodega') {
                                    $image_file = 'images/Bodega.jpg';
                                } elseif ($item['title'] === 'Church Management System') {
                                    $image_file = 'images/sjpl.png';
                                } elseif ($item['title'] === 'Brand Identity Design') {
                                    $image_file = 'images/figma.jpg';
                                } elseif ($item['title'] === 'Data Visualization Dashboard') {
                                    $image_file = 'images/data-dashboard.jpg';
                                } elseif ($item['title'] === 'Social Media API') {
                                    $image_file = 'images/api.jpg';
                                } elseif ($item['title'] === 'Responsive Corporate Website') {
                                    $image_file = 'images/corporate-website.jpg';
                                }
                                echo $image_file;
                            ?>');
                        background-size: cover; 
                        background-blend-mode: overlay;
                    ">
                        <i class="fas <?php echo $icon; ?>"></i>
                    </div>
                    <div class="portfolio-content">
                        <h3><?php echo $item['title']; ?></h3>
                        <p class="portfolio-category"><?php echo $item['category']; ?></p>
                        <p><?php echo substr($item['description'], 0, 100); ?>...</p>
                        <div class="portfolio-tags">
                            <?php foreach ($item['technologies'] as $tech): ?>
                            <span class="tag"><?php echo $tech; ?></span>
                            <?php endforeach; ?>
                        </div>
                        <button class="btn view-project-btn" 
                                data-github-link="<?php echo $item['link']; ?>"
                                onclick="window.open('<?php echo $item['link']; ?>', '_blank')">
                            <i class="fab fa-github"></i> View Code
                        </button>
                        <style> 
                            .view-project-btn {
                                margin-top: 15px;
                                background: linear-gradient(to right, var(--dark), var(--dark));
                            }
                            .view-project-btn:hover {
                                background: linear-gradient(to right, var(--primary), var(--secondary));
                            }   
                        </style>
                    </div>
                </div>
                <?php endforeach; ?>
            </div>
        </div>
    </section>

    <!-- Project Details Dialog -->
    <div class="dialog-backdrop" id="projectDialog">
        <div class="dialog-container" role="dialog" aria-modal="true">
            <div class="dialog-header">
                <h2 id="dialogTitle">Project Title</h2>
                <button class="close-btn" id="closeDialog">&times;</button>
            </div>
            <div class="dialog-body">
                <span class="dialog-category" id="dialogCategory">Category</span>
                <div class="dialog-image" id="dialogImage">
                    <i class="fas fa-code" id="dialogIcon"></i>
                </div>
                <p id="dialogDescription">Project description will appear here.</p>
                
                <h3 style="margin-top: 25px; margin-bottom: 15px;">Technologies Used</h3>
                <div class="dialog-technologies" id="dialogTechnologies">
                    <!-- Technologies will be inserted here -->
                </div>
            </div>
            <div class="dialog-footer">
                <button class="btn" id="cancelBtn">Close</button>
            </div>
        </div>
    </div>

    <!-- Contact Section -->
    <section class="contact" id="contact">
        <div class="container">
            <h2>Get In Touch</h2>
            <div class="contact-content">
                <div class="contact-info">
                    <div class="contact-item">
                        <div class="contact-icon">
                            <i class="fas fa-map-marker-alt"></i>
                        </div>
                        <div>
                            <h3>Location</h3>
                            <p>P-8, Laligan, Valencia City, Bukidnon, Mindnao, Philippines</p>
                        </div>
                    </div>
                    <div class="contact-item">
                        <div class="contact-icon">
                            <i class="fas fa-envelope"></i>
                        </div>
                        <div>
                            <h3>Email</h3>
                            <p>krismargonz@gmail.com</p>
                        </div>
                    </div>
                    <div class="contact-item">
                        <div class="contact-icon">
                            <i class="fas fa-phone"></i>
                        </div>
                        <div>
                            <h3>Phone</h3>
                            <p>+639364294702</p>
                        </div>
                    </div>
                    <div class="contact-item">
                        <div class="contact-icon">
                            <i class="fas fa-clock"></i>
                        </div>
                        <div>
                            <h3>Availability</h3>
                            <p>Available for freelance work</p>
                        </div>
                    </div>
                </div>
                <div class="contact-form">
                    <?php if (!empty($contact_message)): ?>
                        <?php echo $contact_message; ?>
                    <?php endif; ?>
                    
                </div>
            </div>
        </div>
    </section>

    <!-- Footer -->
    <footer>
        <div class="container">
            <div class="footer-content">
                <div class="logo" style="color: white;">Port<span>folio</span></div>
                <div class="social-links">
                    <a href="https://github.com/Krismar-Gonzaga" class="social-link"><i class="fab fa-github"></i></a>
                    <a href="https://www.linkedin.com/in/krismar-gonzaga-851b99285/" class="social-link"><i class="fab fa-linkedin-in"></i></a>
                    <a href="https://www.facebook.com/krismar.gonzaga/" class="social-link"><i class="fab fa-facebook-f"></i></a>
                </div>
            </div>
            <div class="copyright">
                <p>&copy; <?php echo date('Y'); ?> Krismar C. Gonzaga. All rights reserved.</p>
            </div>
        </div>
    </footer>

    <script>
        // Mobile menu toggle
        const mobileMenuBtn = document.getElementById('mobileMenuBtn');
        const navLinks = document.getElementById('navLinks');
        
        mobileMenuBtn.addEventListener('click', () => {
            navLinks.classList.toggle('active');
            mobileMenuBtn.innerHTML = navLinks.classList.contains('active') 
                ? '<i class="fas fa-times"></i>' 
                : '<i class="fas fa-bars"></i>';
        });
        
        // Close mobile menu when clicking on a link
        document.querySelectorAll('.nav-links a').forEach(link => {
            link.addEventListener('click', () => {
                navLinks.classList.remove('active');
                mobileMenuBtn.innerHTML = '<i class="fas fa-bars"></i>';
            });
        });
        
        // Header scroll effect
        window.addEventListener('scroll', () => {
            const header = document.getElementById('header');
            if (window.scrollY > 100) {
                header.classList.add('header-scrolled');
            } else {
                header.classList.remove('header-scrolled');
            }
        });
        
        // Portfolio filtering
        document.querySelectorAll('.filter-btn').forEach(button => {
            button.addEventListener('click', () => {
                // Update active button
                document.querySelectorAll('.filter-btn').forEach(btn => {
                    btn.classList.remove('active');
                });
                button.classList.add('active');
                
                // Filter items
                const filter = button.getAttribute('data-filter');
                document.querySelectorAll('.portfolio-item').forEach(item => {
                    if (filter === 'all' || item.getAttribute('data-category') === filter) {
                        item.style.display = 'block';
                    } else {
                        item.style.display = 'none';
                    }
                });
            });
        });
        
        // Animate skill bars on scroll
        function animateSkillBars() {
            const skillBars = document.querySelectorAll('.skill-progress');
            skillBars.forEach(bar => {
                const width = bar.getAttribute('data-width');
                if (isElementInViewport(bar)) {
                    bar.style.width = width + '%';
                }
            });
        }
        
        function isElementInViewport(el) {
            const rect = el.getBoundingClientRect();
            return (
                rect.top <= (window.innerHeight || document.documentElement.clientHeight) &&
                rect.bottom >= 0
            );
        }
        
        // Initial animation for skill bars
        window.addEventListener('load', animateSkillBars);
        window.addEventListener('scroll', animateSkillBars);
        
        // Smooth scrolling for anchor links
        document.querySelectorAll('a[href^="#"]').forEach(anchor => {
            anchor.addEventListener('click', function(e) {
                e.preventDefault();
                
                const targetId = this.getAttribute('href');
                if (targetId === '#') return;
                
                const targetElement = document.querySelector(targetId);
                if (targetElement) {
                    window.scrollTo({
                        top: targetElement.offsetTop - 80,
                        behavior: 'smooth'
                    });
                }
            });
        });

        // Project Dialog Functionality
        const projectDialog = document.getElementById('projectDialog');
        const dialogTitle = document.getElementById('dialogTitle');
        const dialogCategory = document.getElementById('dialogCategory');
        const dialogDescription = document.getElementById('dialogDescription');
        const dialogTechnologies = document.getElementById('dialogTechnologies');
        const dialogImage = document.getElementById('dialogImage');
        const dialogIcon = document.getElementById('dialogIcon');
        const closeDialogBtn = document.getElementById('closeDialog');
        const cancelBtn = document.getElementById('cancelBtn');

        // Open dialog when clicking "View Project" buttons
        document.querySelectorAll('.view-project-btn').forEach(button => {
            button.addEventListener('click', function() {
                // Get project data from button attributes
                const title = this.getAttribute('data-title');
                const category = this.getAttribute('data-category');
                const description = this.getAttribute('data-description');
                const technologies = JSON.parse(this.getAttribute('data-technologies'));
                const icon = this.getAttribute('data-icon');
                const color = this.getAttribute('data-color');
                
                // Update dialog content
                dialogTitle.textContent = title;
                dialogCategory.textContent = category;
                dialogDescription.textContent = description;
                dialogIcon.className = `fas ${icon}`;
                dialogImage.style.background = `linear-gradient(45deg, ${color}, ${color}DD)`;
                
                // Clear and update technologies
                dialogTechnologies.innerHTML = '';
                technologies.forEach(tech => {
                    const techTag = document.createElement('span');
                    techTag.className = 'dialog-tech-tag';
                    techTag.textContent = tech;
                    dialogTechnologies.appendChild(techTag);
                });
                
                // Show dialog
                projectDialog.classList.add('active');
                document.body.style.overflow = 'hidden'; // Prevent scrolling
            });
        });

        // Close dialog function
        function closeProjectDialog() {
            projectDialog.classList.remove('active');
            document.body.style.overflow = 'auto'; // Re-enable scrolling
        }

        // Close on X button
        closeDialogBtn.addEventListener('click', closeProjectDialog);
        
        // Close on Cancel button
        cancelBtn.addEventListener('click', closeProjectDialog);
        
        // Close on backdrop click
        projectDialog.addEventListener('click', (e) => {
            if (e.target === projectDialog) closeProjectDialog();
        });
        
        // Close with Escape key
        document.addEventListener('keydown', (e) => {
            if (e.key === 'Escape' && projectDialog.classList.contains('active')) {
                closeProjectDialog();
            }
        });
    </script>
</body>
</html>