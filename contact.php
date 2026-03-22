<?php session_start(); ?>
<!DOCTYPE html>
<html lang="en">
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Contact Us | FlavorFlow Digital Recipe Book</title>
    
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    
    <link rel="stylesheet" href="css/style.css">
</head>
<body>

<nav class="navbar navbar-expand-lg navbar-light sticky-top py-3 custom-navbar">
    <div class="nav-bg-pattern"></div>
    <div class="container position-relative">
        <a class="navbar-brand fw-bold text-warning fs-3" href="index.php">🥘 FLAVORFLOW</a>
        
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="navbarNav">
            <ul class="navbar-nav mx-auto gap-3 align-items-center"> <li class="nav-item"><a class="nav-link nav-btn-final" href="index.php">Home</a></li>
                <li class="nav-item"><a class="nav-link nav-btn-final" href="recipes.php">Recipes</a></li>
                <li class="nav-item"><a class="nav-link nav-btn-final" href="collection.php">Collection</a></li>
                <li class="nav-item"><a class="nav-link nav-btn-final" href="about.php">About</a></li>
                <li class="nav-item"><a class="nav-link nav-btn-final" href="contact.php">Contact</a></li>

                <?php if(isset($_SESSION['username'])): ?>
                    <li class="nav-item ms-lg-3">
                        <span class="navbar-text text-success fw-bold p-0">
                           Hi, <?php echo $_SESSION['username']; ?>!
                        </span>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link nav-btn-final text-danger" href="logout.php">Logout</a>
                    </li>
                <?php else: ?>
                    <li class="nav-item">
                        <a class="nav-link nav-btn-final" href="auth.html">Login</a>
                    </li>
                <?php endif; ?>
            </ul>
        </div>
    </div>
</nav>

    <header class="contact-hero">
        <div class="container text-center">
            <span class="badge bg-warning text-dark px-4 py-2 rounded-pill mb-3 fw-bold shadow-sm animate__animated animate__fadeInDown">
                ✨ Let's Connect
            </span>
            <h1 class="display-3 fw-bold mb-2 animate__animated animate__fadeInUp">
                Reach Our <span class="text-warning">Culinary Team</span>
            </h1>
            <p class="lead opacity-90 animate__animated animate__fadeInUp animate__delay-1s">
                Have a recipe idea, partnership inquiry, or just want to say hello?
            </p>
        </div>
    </header>

    <div class="container contact-section-wrapper py-5">
        <div class="row justify-content-center">
            <div class="col-lg-11">
                <div class="contact-card shadow-lg animate__animated animate__zoomIn">
                    <div class="row g-0">
                        
                        <div class="col-md-5 info-panel">
                            <h2 class="fw-bold mb-4 text-dark">
                                <i class="fas fa-info-circle me-2"></i>Contact Details
                            </h2>
                            <p class="mb-5 opacity-75">
                                Our dedicated team is here to assist you with any questions.
                            </p>
                            
                            <div class="info-item mb-4 animate__animated animate__fadeInLeft">
                                <div class="icon-box shadow-sm">
                                    <i class="fas fa-phone-alt"></i>
                                </div>
                                <div>
                                    <small class="d-block text-muted-dark fw-bold">Call Us</small>
                                    <a href="tel:+94712345678" class="fw-bold text-dark text-decoration-none">+94 123456789</a>
                                </div>
                            </div>

                            <div class="info-item mb-4 animate__animated animate__fadeInLeft animate__delay-1s">
                                <div class="icon-box shadow-sm">
                                    <i class="fas fa-envelope-open-text"></i>
                                </div>
                                <div>
                                    <small class="d-block text-muted-dark fw-bold">Email Us</small>
                                    <a href="mailto:hello@flavorflow.com" class="fw-bold text-dark text-decoration-none">hello@flavorflow.com</a>
                                </div>
                            </div>

                            <div class="info-item mb-4 animate__animated animate__fadeInLeft animate__delay-2s">
                                <div class="icon-box shadow-sm">
                                    <i class="fas fa-map-marker-alt"></i>
                                </div>
                                <div>
                                    <small class="d-block text-muted-dark fw-bold">Our Location</small>
                                    <span class="fw-bold text-dark">Rajarata University, Mihintale</span>
                                </div>
                            </div>

                            <div class="mt-5 text-center animate__animated animate__fadeInUp animate__delay-3s">
                                <h6 class="fw-bold mb-4 text-dark">
                                    <i class="fas fa-share-alt me-2"></i>Follow Our Culinary Journey
                                </h6>
                                <div class="d-flex justify-content-center gap-4">
    <a href="https://www.facebook.com" target="_blank" rel="noopener noreferrer" class="social-icon-btn shadow-sm" title="Facebook">
        <i class="fab fa-facebook-f"></i>
    </a>

    <a href="https://www.instagram.com" target="_blank" rel="noopener noreferrer" class="social-icon-btn shadow-sm" title="Instagram">
        <i class="fab fa-instagram"></i>
    </a>

    <a href="https://www.whatsapp.com" target="_blank" rel="noopener noreferrer" class="social-icon-btn shadow-sm" title="WhatsApp">
        <i class="fab fa-whatsapp"></i>
    </a>

    <a href="https://www.youtube.com" target="_blank" rel="noopener noreferrer" class="social-icon-btn shadow-sm" title="YouTube">
        <i class="fab fa-youtube"></i>
    </a>
</div>
                            </div>
                        </div>

                        <div class="col-md-7 form-panel">
                            <h3 class="fw-bold mb-4 text-dark">
                                <i class="fas fa-paper-plane me-2 text-warning"></i>Send Us Your Message
                            </h3>
                            <form action="submit_contact.php" method="POST">
    <div class="row mb-3">
        <div class="col-md-6 mb-3 mb-md-0">
            <label for="name" class="form-label visually-hidden">Your Name</label>
            <div class="input-group has-validation">
                <span class="input-group-text bg-light border-0"><i class="fas fa-user text-warning"></i></span>
                <input type="text" name="full_name" class="form-control custom-input" id="name" placeholder="Your Full Name" required>
                <div class="invalid-feedback">Please enter your name.</div>
            </div>
        </div>

        <div class="col-md-6">
            <label for="email" class="form-label visually-hidden">Your Email</label>
            <div class="input-group has-validation">
                <span class="input-group-text bg-light border-0"><i class="fas fa-at text-warning"></i></span>
                <input type="email" name="email" class="form-control custom-input" id="email" placeholder="Your Email Address" required>
                <div class="invalid-feedback">Please enter a valid email address.</div>
            </div>
        </div>
    </div>

    <div class="mb-3">
        <label for="subject" class="form-label visually-hidden">Subject</label>
        <div class="input-group has-validation">
            <span class="input-group-text bg-light border-0"><i class="fas fa-tag text-warning"></i></span>
            <input type="text" name="subject" class="form-control custom-input" id="subject" placeholder="Subject or Recipe Title" required>
            <div class="invalid-feedback">Please enter a subject.</div>
        </div>
    </div>

    <div class="mb-4">
        <label for="message" class="form-label visually-hidden">Your Message</label>
        <div class="input-group has-validation">
            <span class="input-group-text bg-light border-0 align-items-start pt-3"><i class="fas fa-comment-dots text-warning"></i></span>
            <textarea name="message" class="form-control custom-input" id="message" rows="6" placeholder="Your Message..." required></textarea>
            <div class="invalid-feedback">Please enter your message.</div>
        </div>
    </div>
    
    <div class="text-end">
        <button type="submit" class="send-message-btn">
            SEND MESSAGE <i class="fas fa-paper-plane ms-2"></i>
        </button>
    </div>
</form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="container mb-5">
        <h3 class="section-title mb-4 animate__animated animate__fadeInUp">
            <i class="fas fa-globe-americas me-2 text-warning"></i>Find Our Culinary Studio
        </h3>
        <div class="map-container shadow-lg animate__animated animate__fadeInUp animate__delay-1s">
            <iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3947.8812345678!2d80.50!3d8.35!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x0%3A0x0!2zOMKwMjEnMDAuMCJOIDgwwrAzMCcwMC4wIkU!5e0!3m2!1sen!2slk!4v12345678902" 
            width="100%" height="450" style="border:0;" allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe>
        </div>
    </div>

 <footer class="bg-dark text-white pt-5 pb-3 mt-5 w-100" style="position: relative; z-index: 100;">
    <div class="container">
        <div class="row">
            
            <div class="col-lg-4 mb-4">
                <h4 class="text-warning fw-bold mb-3">🥘 FLAVORFLOW</h4>
                <p class="text-white-50">
                    Your ultimate digital recipe book—save and organize your culinary favorites in one place
                </p>
            </div>

            <div class="col-lg-4 mb-4 text-center">
                <h5 class="fw-bold mb-3 text-uppercase text-warning">Quick Navigation</h5>
                <ul class="list-unstyled">
                    <li class="mb-2">
                        <a href="index.php" class="text-white text-decoration-none footer-link">Home</a>
                    </li>
                    <li class="mb-2">
                        <a href="recipes.php" class="text-white text-decoration-none footer-link">Recipes</a>
                    </li>
                    <li class="mb-2">
                        <a href="collection.php" class="text-white text-decoration-none footer-link">Collection</a>
                    </li>
                    <li class="mb-2">
                        <a href="about.php" class="text-white text-decoration-none footer-link">About</a>
                    </li>
                    <li class="mb-2">
                        <a href="contact.php" class="text-white text-decoration-none footer-link">Contact</a>
                    </li>
                </ul>
            </div>

            <div class="col-lg-4 mb-4 text-center text-lg-end">
                <h5 class="fw-bold mb-3 text-uppercase text-warning">Follow Us</h5>
                <div class="d-flex justify-content-lg-end justify-content-center gap-3 mb-4">
                    <a href="https://facebook.com" target="_blank" class="text-white fs-4 social-hover"><i class="fab fa-facebook"></i></a>
                    <a href="https://instagram.com" target="_blank" class="text-white fs-4 social-hover"><i class="fab fa-instagram"></i></a>
                    <a href="https://youtube.com" target="_blank" class="text-white fs-4 social-hover"><i class="fab fa-youtube"></i></a>
                    <a href="https://whatsapp.com" target="_blank" class="text-white fs-4 social-hover"><i class="fab fa-whatsapp"></i></a>
                </div>
                <p class="text-white-50 small"><i class="fas fa-envelope me-2 text-warning"></i> info@flavorflow.com</p>
                <p class="text-white-50 small"><i class="fas fa-map-marker-alt me-2 text-warning"></i> Rajarata University, Sri Lanka</p>
            </div>
        </div>

        <hr class="my-4 opacity-25 border-warning">

        <div class="text-center">
            <p class="mb-0 text-white-50 small">
                Copyright © 2026 <span class="text-warning">FlavorFlow</span>. Developed with ❤️ by <b>Navoda Kumarasinghe</b>
            </p>
        </div>
    </div>
</footer>

<style>
    .footer-link {
        transition: 0.3s;
    }
    .footer-link:hover {
        color: #ffc107 !important;
        padding-left: 8px;
    }
    .social-hover:hover {
        color: #ffc107 !important;
        transform: translateY(-3px);
        transition: 0.3s;
    }
</style>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="js/script.js"></script>
</body>
</html>