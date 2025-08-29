<?php include('./config/db.php') ?>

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
                <a href="" class="h4 text-white">Product Details</a>
            </div>
        </div>
    </div>
    <!-- Hero End -->

    <!-- Product details -->
    <div class="container-fluid my-5">
        <div class="container">
            <?php
            if (isset($_GET['product_id'])) {
                $product_id = intval($_GET['product_id']);

                // Fetch product from DB
                $stmt = $con->prepare("SELECT * FROM products WHERE id = ?");
                $stmt->bind_param("i", $product_id);
                $stmt->execute();
                $result = $stmt->get_result();

                if ($result && $result->num_rows > 0) {
                    $row = $result->fetch_assoc();

                    // Assign values
                    $product_title = $row['name'];
                    $product_image = $row['images'];
                    $description = $row['description'];
                    $subDescription = $row['subDescription'];
                    $product_price = $row['price'];
                    $product_sp = $row['sp'];
                    ?>
                    <!-- Product Details Layout -->
                    <div class="row align-items-center border rounded shadow-sm p-4 bg-white">
                        <div class="center py-4 text-center">
                            <h2>Products Details : <?php echo htmlspecialchars($product_title); ?></h2>
                        </div>
                        <!-- Left Side: Product Image -->
                        <div class="col-md-5 mb-4 mb-md-0 text-center">
                            <img src="<?php echo $product_image; ?>" alt="<?php echo htmlspecialchars($product_title); ?>"
                                class="img-fluid rounded" style="height: 300px; object-fit: cover;">
                        </div>

                        <!-- Right Side: Product Info -->
                        <div class="col-md-7">
                            <h2 class="text-primary"><?php echo htmlspecialchars($product_title); ?></h2>
                            <p class="mb-2"><strong>Price:</strong> ₹<?php echo $product_price; ?>/-</p>
                            <p><strong>Description:</strong><br><?php echo nl2br(htmlspecialchars($description)); ?></p>
                            <p><strong>Sub Description:</strong><br><?php echo nl2br(htmlspecialchars($subDescription)); ?></p>

                            <!-- Buttons -->
                            <div class="mt-4">
                                <a href="" data-bs-toggle="modal" data-bs-target="#enquiryModal" class="btn btn-success" data-bs-toggle='modal'>
                                    Enquiry
                                </a>
                            </div>
                        </div>
                    </div>
                    <?php
                } else {
                    echo "<p class='text-danger text-center'>No product found with ID $product_id.</p>";
                }

                $stmt->close();
            } else {
                echo "<p class='text-danger text-center'>No product ID provided.</p>";
            }
            ?>
        </div>
    </div>

    <!-- Footer -->
    <?php include('footer.php') ?>