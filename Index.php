<?php
// 1. CALL THE CONNECTION FILE
include 'db_connect.php'; 

$message_sent = false;

// 2. HANDLE FORM SUBMISSION
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name = mysqli_real_escape_string($conn, $_POST['name']);
    $email = mysqli_real_escape_string($conn, $_POST['email']);
    $message = mysqli_real_escape_string($conn, $_POST['message']);

    $sql = "INSERT INTO messages (name, email, message) VALUES ('$name', '$email', '$message')";

    if ($conn->query($sql) === TRUE) {
        $message_sent = true;
    }
}

// 3. DATA ARRAYS
$courses = [
    ["title" => "BS in Information Technology", "desc" => "Focuses on software development, networking, and database management."],
    ["title" => "BS in Education", "desc" => "<strong>Majors:</strong> English and Science. Preparing the next generation of educators."],
    ["title" => "BS in Accountancy", "desc" => "Professional training in financial reporting, auditing, and tax planning."],
    ["title" => "BS in Business Administration", "desc" => "Prepares students for leadership and management roles in industry."]
];

$teachers = [
    ["name" => "Gilbert Calderon", "dept" => "Information Technology"],
    ["name" => "Lovelight Villanueva", "dept" => "Education Department"],
    ["name" => "Eghert Mijares", "dept" => "Information Technology"],
    ["name" => "Bonimar Gellangala", "dept" => "Business & Accountancy"],
    ["name" => "Felina Gerona", "dept" => "Education Department"],
    ["name" => "Eulalia Dagunan", "dept" => "Education Department"]
];

$departments = [
    ["name" => "Computer Studies", "head" => "Department Head 1"],
    ["name" => "Teacher Education", "head" => "Department Head 2"],
    ["name" => "Business & Accountancy", "head" => "Department Head 3"]
];
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>BCC - Official Website</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

    <div class="utility-bar">
        <span>Monday - Saturday, 8AM to 10PM</span>
        <span>Call us now 09123456789</span>
    </div>

    <nav class="navbar">
        <div class="logo">BCC</div>
        <ul class="nav-links">
            <li><a href="#" class="active">HOME</a></li>
            <li><a href="#about">ABOUT</a></li>
            <li><a href="#courses">COURSES</a></li>
            <li><a href="#teachers">TEACHERS</a></li>
            <li><a href="#departments">DEPARTMENT</a></li>
            <li><a href="#contact">CONTACT</a></li>
        </ul>
    </nav>

    <!-- About Section -->
    <section id="about" class="about-container">
        <div class="about-content">
            <div class="about-image">
                <img src="bcc-building.png" alt="Binalbagan Catholic College Building">
            </div>
            <div class="about-text">
                <h2>About BCC</h2>
                <p>Welcome to BCC. We are committed to providing quality education and developing students into competent, responsible, and globally competitive individuals. Our institution promotes academic excellence, leadership, and character formation.</p>
                <br>
                <p>At BCC, we believe that education is the foundation of success. Our programs are designed to equip students with practical skills, strong values, and real-world experience.</p>
            </div>
        </div>
    </section>

    <!-- Vision & Mission -->
    <section id="vision-mission" class="content-section grey-bg">
        <div class="vm-container">
            <div class="vm-box">
                <h2>Vision</h2>
                <p>A Christ-centered advocates of excellence, social justice, stewardship, and societal transformation in a rapidly changing world.</p>
            </div>
            <div class="vm-box">
                <h2>Mission</h2>
                <p>A Catholic educational institution run by the Presentation Sisters of the Blessed Virgin Mary in the Philippines, inspired by the mission of Christ and the charism of Venerable Nano Nagle that upholds Catholic ideals, and provides quality, holistic, and transformative education to 21st-century learners, delivered through relevant instruction, research, and community outreach by competent and committed educators who work in synergy for the sustainable advancement of humanity and our common home.</p>
            </div>
        </div>
    </section>

    <!-- Courses -->
    <section id="courses" class="content-section">
        <h2>Our Courses</h2>
        <div class="grid-container">
            <?php foreach ($courses as $course): ?>
                <div class="card">
                    <h3><?php echo $course['title']; ?></h3>
                    <p><?php echo $course['desc']; ?></p>
                </div>
            <?php endforeach; ?>
        </div>
    </section>

    <!-- Teachers -->
    <section id="teachers" class="content-section grey-bg">
        <h2>Our Teachers</h2>
        <div class="grid-container">
            <?php foreach ($teachers as $teacher): ?>
                <div class="card">
                    <h3><?php echo $teacher['name']; ?></h3>
                    <p><em><?php echo $teacher['dept']; ?></em></p>
                </div>
            <?php endforeach; ?>
        </div>
    </section>

    <!-- Departments -->
    <section id="departments" class="content-section">
        <h2>Academic Departments</h2>
        <div class="grid-container">
            <?php foreach ($departments as $dept): ?>
                <div class="card">
                    <h3><?php echo $dept['name']; ?></h3>
                    <p><strong>Head:</strong> <?php echo $dept['head']; ?></p>
                </div>
            <?php endforeach; ?>
        </div>
    </section>

    <!-- Contact Section -->
    <section id="contact" class="content-section grey-bg">
        <h2>Contact Us</h2>
        
        <?php if ($message_sent): ?>
            <div style="background: #d4edda; color: #155724; padding: 15px; border-radius: 8px; max-width: 800px; margin: 0 auto 20px; font-weight: bold;">
                Success! Your message has been saved to the database.
            </div>
        <?php endif; ?>

        <div class="contact-form-container">
            <form action="index.php#contact" method="POST" class="contact-form">
                <div class="form-group">
                    <label for="name">Full Name</label>
                    <input type="text" id="name" name="name" placeholder="Enter your name" required>
                </div>
                <div class="form-group">
                    <label for="email">Email Address</label>
                    <input type="email" id="email" name="email" placeholder="Enter your email" required>
                </div>
                <div class="form-group">
                    <label for="message">Message</label>
                    <textarea id="message" name="message" rows="5" placeholder="Write your message here..." required></textarea>
                </div>
                <button type="submit" class="submit-btn">Send Message</button>
            </form>
        </div>
    </section>

    <footer>
        <p>&copy; <?php echo date("Y"); ?> All Copyrights Reserved to BCC</p>
    </footer>

</body>
</html>