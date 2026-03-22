<?php session_start(); ?>
<!DOCTYPE html>
<html lang="en">

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Recipes | FlavorFlow Digital Recipe Book</title>
    
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/all.min.css">
    <link rel="stylesheet" href="css/style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
</head>
<body>

<nav class="navbar navbar-expand-lg navbar-light sticky-top py-3 custom-navbar">
    <div class="nav-bg-pattern"></div>
    <div class="container position-relative">
        <a class="navbar-brand fw-bold text-warning fs-3" href="recipes.php">🥘 FLAVORFLOW</a>
        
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

    <header class="recipes-hero d-flex align-items-center justify-content-center text-center text-white">
        <div class="hero-overlay"></div>
        <div class="container z-index-1 animate-up">
            <div class="hero-content mb-5">
                <h1 class="display-3 fw-bold mb-3 main-title">
                    Explore Our <span class="text-warning">Culinary Library</span>
                </h1>
                <p class="lead mb-4 text-light opacity-90 mx-auto" style="max-width: 650px;">
                    Find the perfect recipe for every occasion. Healthy, delicious, and easy to follow instructions from our digital collection.
                </p>
            </div>

            <div class="row justify-content-center">
                <div class="col-lg-8 col-md-10">
                    <div class="search-wrapper-centered shadow-lg">
                        <div class="input-group align-items-center">
                            <span class="ps-4 text-warning">
                                <i class="fas fa-search fs-5"></i>
                            </span>
                            <input type="text" id="mainSearch" class="form-control border-0 py-3 ps-3 bg-transparent text-dark" 
                                   placeholder="Search for your favorite recipes..." onkeyup="searchRecipe()">
                            <button class="btn btn-warning rounded-pill px-5 fw-bold m-2 shadow-sm search-btn-premium" onclick="searchRecipe()">
                                SEARCH
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </header>

    <div class="container my-5">
        <div class="row g-4 align-items-center border-bottom pb-4">
            <div class="col-lg-8">
                <div class="d-flex flex-wrap gap-2 justify-content-center justify-content-lg-start">
                    <button class="category-btn active" onclick="filterCategory('All', this)">All</button>
                    <button class="category-btn" onclick="filterCategory('Breakfast', this)">Breakfast</button>
                    <button class="category-btn" onclick="filterCategory('Lunch', this)">Lunch</button>
                    <button class="category-btn" onclick="filterCategory('Dinner', this)">Dinner</button>
                    <button class="category-btn" onclick="filterCategory('Dessert', this)">Desserts</button>
                    <button class="category-btn" onclick="filterCategory('Drinks', this)">Drinks</button>
                    <button class="category-btn" onclick="filterCategory('Snacks', this)">Snacks</button>

                </div>
            </div>
            
            <div class="col-lg-4 text-end">
                 <div class="d-flex justify-content-center justify-content-lg-end align-items-center gap-2">
                    <label class="fw-bold small text-secondary">SORT BY:</label>
                    <div class="input-group shadow-sm rounded-pill bg-white border custom-sort-box" style="max-width: 180px;">
                        <select id="sortRecipes" class="form-select border-0 bg-transparent fw-bold" onchange="sortData()" style="font-size: 0.85rem;">
                            <option value="all" disabled selected>Default View</option>
                            <option value="quick">⚡ Quickest</option>
                            <option value="top">⭐ Top Rated</option>
                        </select>
                    </div>
                </div>
            </div>
        </div>

        <div class="row mt-5 g-4" id="recipeGrid">
            </div>
    </div>

    

    <div class="modal fade" id="recipeModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content border-0 rounded-4 overflow-hidden shadow-lg">
            
            <div class="modal-header bg-warning border-0 p-4 text-white">
                <div class="d-flex flex-column text-start">
                    <h4 class="fw-bold mb-0" id="modalName">🥘 Recipe Name</h4>
                    <div id="modalRating" class="text-white-50 small mt-1">⭐⭐⭐⭐⭐</div>
                </div>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>

            <div class="modal-body p-0 bg-light">
                <div class="position-relative">
                    <img id="modalImg" src="" class="w-100 object-fit-cover shadow-sm" style="height: 320px;">
                    <div class="position-absolute top-0 start-0 m-3">
                        <span id="modalLevel" class="badge bg-dark rounded-pill px-3 shadow-lg">⚖️ Easy</span>
                    </div>
                </div>

                <div class="p-4">
                    <div class="row g-3 mb-4 text-center">
                        <div class="col-6 col-md-4 col-lg-2">
                            <div class="p-2 bg-white rounded-4 shadow-sm h-100">
                                <small class="text-muted d-block">📂 Category</small>
                                <strong id="modalCat">-</strong>
                            </div>
                        </div>
                        <div class="col-6 col-md-4 col-lg-2">
                            <div class="p-2 bg-white rounded-4 shadow-sm h-100">
                                <small class="text-muted d-block">🌍 Cuisine</small>
                                <strong id="modalCuisine">-</strong>
                            </div>
                        </div>
                        <div class="col-4 col-md-4 col-lg-2">
                            <div class="p-2 bg-white rounded-4 shadow-sm h-100">
                                <small class="text-muted d-block">⏳ Prep</small>
                                <strong id="modalPrep">-</strong>
                            </div>
                        </div>
                        <div class="col-4 col-md-4 col-lg-2">
                            <div class="p-2 bg-white rounded-4 shadow-sm h-100">
                                <small class="text-muted d-block">🍳 Cook</small>
                                <strong id="modalCook">-</strong>
                            </div>
                        </div>
                        <div class="col-4 col-md-4 col-lg-2">
                            <div class="p-2 bg-white rounded-4 shadow-sm h-100">
                                <small class="text-muted d-block">👥 Serves</small>
                                <strong id="modalSize">-</strong>
                            </div>
                        </div>
                        <div class="col-12 col-md-4 col-lg-2">
                            <div class="p-2 bg-warning text-white rounded-4 shadow-sm h-100">
                                <small class="d-block opacity-75">⏱️ Total</small>
                                <strong id="modalTotal">-</strong>
                            </div>
                        </div>
                    </div>

                    <div class="row g-2 mb-4 text-center">
                        <div class="col-3"><div class="p-2 bg-white rounded-4 shadow-sm border-bottom border-warning border-3 h-100"><small class="text-muted d-block">🔥Cal</small><strong id="modalCal">0</strong></div></div>
                        <div class="col-3"><div class="p-2 bg-white rounded-4 shadow-sm border-bottom border-warning border-3 h-100"><small class="text-muted d-block">💪Prot</small><strong id="modalProt">0g</strong></div></div>
                        <div class="col-3"><div class="p-2 bg-white rounded-4 shadow-sm border-bottom border-warning border-3 h-100"><small class="text-muted d-block">🧈Fat</small><strong id="modalFat">0g</strong></div></div>
                        <div class="col-3"><div class="p-2 bg-white rounded-4 shadow-sm border-bottom border-warning border-3 h-100"><small class="text-muted d-block">🍞Carb</small><strong id="modalCarb">0g</strong></div></div>
                    </div>

                    <div class="mt-2 text-center">
    <h6 class="fw-bold ">🎬 Watch Recipe Video</h6>
    <i class="fab fa-youtube text-danger"></i> 
    <a id="modalVideoLink" href="#" target="_blank" class="text-primary fw-bold text-decoration-none" style="word-break: break-all; font-size: 13px;">
    </a>
</div>
                    <div class="row">
                        <div class="col-md-5 mb-4 border-end text-start">
                            <h5 class="fw-bold text-dark mb-3">🛒 Ingredients</h5>
                            <p id="modalIng" class="mb-0 text-muted small lh-lg" style="white-space: pre-line;"></p>
                        </div>
                        <div class="col-md-7 mb-4 text-start">
                            <h5 class="fw-bold text-dark mb-3">👨‍🍳 Cooking Method</h5>
                            <p id="modalSteps" class="mb-0 text-muted small lh-lg" style="white-space: pre-line;"></p>
                            <div class="mt-3 p-3 bg-warning-subtle rounded-4 border-start border-4 border-warning">
                                <small class="fw-bold d-block mb-1">💡 Pro Tip:</small>
                                <small id="modalTips" class="text-dark"></small>
                            </div>
                        </div>
                    </div>

                    <div class="mt-2 p-4 bg-white rounded-4 border-start border-5 border-warning shadow-sm">
                        <h6 class="fw-bold text-dark mb-2 text-start">✍️ My Personal Notepad</h6>
                        
                        <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 p-3 bg-white rounded-4 shadow-sm border">
    <div class="d-flex flex-wrap gap-2 justify-content-center">
                <textarea id="userNote" class="form-control" placeholder="Write your notes here..."></textarea>

    <button class="btn btn-warning rounded-pill px-4 py-2 fw-bold shadow-sm" onclick="saveNote()">
        💾 Save Note
    </button>
    <button class="btn btn-primary rounded-pill px-4 py-2 fw-bold shadow-sm" onclick="printSingleRecipe()">
        🖨️ Print Recipe
    </button>

    <button class="btn btn-dark rounded-pill px-4 py-2 fw-bold shadow-sm" onclick="downloadFullRecipe()">
        📥 Download
    </button>

    <button id="favBtnModal" class="btn btn-outline-danger rounded-pill px-4 py-2 fw-bold shadow-sm" onclick="addtofavourite()">
         ❤️ Favourite
    </button>
</div>
    </div>
</div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
    
<div class="row" id="recipeGrid"></div>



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
