<?php
// You can add any PHP code or logic above here if needed
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>MNHS LABORATORY MANAGEMENT SYSTEM</title>

    <!-- Bootstrap 5 CSS (modern & lightweight) -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    
    <!-- Optional: Google Fonts (clean & professional) -->
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600&display=swap" rel="stylesheet">

    <!-- Custom Styles (replaces most of your old CSS) -->
    <style>
        /* Base styling */
        body {
            font-family: 'Poppins', sans-serif;
            background: #f8f9fa;
            margin: 0;
            padding: 0;
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            position: relative;
        }

        /* Fullscreen Slideshow Background */
        .slideshow {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            z-index: -2;
        }
        .slideshow img {
            position: absolute;
            width: 100%;
            height: 100%;
            object-fit: cover;
            opacity: 0;
            transition: opacity 1.2s ease-in-out;
        }
        .slideshow img.active {
            opacity: 1;
        }

        /* Dark overlay for readability */
        .overlay {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(0, 0, 0, 0.45);
            z-index: -1;
        }

        /* Login Card */
        .login-card {
            background: white;
            border-radius: 16px;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.15);
            padding: 2.5rem;
            width: 100%;
            max-width: 420px;
            z-index: 10;
            backdrop-filter: blur(4px);
        }

        .login-card h2 {
            font-weight: 600;
            color: #2c3e50;
            text-align: center;
            margin-bottom: 1.5rem;
            font-size: 1.5rem;
        }

        .form-control {
            border-radius: 8px;
            padding: 12px 16px;
            border: 1px solid #ced4da;
            transition: border-color 0.25s, box-shadow 0.25s;
        }
        .form-control:focus {
            border-color: #3498db;
            box-shadow: 0 0 0 0.2rem rgba(52, 152, 219, 0.2);
        }

        .btn-login {
            background: #2c3e50;
            border: none;
            padding: 12px;
            font-weight: 600;
            border-radius: 8px;
            transition: background 0.3s, transform 0.2s;
            width: 100%;
        }
        .btn-login:hover {
            background: #1a252f;
            transform: translateY(-2px);
        }

        .footer-link {
            text-align: center;
            margin-top: 1.2rem;
            font-size: 0.9rem;
        }
        .footer-link a {
            color: #3498db;
            text-decoration: none;
        }
        .footer-link a:hover {
            text-decoration: underline;
        }

        /* Responsive tweaks */
        @media (max-width: 576px) {
            .login-card {
                padding: 1.8rem;
                margin: 0 1rem;
            }
        }
    </style>
</head>
<body>

    <!-- Slideshow Background -->
    <div class="slideshow">
        <img src="uploads/mnhsbg1.jpg" alt="Background 1" class="active">
        <img src="uploads/mnhsbg2.jpg" alt="Background 2">
        <img src="uploads/mnhsbg3.jpg" alt="Background 3">
    </div>

    <div class="overlay"></div>

    <!-- Login Form -->
    <div class="login-card">
        <h2>MNHS Laboratory Management System</h2>
        <form class="frm_index">
            <div class="mb-3">
                <input 
                    type="text" 
                    class="form-control" 
                    placeholder="Username" 
                    name="username" 
                    autocomplete="off"
                    autofocus
                    required
                >
            </div>
            <div class="mb-3">
                <input 
                    type="password" 
                    class="form-control" 
                    placeholder="Password" 
                    name="password" 
                    required
                >
            </div>
            <button type="submit" class="btn btn-login">Log In</button>
        </form>

        <div class="footer-link">
            <a href="./member/login">Go to Member's Page</a>
        </div>
    </div>

    <!-- Scripts -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script src="assets/custom/js/jquery-1.11.1.min.js"></script>
    <script src="assets/toastr/js/toastr.min.js"></script>
    <script src="assets/mycustom/js/login.js"></script>

    <!-- Slideshow Logic -->
    <script>
        const images = document.querySelectorAll('.slideshow img');
        let current = 0;

        function nextSlide() {
            images[current].classList.remove('active');
            current = (current + 1) % images.length;
            images[current].classList.add('active');
        }

        setInterval(nextSlide, 5000);
    </script>

</body>
</html>