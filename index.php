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

    <!-- Carousel Start -->
    <div class="container-fluid p-0 mb-5">
        <div id="header-carousel" class="carousel slide carousel-fade" data-bs-ride="carousel">
            <div class="carousel-indicators">
                <button type="button" data-bs-target="#header-carousel" data-bs-slide-to="0" class="active"
                    aria-current="true" aria-label="Slide 1"></button>
                <button type="button" data-bs-target="#header-carousel" data-bs-slide-to="1"
                    aria-label="Slide 2"></button>
                <button type="button" data-bs-target="#header-carousel" data-bs-slide-to="2"
                    aria-label="Slide 3"></button>
            </div>
            <div class="carousel-inner">
                <!-- Slide 1 -->
                <div class="carousel-item active">
                    <img class="w-100" src="img/cold-pressed-oil.webp" style="height: 600px !important;"
                        alt="Cold Pressed Oils" />
                    <div class="carousel-caption d-flex flex-column align-items-center justify-content-center">
                        <div class="p-3" style="max-width: 900px">
                            <h5 class="text-white text-uppercase animated bounceInDown">
                                Premium Cold Pressed Oils
                            </h5>
                            <h1 class="display-1 text-white mb-md-4 animated zoomIn">
                                Pure, Natural, and Nutritious Oils
                            </h1>
                            <a href="" class="btn btn-primary py-md-3 px-md-5 me-3 animated slideInLeft">Get Quote</a>
                            <a href="" class="btn btn-secondary py-md-3 px-md-5 animated slideInRight">Contact Us</a>
                        </div>
                    </div>
                </div>

                <!-- Slide 2 -->
                <div class="carousel-item">
                    <img class="w-100" src="img/millets.jpg" style="height: 600px !important;"
                        alt="Olive Cold Pressed Oil" />
                    <div class="carousel-caption d-flex flex-column align-items-center justify-content-center">
                        <div class="p-3" style="max-width: 900px">
                            <h5 class="text-white text-uppercase animated bounceInDown">
                                Millets
                            </h5>
                            <h1 class="display-1 text-white mb-md-4 animated zoomIn">
                                Rich Flavor & Health Benefits
                            </h1>
                            <a href="" class="btn btn-primary py-md-3 px-md-5 me-3 animated slideInLeft">Get Quote</a>
                            <a href="" class="btn btn-secondary py-md-3 px-md-5 animated slideInRight">Contact Us</a>
                        </div>
                    </div>
                </div>

                <!-- Slide 3 -->
                <div class="carousel-item">
                    <img class="w-100" src="img/CASTOR-OIL.webp" style="height: 600px !important;"
                        alt="Coconut Cold Pressed Oil" />
                    <div class="carousel-caption d-flex flex-column align-items-center justify-content-center">
                        <div class="p-3" style="max-width: 900px">
                            <h5 class="text-white text-uppercase animated bounceInDown">
                                Cold Pressed Coconut Oil
                            </h5>
                            <h1 class="display-1 text-white mb-md-4 animated zoomIn">
                                From Nature to Your Kitchen
                            </h1>
                            <a href="" class="btn btn-primary py-md-3 px-md-5 me-3 animated slideInLeft">Get Quote</a>
                            <a href="" class="btn btn-secondary py-md-3 px-md-5 animated slideInRight">Contact Us</a>
                        </div>
                    </div>
                </div>
            </div>
            <button class="carousel-control-prev" type="button" data-bs-target="#header-carousel" data-bs-slide="prev">
                <span class="carousel-control-prev-icon" aria-hidden="true"></span>
                <span class="visually-hidden">Previous</span>
            </button>
            <button class="carousel-control-next" type="button" data-bs-target="#header-carousel" data-bs-slide="next">
                <span class="carousel-control-next-icon" aria-hidden="true"></span>
                <span class="visually-hidden">Next</span>
            </button>
        </div>
    </div>
    <!-- Carousel End -->

    <!-- About Start -->
    <div class="container-fluid py-5 wow fadeInUp" data-wow-delay="0.1s">
        <div class="container">
            <div class="row gx-5">
                <div class="col-lg-6 mb-5 mb-lg-0" style="min-height: 500px">
                    <div class="position-relative h-100">
                        <img class="position-absolute w-100 h-100 rounded wow zoomIn" data-wow-delay="0.3s"
                            src="img/SOURSOP-LEAF-TEA-BAGS.webp" style="object-fit: cover" alt="HIMAVATH ORGANICS" />
                    </div>
                </div>
                <div class="col-lg-6">
                    <div class="mb-4">
                        <h5 class="text-primary text-uppercase" style="letter-spacing: 5px">
                            About Us
                        </h5>
                        <h1 class="display-5 mb-0">
                            HIMAVATH ORGANICS – Bringing You Nature’s Best
                        </h1>
                    </div>
                    <h4 class="text-body fst-italic mb-4">
                        Pure, natural, and thoughtfully crafted — experience the finest organic products with HIMAVATH
                        ORGANICS.
                    </h4>
                    <p class="mb-4">
                        At <strong>HIMAVATH ORGANICS</strong>, we are committed to offering premium quality organic
                        products that nourish your body and soul. Our carefully curated range includes Soursop Dry
                        Powder, Soursop Leaf Tea Bags, Sour Leaf Dry Powder, Organic Cold Pressed Coconut Oil, Castor
                        Oil, and Traditional Rice & Millets.
                    </p>
                    <p class="mb-4">
                        Every product is sourced from trusted farmers and processed with utmost care to preserve their
                        natural benefits and flavors. Whether you are looking for herbal wellness or wholesome grains,
                        HIMAVATH ORGANICS ensures purity and authenticity in every pack.
                    </p>

                    <div class="row g-3">
                        <div class="col-sm-6 wow zoomIn" data-wow-delay="0.6s">
                            <div class="bg-primary d-flex flex-column justify-content-center text-center border-bottom border-5 border-secondary rounded p-3"
                                style="height: 200px">
                                <i class="fa fa-leaf fa-4x text-white mb-4"></i>
                                <h4 class="text-white mb-3">Our Products</h4>
                                <ul class="text-white list-unstyled">
                                    <li>Soursop Dry Powder</li>
                                    <li>Soursop Leaf Tea Bags</li>
                                    <li>Sour Leaf Dry Powder</li>
                                    <li>Organic Cold Pressed Coconut Oil</li>
                                    <li>Castor Oil</li>
                                    <li>Traditional Rice & Millets</li>
                                </ul>
                            </div>
                        </div>
                        <div class="col-sm-6 wow zoomIn" data-wow-delay="0.9s">
                            <div class="bg-secondary d-flex flex-column justify-content-center text-center border-bottom border-5 border-primary rounded p-3"
                                style="height: 200px">
                                <i class="fa fa-handshake fa-4x text-white mb-4"></i>
                                <h4 class="text-white mb-0">Trusted Farmer Partnerships</h4>
                                <p class="text-white mt-2 px-3">
                                    We work closely with dedicated farmers committed to organic farming practices,
                                    ensuring sustainable and chemical-free produce for your well-being.
                                </p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- About End -->

    <!-- Services Start -->
    <div class="container-fluid py-5 wow fadeInUp" data-wow-delay="0.1s">
        <div class="container justify-content-center">
            <div class="text-center mx-auto mb-5" style="max-width: 600px">
                <h5 class="text-primary text-uppercase" style="letter-spacing: 5px">
                    Services
                </h5>
                <h1 class="display-5 mb-0">Our Premium Pulses & Millets Offerings</h1>
            </div>
            <div class="row g-5 justify-content-center">
                <div class="col-lg-4 col-md-6 wow zoomIn h-100" data-wow-delay="0.9s">
                    <div class="service-item bg-light border-bottom border-5 border-primary rounded">
                        <div class="position-relative p-5">
                            <i class="fas fa-box fa-3x text-primary mb-3"></i>
                            <h5 class="text-primary mb-0">Service</h5>
                            <h3 class="mb-3">Custom Packaging</h3>
                            <p>
                                We offer bulk and retail packaging options to suit your business or household needs.
                            </p>
                            <a href="#">Read More<i class="bi bi-arrow-right ms-2"></i></a>
                        </div>
                    </div>
                </div>
                <div class="col-lg-4 col-md-6 wow zoomIn h-100" data-wow-delay="0.3s">
                    <div class="service-item bg-light border-bottom border-5 border-primary rounded">
                        <div class="position-relative p-5">
                            <i class="fas fa-boxes fa-3x text-primary mb-3"></i>
                            <h5 class="text-primary mb-0">Service</h5>
                            <h3 class="mb-3">Wholesale Supply</h3>
                            <p>
                                We supply high-grade pulses and millets to restaurants, retailers, and distributors
                                across the region.
                            </p>
                            <a href="#">Read More<i class="bi bi-arrow-right ms-2"></i></a>
                        </div>
                    </div>
                </div>
                <div class="col-lg-4 col-md-6 wow zoomIn h-100" data-wow-delay="0.6s">
                    <div class="service-item bg-light border-bottom border-5 border-primary rounded">
                        <div class="position-relative p-5">
                            <i class="fas fa-check-circle fa-3x text-primary mb-3"></i>
                            <h5 class="text-primary mb-0">Service</h5>
                            <h3 class="mb-3">Quality Assurance</h3>
                            <p>
                                Our products go through strict quality checks to ensure freshness, cleanliness, and
                                nutritional value.
                            </p>
                            <a href="#">Read More<i class="bi bi-arrow-right ms-2"></i></a>
                        </div>
                    </div>
                </div>
                <div class="col-lg-4 col-md-6 wow zoomIn h-100" data-wow-delay="0.9s">
                    <div class="service-item bg-light border-bottom border-5 border-primary rounded">
                        <div class="position-relative p-5">
                            <i class="fas fa-truck fa-3x text-primary mb-3"></i>
                            <h5 class="text-primary mb-0">Logistics</h5>
                            <h3 class="mb-3">Timely Delivery</h3>
                            <p>
                                We ensure safe and timely delivery of all orders — whether small or bulk — with proper
                                handling.
                            </p>
                            <a href="#">Read More<i class="bi bi-arrow-right ms-2"></i></a>
                        </div>
                    </div>
                </div>

            </div>
        </div>
    </div>
    <!-- Services End -->

    <!-- Product  Start -->
    <div class="container-fluid py-5 wow fadeInUp" data-wow-delay="0.1s" style="margin-bottom: 75px">
        <div class="container">
            <div class="text-center mx-auto mb-5" style="max-width: 600px">
                <h5 class="text-primary text-uppercase" style="letter-spacing: 5px">Our Products</h5>
                <h1 class="display-5 mb-0">Taste the True Flavor of Organic</h1>
            </div>

            <div class="row g-5 justify-content-center">
                <?php
                // Query to get all products
                $get_products = "SELECT * FROM `products`";
                $result = mysqli_query($con, $get_products);
                // Check if there are any products
                if (mysqli_num_rows($result) > 0) {
                    while ($row = mysqli_fetch_assoc($result)) {
                        $product_id = $row['id'];
                        $product_title = $row['name'];
                        $product_image = $row['images'];
                        $product_price = $row['price'];
                        ?>
                        <div class="col-md-3 wow slideInUp" data-wow-delay="0.3s">
                            <div class="card border border-primary h-100 shadow-sm">
                                <img src="<?php echo $product_image; ?>" class="card-img-top"
                                    alt="<?php echo $product_title; ?>" style="height: 250px; object-fit: cover;" />
                                <div class="card-body text-center">
                                    <h5 class="card-title text-primary"><?php echo $product_title; ?></h5>
                                    <p class="card-text">Price: <?php echo $product_price; ?>/-</p>
                                    <a href="product_details.php?product_id=<?php echo $product_id; ?>"
                                        class="btn btn-outline-primary">View Details</a>
                                </div>
                            </div>
                        </div>
                        <?php
                    }
                } else {
                    echo "<p class='text-center'>No products found.</p>";
                }
                ?>
            </div>

        </div>
    </div>
    <!-- Product  End -->

    <!-- Offer Start -->
    <div class="container-fluid bg-offer my-5 py-5 wow zoomIn" data-wow-delay="0.1s">
        <div class="container py-5">
            <div class="row gx-5 justify-content-center">
                <div class="col-lg-7 text-center">
                    <div class="text-center mx-auto mb-4" style="max-width: 600px">
                        <h5 class="text-white text-uppercase" style="letter-spacing: 5px">
                            Our Products
                        </h5>
                        <h1 class="display-5 text-white">
                            Premium Organic Oils, Millets, and Herbal Powders Just for You!
                        </h1>
                    </div>
                    <p class="text-white mb-4">
                        Experience the finest quality castor oil, cold pressed coconut oil, nutritious millets, and
                        healing herbal powders – all natural, chemical-free, and packed with health benefits. Nourish
                        your body with products crafted from nature’s best.
                    </p>
                    <a href="#" class="btn btn-primary py-md-3 px-md-5 me-3">Shop Now</a>
                    <a href="#" class="btn btn-secondary py-md-3 px-md-5">Learn More</a>
                </div>
            </div>
        </div>
    </div>
    <!-- Offer End -->

    <!-- Testimonial Start -->
    <div class="container-fluid py-5 wow fadeInUp" data-wow-delay="0.1s">
        <div class="container">
            <div class="text-center mx-auto mb-5" style="max-width: 600px">
                <h5 class="text-primary text-uppercase" style="letter-spacing: 5px">
                    Testimonial
                </h5>
                <h1 class="display-5 mb-0">What People Say About Our Products</h1>
            </div>
            <div class="owl-carousel testimonial-carousel">

                <div class="text-center pb-4">
                    <img class="img-fluid mx-auto rounded-circle" src="img/testimonial-1.jpg"
                        style="width: 100px; height: 100px" />
                    <div class="testimonial-text bg-light rounded p-4 mt-n5">
                        <p class="mt-5">
                            "The Castor Oil from Satvik Agro is incredibly pure and has improved my skin health
                            naturally."
                        </p>
                        <h4 class="text-truncate">Noah Miller </h4>
                        <i>Home Chef</i>
                    </div>
                </div>

                <div class="text-center">
                    <img class="img-fluid mx-auto rounded-circle" src="img/testimonial-2.jpg"
                        style="width: 100px; height: 100px" />
                    <div class="testimonial-text bg-light rounded p-4 mt-n5">
                        <p class="mt-5">
                            "Their Cold Pressed Oils enhance the flavors and nutritional value of every dish I prepare."
                        </p>
                        <h4 class="text-truncate">Olivia Davis</h4>
                        <i>Restaurant Owner</i>
                    </div>
                </div>

                <div class="text-center">
                    <img class="img-fluid mx-auto rounded-circle" src="img/testimonial-3.jpg"
                        style="width: 100px; height: 100px" />
                    <div class="testimonial-text bg-light rounded p-4 mt-n5">
                        <p class="mt-5">
                            "The Millets from Satvik Agro have become a staple in my family’s diet — healthy and
                            delicious!"
                        </p>
                        <h4 class="text-truncate">Suman Roy</h4>
                        <i>Health Enthusiast</i>
                    </div>
                </div>

                <div class="text-center">
                    <img class="img-fluid mx-auto rounded-circle" src="img/testimonial-4.jpg"
                        style="width: 100px; height: 100px" />
                    <div class="testimonial-text bg-light rounded p-4 mt-n5">
                        <p class="mt-5">
                            "The Sour Leaf Dry Powder and Soursop Leaf Tea Bags help me maintain my health naturally
                            every day."
                        </p>
                        <h4 class="text-truncate">Emily Johnson</h4>
                        <i>Nutritionist</i>
                    </div>
                </div>

            </div>
        </div>
    </div>
    <!-- Testimonial End -->

    <!-- Blog Start -->
    <div class="container-fluid py-5 wow fadeInUp" data-wow-delay="0.1s">
        <div class="container">
            <div class="text-center mx-auto mb-5" style="max-width: 600px">
                <h5 class="text-primary text-uppercase" style="letter-spacing: 5px">
                    Product Highlights
                </h5>
                <h1 class="display-5 mb-0">Discover Our Featured Organic Products</h1>
            </div>
            <div class="row g-5">
                <!-- Product Highlight 1 -->
                <div class="col-lg-6 wow slideInUp" data-wow-delay="0.3s">
                    <div class="blog-item">
                        <div class="position-relative">
                            <img class="img-fluid w-100 rounded-top" style="height:250px !important"
                                src="img/CASTOR-OIL.webp" alt="Castor Oil Benefits" />
                            <div class="blog-date">
                                <h5 class="text-white fw-bold mb-0">01</h5>
                                <h6 class="text-light mb-0">September</h6>
                            </div>
                        </div>
                        <div class="bg-primary rounded-bottom p-5">
                            <div class="d-flex mb-3">
                                <span class="text-light text-uppercase">Admin</span>
                                <span class="text-light px-2">|</span>
                                <span class="text-light text-uppercase">Natural Oils</span>
                            </div>
                            <a class="h3 m-0 text-white" href="#">
                                Discover the moisturizing and healing benefits of pure Castor Oil.
                            </a>
                        </div>
                    </div>
                </div>
                <!-- Product Highlight 2 -->
                <div class="col-lg-6 wow slideInUp" data-wow-delay="0.6s">
                    <div class="blog-item">
                        <div class="position-relative">
                            <img class="img-fluid w-100 rounded-top" style="height:250px !important"
                                src="img/millets.jpg" alt="Millets Nutrition" />
                            <div class="blog-date">
                                <h5 class="text-white fw-bold mb-0">10</h5>
                                <h6 class="text-light mb-0">September</h6>
                            </div>
                        </div>
                        <div class="bg-primary rounded-bottom p-5">
                            <div class="d-flex mb-3">
                                <span class="text-light text-uppercase">Admin</span>
                                <span class="text-light px-2">|</span>
                                <span class="text-light text-uppercase">Super Grains</span>
                            </div>
                            <a class="h3 m-0 text-white" href="#">
                                Nutritious and wholesome millets to boost your daily health.
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- Blog End -->

    <!-- Contact Start -->
    <div class="container-fluid py-5 wow fadeInUp" data-wow-delay="0.1s">
        <div class="container">
            <div class="text-center mx-auto mb-5" style="max-width: 600px;">
                <h5 class="text-primary text-uppercase" style="letter-spacing: 5px;">Contact Us</h5>
                <h1 class="display-5 mb-0">Please Feel Free To Contact Us</h1>
            </div>
            <div class="row g-5 justify-content-center align-items-center">
                <div class="col-lg-7 wow slideInUp" data-wow-delay="0.3s">
                    <div class="bg-light rounded p-5">

                        <!-- WhatsApp Contact Form -->
                        <form onsubmit="whatsappForm(event)">
                            <div class="row g-3">
                                <div class="col-6">
                                    <input type="text" id="name" name="name" class="form-control border-0 px-4"
                                        placeholder="Your Name" style="height: 55px;" required>
                                </div>
                                <div class="col-6">
                                    <input type="email" id="email" name="email" class="form-control border-0 px-4"
                                        placeholder="Your Email" style="height: 55px;" required>
                                </div>
                                <div class="col-12">
                                    <input type="text" id="subject" name="subject" class="form-control border-0 px-4"
                                        placeholder="Subject" style="height: 55px;">
                                </div>
                                <div class="col-12">
                                    <textarea id="message" name="message" class="form-control border-0 px-4 py-3"
                                        rows="5" placeholder="Message" required></textarea>
                                </div>
                                <div class="col-12">
                                    <button class="btn btn-primary w-100 py-3" type="submit">Send Message</button>
                                </div>
                            </div>
                        </form>

                    </div>
                </div>
                <div class="col-lg-5 wow slideInUp" data-wow-delay="0.6s">
                    <div class="bg-light rounded p-5">
                        <div class="d-flex align-items-center mb-2">
                            <i class="bi bi-geo-alt fs-1 text-primary me-3"></i>
                            <div class="text-start">
                                <h5 class="mb-1">Our Office</h5>
                                <span> 6/218F, KAYAL NATURAL FARM, PAPPAMPATTI ,PALANI -624621</span>
                            </div>
                        </div>
                        <div class="d-flex align-items-center mb-2">
                            <i class="bi bi-envelope-open fs-1 text-primary me-3"></i>
                            <div class="text-start">
                                <h5 class="mb-1">Email Us</h5>
                                <span>duraidada@gmail.com</span>
                            </div>
                        </div>
                        <div class="d-flex align-items-center mb-4">
                            <i class="bi bi-phone-vibrate fs-1 text-primary me-3"></i>
                            <div class="text-start">
                                <h5 class="mb-1">Call Us</h5>
                                <span>+91 9025629385, 9884247640</span>
                            </div>
                            `
                        </div>
                        <div>
                            <iframe class="position-relative w-100"
                                src="https://www.google.com/maps/embed?pb=!1m16!1m12!1m3!1d31388.840262185564!2d77.4959244476125!3d10.452883143134176!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!2m1!1s%206%2F218F%2C%20KAYAL%20NATURAL%20FARM%2C%20PAPPAMPATTI%20%2CPALANI%20-624621!5e0!3m2!1sen!2sin!4v1755864987437!5m2!1sen!2sin"
                                frameborder="0" style="height: 230px; border:0;" allowfullscreen="" aria-hidden="false"
                                tabindex="0"></iframe>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- Contact End -->

    <!-- footer -->
    <?php include('footer.php') ?>