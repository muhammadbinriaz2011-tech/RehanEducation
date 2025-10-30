<?php
// Database credentials
$host = 'localhost';
$dbname = 'dbsgoagrj6pgka';
$username = 'upgujcx3pqchs';
$password = 'bo66b5bdpsxn';

// Connect to DB
$pdo = null;
try {
    $pdo = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8mb4", $username, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    // For production, log error instead of displaying
    // die("Connection failed: " . $e->getMessage());
}

// Handle contact form submission
$form_message = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['contact_form'])) {
    $name = trim($_POST['name'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $message = trim($_POST['message'] ?? '');

    if ($name && filter_var($email, FILTER_VALIDATE_EMAIL) && $message) {
        if ($pdo) {
            $stmt = $pdo->prepare("INSERT INTO messages (name, email, message) VALUES (?, ?, ?)");
            $stmt->execute([$name, $email, $message]);
            $form_message = '<p style="color:green;">Thank you! Your message has been sent.</p>';
        } else {
            $form_message = '<p style="color:red;">Database error. Please try again later.</p>';
        }
    } else {
        $form_message = '<p style="color:red;">Please fill in all fields correctly.</p>';
    }
}

// Determine current page
$page = $_GET['page'] ?? 'home';
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
    <title>Rehan.Education Clone</title>
    <style>
        /* === Base Styles === */
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            line-height: 1.6;
            color: #333;
            background-color: #f9f9fc;
        }
        a { text-decoration: none; color: #2563eb; }
        ul { list-style: none; }
        .container { width: 90%; max-width: 1200px; margin: 0 auto; padding: 20px; }

        /* === Header & Nav === */
        header {
            background: white;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
            position: sticky;
            top: 0;
            z-index: 100;
        }
        nav {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 15px 0;
        }
        .logo { font-size: 1.5rem; font-weight: bold; color: #1e40af; }
        .nav-links {
            display: flex;
            gap: 20px;
        }
        .nav-links a {
            color: #1e3a8a;
            font-weight: 500;
            transition: color 0.2s;
        }
        .nav-links a:hover { color: #2563eb; }

        /* === Sections === */
        section { margin: 40px 0; padding: 30px; background: white; border-radius: 12px; box-shadow: 0 4px 12px rgba(0,0,0,0.05); }
        h1 { font-size: 2.5rem; margin-bottom: 20px; color: #1e3a8a; }
        h2 { font-size: 2rem; margin: 25px 0 15px; color: #1e40af; }
        p { margin-bottom: 15px; }
        .features { display: grid; grid-template-columns: repeat(auto-fit, minmax(250px, 1fr)); gap: 20px; margin-top: 20px; }
        .feature-box {
            padding: 20px;
            background: #eff6ff;
            border-radius: 10px;
            text-align: center;
        }

        /* === Contact Form === */
        .form-group { margin-bottom: 15px; }
        .form-group label { display: block; margin-bottom: 5px; font-weight: 500; }
        .form-group input,
        .form-group textarea {
            width: 100%;
            padding: 10px;
            border: 1px solid #ccc;
            border-radius: 6px;
            font-family: inherit;
        }
        .form-group textarea { height: 120px; resize: vertical; }
        button {
            background: #2563eb;
            color: white;
            border: none;
            padding: 12px 24px;
            border-radius: 6px;
            cursor: pointer;
            font-size: 1rem;
            transition: background 0.2s;
        }
        button:hover { background: #1d4ed8; }

        /* === Footer === */
        footer {
            text-align: center;
            padding: 20px;
            color: #64748b;
            font-size: 0.9rem;
        }

        /* === Responsive === */
        @media (max-width: 768px) {
            .nav-links { display: none; } /* For simplicity; in real app, add mobile menu */
            h1 { font-size: 2rem; }
            h2 { font-size: 1.6rem; }
        }
    </style>
</head>
<body>

<header>
    <div class="container">
        <nav>
            <div class="logo">Rehan.Education</div>
            <ul class="nav-links">
                <li><a href="?page=home">Home</a></li>
                <li><a href="?page=curriculum">Curriculum</a></li>
                <li><a href="?page=facilitators">Facilitators</a></li>
                <li><a href="?page=contact">Contact</a></li>
            </ul>
        </nav>
    </div>
</header>

<main class="container">
<?php if ($page === 'home'): ?>
    <section>
        <h1>Digital Mastery for a Connected World</h1>
        <p>An empowering program designed for teens to unlock their digital potential, harness AI, and become future-ready educators and innovators.</p>

        <div class="features">
            <div class="feature-box">
                <h3>AI-Enabled Education</h3>
                <p>Learn with intelligent tools that adapt to your pace and style.</p>
            </div>
            <div class="feature-box">
                <h3>Digital Skills Acquisition</h3>
                <p>Master coding, content creation, data literacy, and more.</p>
            </div>
            <div class="feature-box">
                <h3>Online Teaching Proficiency</h3>
                <p>Turn knowledge into impact by teaching others globally.</p>
            </div>
        </div>

        <h2>Contact Us</h2>
        <p>📞 Call/WhatsApp: <a href="https://wa.me/447418359852">+44 7418 359852</a></p>
        <p>
            Follow us: 
            <a href="https://facebook.com" target="_blank">Facebook</a> |
            <a href="https://instagram.com" target="_blank">Instagram</a> |
            <a href="https://twitter.com" target="_blank">Twitter/X</a>
        </p>
    </section>

<?php elseif ($page === 'curriculum'): ?>
    <section>
        <h1>Curriculum</h1>
        <p>Our innovative curriculum blends cutting-edge digital skills with AI proficiency and online teaching methodologies:</p>
        <ul>
            <li><strong>Module 1:</strong> Foundations of Digital Literacy</li>
            <li><strong>Module 2:</strong> AI Tools for Learning & Creativity</li>
            <li><strong>Module 3:</strong> Building & Monetizing Online Courses</li>
            <li><strong>Module 4:</strong> Ethics, Safety, and Digital Citizenship</li>
            <li><strong>Capstone Project:</strong> Launch your own micro-course to real learners</li>
        </ul>
        <p>Designed for teens aged 13–18, this program prepares students to impact lives and achieve financial independence through digital mastery.</p>
    </section>

<?php elseif ($page === 'facilitators'): ?>
    <section>
        <h1>Meet Our Facilitators</h1>
        <p>Our team of passionate educators and tech mentors guide students every step of the way.</p>

        <h2>Rehan Ahmed</h2>
        <p>Founder & Lead Educator | AI in Education Specialist</p>
        <p><a href="https://twitter.com" target="_blank">Twitter</a> | <a href="https://linkedin.com" target="_blank">LinkedIn</a></p>

        <h2>Sarah Khan</h2>
        <p>Digital Curriculum Designer | Former EdTech Product Lead</p>
        <p><a href="https://instagram.com" target="_blank">Instagram</a></p>

        <h2>James Wilson</h2>
        <p>AI & Coding Mentor | Youth Tech Advocate</p>
        <p><a href="https://github.com" target="_blank">GitHub</a></p>
    </section>

<?php elseif ($page === 'contact'): ?>
    <section>
        <h1>Contact Us</h1>
        <p>Email: <a href="mailto:hello@rehan.education">hello@rehan.education</a></p>
        <p>Phone/WhatsApp: <a href="https://wa.me/447418359852">+44 7418 359852</a></p>
        <p>Address: London, United Kingdom</p>

        <h2>Send us a message</h2>
        <?= $form_message ?>
        <form method="POST">
            <input type="hidden" name="contact_form" value="1">
            <div class="form-group">
                <label for="name">Name</label>
                <input type="text" id="name" name="name" required>
            </div>
            <div class="form-group">
                <label for="email">Email</label>
                <input type="email" id="email" name="email" required>
            </div>
            <div class="form-group">
                <label for="message">Message</label>
                <textarea id="message" name="message" required></textarea>
            </div>
            <button type="submit">Send Message</button>
        </form>
    </section>

<?php else: ?>
    <section>
        <h1>404 - Page Not Found</h1>
        <p><a href="?page=home">Go to Home</a></p>
    </section>
<?php endif; ?>
</main>

<footer>
    <div class="container">
        &copy; <?= date('Y') ?> Rehan.Education Clone. For educational purposes only.
    </div>
</footer>

</body>
</html>
