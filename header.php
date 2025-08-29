<!-- Navbar Start -->
<nav class="navbar navbar-expand-lg bg-white justify-content-center navbar-light shadow-sm py-3 py-lg-0 px-3 px-lg-0">
    <a href="index.php" class=" ms-lg-3">
        <h4 class="m-0 text-primary">
            HIMAVATH ORGANICS
        </h4>
    </a>
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarCollapse">
        <span class="navbar-toggler-icon"></span>
    </button>
    <div class="collapse navbar-collapse" id="navbarCollapse">
        <div class="navbar-nav ms-auto py-0">
            <a href="index.php" class="nav-item nav-link active">Home</a>
            <a href="about.php" class="nav-item nav-link">About</a>
            <a href="service.php" class="nav-item nav-link">Service</a>

            <div class="nav-item dropdown">
                <a href="" class="nav-link dropdown-toggle" data-bs-toggle="dropdown">Categories</a>
                <div class="dropdown-menu m-0">
                    <?php
                    // Fetch all categories
                    $get_category = "SELECT * FROM `categories`";
                    $result = mysqli_query($con, $get_category);

                    while ($row = mysqli_fetch_assoc($result)) {
                        $category_id = $row['id'];
                        $category_name = $row['name'];

                        echo "<a href='products.php?category_id=$category_id' class='dropdown-item'>$category_name</a>";
                    }
                    ?>
                </div>
            </div>

            <a href="contact.php" class="nav-item nav-link">Contact</a>
            <a href="tel:+91 9944165801"
                class="nav-item nav-link nav-contact bg-secondary text-white px-5 ms-lg-5">Enquery</i></a>
        </div>
    </div>
</nav>
<!-- Navbar End -->
 


