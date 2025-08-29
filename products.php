<?php include('./config/db.php'); ?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8" />
    <title> HIMAVATH ORGANICS</title>
    <meta content="width=device-width, initial-scale=1.0" name="viewport" />
    <meta content="Free HTML Templates" name="keywords" />
    <meta content="Free HTML Templates" name="description" />

    <!-- Favicon -->
    <link href="img/favicon.ico" rel="icon" />

    <!-- Google Web Fonts -->
    <link rel="preconnect" href="https://fonts.gstatic.com" />
    <link
        href="https://fonts.googleapis.com/css2?family=Jost:wght@500;600;700&family=Open+Sans:wght@400;600&display=swap"
        rel="stylesheet" />
    <!-- Font awesome icons -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">


    <!-- Icon Font Stylesheet -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.10.0/css/all.min.css" rel="stylesheet" />
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.4.1/font/bootstrap-icons.css" rel="stylesheet" />
    <link href="lib/flaticon/font/flaticon.css" rel="stylesheet" />

    <!-- Libraries Stylesheet -->
    <link href="lib/owlcarousel/assets/owl.carousel.min.css" rel="stylesheet" />
    <link href="lib/animate/animate.min.css" rel="stylesheet" />

    <!-- Customized Bootstrap Stylesheet -->
    <link href="css/bootstrap.min.css" rel="stylesheet" />

    <!-- Template Stylesheet -->
    <link href="css/style.css" rel="stylesheet" />
</head>

<body>

    <!-- Header -->
    <?php include('header.php') ?>
    <!-- end header -->

    <!-- Hero Start -->
    <div class="container-fluid bg-primary p-5 hero-header mb-5">
        <div class="row py-5">
            <div class="col-12 text-center">
                <h1 class="display-1 text-white animated zoomIn">Products</h1>
                <a href="" class="h4 text-white">Home</a>
                <i class="far fa-circle text-white px-2"></i>
                <a href="" class="h4 text-white">All products</a>
            </div>
        </div>
    </div>
    <!-- Hero End -->

    <!-- All products Of that perticular id -->
    <div class="container-fluid">
        <div class="container">
            <?php
            if (isset($_GET['category_id'])) {
                $category_id = intval($_GET['category_id']);

                // Fetch category name (assuming you have a categories table)
                $cat_stmt = $con->prepare("SELECT name FROM categories WHERE id = ?");
                $cat_stmt->bind_param("i", $category_id);
                $cat_stmt->execute();
                $cat_result = $cat_stmt->get_result();
                $category_name = "Selected Category"; // default fallback
            
                if ($cat_result && $cat_result->num_rows > 0) {
                    $cat_row = $cat_result->fetch_assoc();
                    $category_name = $cat_row['name'];
                }
                $cat_stmt->close();

                // Fetch products with the same category ID
                $stmt = $con->prepare("SELECT id, name, images FROM products WHERE category_id = ?");
                $stmt->bind_param("i", $category_id);
                $stmt->execute();
                $result = $stmt->get_result();

                if ($result->num_rows > 0) {
                    ?>
                    <div class="container mb-5">
                        <!-- Category Title -->
                        <div class="text-center mb-4">
                            <h2 class="text-primary">All Products of <?php echo htmlspecialchars($category_name); ?></h2>
                        </div>

                        <div class="row g-4 justify-content-center">
                            <?php
                            while ($row = $result->fetch_assoc()) {
                                $product_id = $row['id'];
                                $product_name = $row['name'];
                                $product_image = $row['images'];
                                ?>
                                <div class="col-md-3">
                                    <div class="card h-100 shadow-sm border border-primary">
                                        <!-- Product Image -->
                                        <img src="<?php echo htmlspecialchars($product_image); ?>" class="card-img-top"
                                            alt="<?php echo htmlspecialchars($product_name); ?>"
                                            style="height: 200px; object-fit: cover;">

                                        <!-- Card Body -->
                                        <div class="card-body text-center d-flex flex-column justify-content-between">
                                            <h5 class="card-title text-primary"><?php echo htmlspecialchars($product_name); ?></h5>

                                            <!-- Inline Buttons -->
                                            <div class="d-flex justify-content-center gap-2 mt-3">
                                                <a href="product_details.php?product_id=<?php echo $product_id; ?>"
                                                    class="btn btn-outline-primary btn-sm">
                                                    View Details
                                                </a>
                                                <a href="" data-bs-toggle="modal" data-bs-target="#enquiryModal"
                                                    class="btn btn-success btn-sm">
                                                    Enquiry
                                                </a>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <?php
                            }
                            ?>
                        </div>
                    </div>
                    <?php
                } else {
                    echo '<p class="text-center text-danger">No products found for this category.</p>';
                }

                $stmt->close();
            } else {
                echo '<p class="text-center text-danger">No category ID provided.</p>';
            }
            ?>

        </div>
    </div>

    <!-- end sections  -->

    <!-- footer -->
    <?php include('footer.php') ?>