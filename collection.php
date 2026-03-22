<?php session_start(); ?>
<!DOCTYPE html>
<html lang="en">
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Collection | FlavorFlow 🍱</title>
    
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css">
    <link rel="stylesheet" href="css/style.css">

    <style>

.collection-hero {
            background-image: linear-gradient(rgba(0,0,0,0.6), rgba(0,0,0,0.6)), 
                              url("images/227.jpeg");
            background-size: cover;
            background-position: center;
            background-attachment: fixed;
            min-height: 50vh;
            display: flex;
            align-items: center;
            color: white;
            position: relative;
        }

        .search-wrapper {
            max-width: 700px;
            margin: 0 auto;
            background: white;
            border-radius: 50px;
            padding: 5px;
            overflow: hidden;
        }

        .search-wrapper input {
            border: none;
            padding: 12px 20px;
            color: #333 !important;
            font-weight: 500;
        }

        .search-wrapper input:focus {
            box-shadow: none;
        }

        .filter-btn {
            transition: 0.3s;
            border-width: 2px;
            font-weight: 600;
        }

        .filter-btn.active {
            background-color: #ffc107 !important;
            color: #212529 !important;
            border-color: #ffc107 !important;
            transform: scale(1.05);
        }

        .recipe-card {
            border: none;
            border-radius: 20px;
            transition: 0.4s;
            overflow: hidden;
            background: white;
            height: 100%;
        }

        .recipe-card:hover {
            transform: translateY(-10px);
            box-shadow: 0 15px 35px rgba(0,0,0,0.1) !important;
        }

        .type-badge {
            position: absolute;
            top: 15px;
            left: 15px;
            z-index: 10;
            padding: 5px 15px;
            border-radius: 50px;
            font-size: 11px;
            font-weight: 800;
            text-transform: uppercase;
        }

        .delete-btn {
            position: absolute;
            top: 15px;
            right: 15px;
            z-index: 10;
            background: rgba(255, 255, 255, 0.9);
            border: none;
            width: 35px;
            height: 35px;
            border-radius: 50%;
            color: #e74c3c;
            transition: 0.3s;
        }

        .delete-btn:hover {
            background: #e74c3c;
            color: white;
        }

        .note-preview {
            background: #fff9e6;
            border-left: 4px solid #ffc107;
            padding: 10px;
            border-radius: 5px;
            font-size: 0.9rem;
            font-style: italic;
        }
    </style>
</head>
<body style="background-color: #f8f9fa;">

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
    <header class="collection-hero text-center">
        <div class="container animate__animated animate__fadeIn">
            <span class="badge bg-warning text-dark px-3 py-2 rounded-pill mb-3 fw-bold shadow-sm">
                🏺 Your Culinary Library
            </span>
            <h1 class="display-3 fw-bold mb-3">My <span class="text-warning">Collection</span></h1>
            <p class="lead mb-4">Your personalized collection of culinary treasures and kitchen secrets</p>

            <div class="search-wrapper shadow-lg">
                <div class="input-group">
                    <span class="input-group-text border-0 bg-white ps-4">
                        <i class="fas fa-search text-warning fs-5"></i>
                    </span>
                    <input type="text" id="searchInput" class="form-control" 
                           placeholder="Search from your treasure... 🔍" onkeyup="filterCollection()">
                    <button class="btn btn-warning px-4 fw-bold rounded-pill m-1">SEARCH</button>
                </div>
            </div>
        </div>
    </header>

    <main class="container py-5">
        <div class="d-flex flex-wrap justify-content-center gap-3 mb-5">
            
        </div>

        <div id="collectionGrid" class="row g-4"></div>
    </main>

  
              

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


    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="js/recipes-data.js"></script>
<script>
    let currentFilter = 'all';

    document.addEventListener('DOMContentLoaded', loadCollection);

    function loadCollection() {
        const grid = document.getElementById('collectionGrid');

        const data = JSON.parse(localStorage.getItem('flavorFlowCollection')) || [];
        
        let filteredData = currentFilter === 'all' ? data : data.filter(item => item.type === currentFilter);
        
        if (filteredData.length === 0) {
            grid.innerHTML = `<div class="col-12 text-center py-5"><h4 class="text-muted">“Empty collection! 🏺”</h4></div>`;
            return;
        }

        grid.innerHTML = filteredData.map(item => {
            const badgeClass = item.type === 'note' ? 'bg-info' : (item.type === 'favourite' ? 'bg-danger' : 'bg-success');
            return `
            <div class="col-md-6 col-lg-4 animate__animated animate__zoomIn item-card" data-name="${item.name.toLowerCase()}">
                <div class="card recipe-card shadow-sm border-0">
                    <div class="position-relative">
                        <span class="type-badge ${badgeClass} text-white shadow-sm">${item.type}</span>
                        <button class="delete-btn shadow-sm" onclick="removeItem(${item.id})">
                            <i class="fas fa-trash-alt"></i>
                        </button>
                        <img src="${item.image}" class="card-img-top" style="height: 220px; object-fit: cover;">
                    </div>
                    <div class="card-body p-4 text-center">
                        <h5 class="fw-bold text-dark mb-1">${item.name}</h5>
                        <small class="text-muted d-block mb-3"><i class="far fa-calendar-alt me-1"></i> ${item.date || 'Saved'}</small>
                       
                    </div>
                </div>
            </div>`;
        }).join('');
    }

    function showRecipeDetails(id) {

        const collectionData = JSON.parse(localStorage.getItem('flavorFlowCollection')) || [];
        let item = collectionData.find(i => i.id == id);

        if (typeof recipes !== 'undefined') {
            const fullDetails = recipes.find(r => r.id == id);
            if (fullDetails) {
                item = { ...item, ...fullDetails };
            }
        }

        if (item) {
            document.getElementById('modalName').innerText = "🥘 " + (item.name || "Recipe Details");
            document.getElementById('modalImg').src = item.image || "images/default.jpg";
            
            document.getElementById('modalCat').innerText = item.category || '-';
            document.getElementById('modalCuisine').innerText = item.cuisine || '-';
            document.getElementById('modalPrep').innerText = item.prep || '-';
            document.getElementById('modalCook').innerText = item.cook || '-';
            document.getElementById('modalSize').innerText = item.serves || '-';
            document.getElementById('modalTotal').innerText = item.total || '-';
            
            document.getElementById('modalCal').innerText = item.calories || '0';
            document.getElementById('modalProt').innerText = item.protein || '0g';
            document.getElementById('modalFat').innerText = item.fat || '0g';
            document.getElementById('modalCarb').innerText = item.carbs || '0g';
            
            const videoLink = document.getElementById('modalVideoLink');
            if (item.video) {
                videoLink.href = item.video;
                videoLink.innerText = item.video;
            } else {
                videoLink.innerText = "No video available";
                videoLink.href = "#";
            }

            document.getElementById('modalIng').innerText = item.ingredients || 'Ingredients not available.';
            document.getElementById('modalSteps').innerText = item.method || item.steps || 'Cooking steps not available.';
            document.getElementById('modalTips').innerText = item.proTip || 'Enjoy your delicious meal!';

            const recipeModal = new bootstrap.Modal(document.getElementById('recipeModal'));
            recipeModal.show();
        } else {
            Swal.fire({
    icon: 'error',
    title: 'No Data',
    text: 'Full details of this recipe could not be found.',
    confirmButtonColor: '#ffc107'
});
}
        }
    

    function updateFilter(type, btn) {
        currentFilter = type;
        document.querySelectorAll('.filter-btn').forEach(b => b.classList.remove('active'));
        btn.classList.add('active');
        loadCollection();
    }

    function filterCollection() {
        const term = document.getElementById('searchInput').value.toLowerCase();
        document.querySelectorAll('.item-card').forEach(card => {
            const name = card.getAttribute('data-name');
            card.style.display = name.includes(term) ? 'block' : 'none';
        });
    }

    function removeItem(id) {
        Swal.fire({
            title: 'Are you sure?',
            text: "This will be permanently removed from your collection",
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#ffc107',
            cancelButtonColor: '#d33',
            confirmButtonText: 'Yes, delete it!',
            cancelButtonText: 'Cancel'
        }).then((result) => {
            if (result.isConfirmed) {
                let data = JSON.parse(localStorage.getItem('flavorFlowCollection')) || [];
                data = data.filter(item => item.id != id);
                localStorage.setItem('flavorFlowCollection', JSON.stringify(data));
                loadCollection();
                Swal.fire('Deleted!', 'The recipe has been successfully removed', 'success');
            }
        });
    }
</script>
</body>
</html>