<!DOCTYPE html>
<html>
<head>
    <title>Student Registration Portal</title>
    <link rel="stylesheet" href="style.css">
    <link rel="stylesheet" href="https://unpkg.com/aos@2.3.4/dist/aos.css">
</head>

<body>
    <!-- PRELOADER -->

<div id="preloader">

    <div class="loader"></div>

    <h2>Loading Student Portal...</h2>

</div>
    <button id="darkModeBtn" class="dark-btn">
    🌙 Dark Mode
</button>
<nav class="navbar">

    <div class="logo">
        🎓 Student Portal
    </div>

    <ul>

        <li><a href="#home">Home</a></li>

        <li><a href="#about">About</a></li>

        <li><a href="#tech">Technology</a></li>

        <li><a href="#features">Features</a></li>

        <li><a href="#contact">Contact</a></li>

    </ul>

</nav>

<div class="hero" id="home">

    <div class="hero-content">

        <h1>🎓 Student Registration Portal</h1>

        <p>
            Smart • Secure • Fast Registration Management System
        </p>

        <div class="buttons">

            <a href="login.php" class="btn">
                👨‍🎓 Student Login
            </a>

            <a href="register.php" class="btn">
                📝 Student Register
            </a>

            <a href="admin_login.php" class="btn">
                👨‍💼 Admin Login
            </a>

        </div>

    </div>

</div>
<section class="about" id="about" data-os="fade-up">

    <h2>About Project</h2>

    <p>
        Student Registration Portal is a web-based application
        developed using HTML, CSS, JavaScript, PHP and MySQL.
        It provides secure student registration, login,
        admin management, analytics dashboard,
        PDF reports and Excel export.
    </p>

</section>
<footer class="footer" id="contact">

    <h2>Student Registration Portal</h2>

    <p>
        Developed by <strong>Shahid Khan</strong>
    </p>

    <p>
        📧 shahid@gmail.com |
        📱 +91 7411030938
    </p>

    <p>
        © 2026 Student Registration Portal.
        All Rights Reserved.
    </p>

</footer>
<script>

const btn = document.getElementById("darkModeBtn");

btn.onclick = function(){

    document.body.classList.toggle("dark");

    if(document.body.classList.contains("dark")){

        btn.innerHTML="☀ Light Mode";

    }else{

        btn.innerHTML="🌙 Dark Mode";

    }

}

</script>
<!-- ================= CONTACT ================= -->

<section id="contact" class="contact" data-os="fade-left">

    <h2>Contact Developer</h2>

    <p>
        Have questions or want to collaborate?
        Feel free to contact me.
    </p>

    <div class="contact-box">

        <div class="contact-item">
            📧
            <h3>Email</h3>
            <p>shahid@example.com</p>
        </div>

        <div class="contact-item">
            📱
            <h3>Phone</h3>
            <p>+91 7411030938</p>
        </div>

        <div class="contact-item">
            💻
            <h3>GitHub</h3>
            <a href="#" target="_blank">Coming Soon</a>
        </div>

    </div>

</section>

<footer>

    <h3>Student Registration Portal</h3>

    <p>
        Developed by <strong>Shahid Khan</strong>
    </p>

    <p>
        © 2026 All Rights Reserved.
    </p>

</footer>
<script>

const counters=document.querySelectorAll('.counter');

counters.forEach(counter=>{

const update=()=>{

const target=+counter.getAttribute('data-target');

const count=+counter.innerText;

const increment=target/100;

if(count<target){

counter.innerText=Math.ceil(count+increment);

setTimeout(update,20);

}else{

counter.innerText=target+"+";

}

}

update();

});

</script>
<script>

window.onload=function(){

setTimeout(function(){

document.getElementById("preloader").style.display="none";

},1000);

}

</script>
<script src="https://unpkg.com/aos@2.3.4/dist/aos.js"></script>

<script>
AOS.init({
    duration:1000,
    once:true
});
</script>
<button id="topBtn" onclick="topFunction()">⬆</button>
<script>

let topBtn=document.getElementById("topBtn");

window.onscroll=function(){

if(document.documentElement.scrollTop>300){

topBtn.style.display="block";

}else{

topBtn.style.display="none";

}

}

function topFunction(){

window.scrollTo({

top:0,

behavior:"smooth"

});

}

</script>
</body>
</html>

<section class="features" id="features" data-os="fade-right">

    <h2>Project Features</h2>

    <div class="feature-grid">

        <div class="feature-card">
            <h3>👨‍🎓 Student Registration</h3>
            <p>Students can register securely with photo upload.</p>
        </div>

        <div class="feature-card">
            <h3>🔐 Secure Login</h3>
            <p>Student and Admin login with authentication.</p>
        </div>

        <div class="feature-card">
            <h3>📊 Admin Dashboard</h3>
            <p>Manage, search, edit and delete student records.</p>
        </div>

        <div class="feature-card">
            <h3>📄 PDF Export</h3>
            <p>Generate printable student reports instantly.</p>
        </div>

        <div class="feature-card">
            <h3>📈 Excel Export</h3>
            <p>Export all student records to Excel.</p>
        </div>

        <div class="feature-card">
            <h3>📉 Analytics</h3>
            <p>Interactive charts showing registrations and courses.</p>
        </div>

    </div>

</section>
<section class="stats">

    <div class="stat-box">
        <h2 class="counter" data-target="500">0</h2>
        <p>Students</p>
    </div>

    <div class="stat-box">
        <h2 class="counter" data-target="15">0</h2>
        <p>Courses</p>
    </div>

    <div class="stat-box">
        <h2 class="counter" data-target="100">0</h2>
        <p>Success Rate</p>
    </div>

    <div class="stat-box">
        <h2 class="counter" data-target="24">0</h2>
        <p>Support</p>
    </div>

</section>
<!-- ABOUT SECTION -->

<section id="about" class="about"  >

    <h2>Why Choose Our Portal?</h2>

    <p class="about-text">
        Our Student Registration Portal provides a modern, secure and user-friendly
        platform for managing student registrations efficiently.
    </p>

    <div class="about-grid">

        <div class="card">
            <h3>🔒 Secure Login</h3>
            <p>Protected authentication for both students and administrators.</p>
        </div>

        <div class="card">
            <h3>⚡ Fast Registration</h3>
            <p>Students can register within minutes using a clean interface.</p>
        </div>

        <div class="card">
            <h3>📊 Admin Dashboard</h3>
            <p>Manage students, export PDF/Excel reports and monitor registrations.</p>
        </div>

        <div class="card">
            <h3>📱 Responsive Design</h3>
            <p>Works smoothly on desktop, tablet and mobile devices.</p>
        </div>

    </div>

</section>
<!-- ================= TECHNOLOGIES ================= -->

<section id="technology" class="technology" data-os="zoom-in">

    <h2>Technologies Used</h2>

    <p class="tech-subtitle">
        Built using modern web technologies to deliver a secure,
        responsive and professional Student Registration System.
    </p>

    <div class="tech-grid">

        <div class="tech-card">
            <div class="tech-icon">🌐</div>
            <h3>HTML5</h3>
            <p>Semantic webpage structure.</p>
        </div>

        <div class="tech-card">
            <div class="tech-icon">🎨</div>
            <h3>CSS3</h3>
            <p>Modern responsive UI design.</p>
        </div>

        <div class="tech-card">
            <div class="tech-icon">⚙️</div>
            <h3>PHP</h3>
            <p>Backend logic and authentication.</p>
        </div>

        <div class="tech-card">
            <div class="tech-icon">🗄️</div>
            <h3>MySQL</h3>
            <p>Database management system.</p>
        </div>

        <div class="tech-card">
            <div class="tech-icon">📊</div>
            <h3>Chart.js</h3>
            <p>Interactive dashboard charts.</p>
        </div>

        <div class="tech-card">
            <div class="tech-icon">📄</div>
            <h3>FPDF</h3>
            <p>Professional PDF generation.</p>
        </div>

    </div>

