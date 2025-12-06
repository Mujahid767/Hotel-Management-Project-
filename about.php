<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>HOTEL - About</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.css" /
    <?php require('inc/links.php');?>
    <style>
        .swiper-pagination {
    bottom: 5px !important;   /* move pagination upward */
}

        .box{
            border-top-color: var(--teal) !important;
        }
        .box:hover{
            transform: scale(1.05);
            transition: all 0.3s;
        }

        .mySwiper {
    height: auto !important;
    }

    .swiper-wrapper {
    height: auto !important;
    }

    .swiper-slide {
    height: auto !important;
    }

    .swiper-pagination {
    position: relative !important;
    margin-top: 10px !important;
}

    </style>

</head>
<body class="bg-light">

    <?php require('inc/header.php');?>

    <div class="my-5 px-4"> 
    <!-- my top bottm -->
     <h2 class="fw-bold h-font text-center">ABOUT US</h2>
     <div class="h-line bg-dark"></div>
     <p class="text-center mt-3">
        Lorem ipsum dolor sit amet, consectetur adipisicing elit.
        Quae illum tempora ipsam, <br>fugit recusandae, sunt consectetur 
        repellendus non soluta provident harum distinctio ea aperiam.
     </p>
    </div>

    <div class="container">
        <div class="row justify-content-between align-items-center">
            <div class="col-lg-6 col-md-5 mb-4 order-lg-1 order-2 order-md-1">
                <h3 class="mb-3">Lorem, ipsum dolor sit.</h3>
                <p>
                    Lorem ipsum dolor sit amet consectetur adipisicing elit.
                    Necessitatibus dolorem nihil porro illo possimus vero aliquam.
                    Lorem ipsum dolor sit amet consectetur adipisicing elit.
                    Necessitatibus dolorem nihil porro illo possimus vero aliquam.
                </p>
            </div>
            <div class="col-lg-5 col-md-5 mb-4 order-lg-2 order-1 order-md-2">
                <img src="images/about/about.png" class="w-100">
            </div>
        </div>
    </div>

    <div class="container mt-5">
        <div class="row">
            <div class="col-lg-3 col-md-6 mb-4 px-4">
                <div class="bg-white rounded shadow p-4 border-top border-4 text-center box">
                    <img src="images/about/hotel.svg" width="70px">
                    <h4 class="mt-3">100+ ROOMS</h4>
                </div>

            </div>
            <div class="col-lg-3 col-md-6 mb-4 px-4">
                <div class="bg-white rounded shadow p-4 border-top border-4 text-center box">
                    <img src="images/about/customers.svg" width="70px">
                    <h4 class="mt-3">200+ Customers</h4>
                </div>

            </div>
            <div class="col-lg-3 col-md-6 mb-4 px-4">
                <div class="bg-white rounded shadow p-4 border-top border-4 text-center box">
                    <img src="images/about/rating.svg" width="70px">
                    <h4 class="mt-3">100+ REVIEWS</h4>
                </div>

            </div>
            <div class="col-lg-3 col-md-6 mb-4 px-4">
                <div class="bg-white rounded shadow p-4 border-top border-4 text-center box">
                    <img src="images/about/staff.svg" width="70px">
                    <h4 class="mt-3">200+ STAFFS</h4>
                </div>

            </div>
        </div>
    </div>

    <h3 class="my-5 fw-bold h-font text-center">MANAGEMENT TEAM</h3>
    <div class="container px-4 ">
        <div class="swiper mySwiper">
            <div class="swiper-wrapper">
              <div class="swiper-slide bg-white text-center overflow-hidden rounded">
                <img src="images/about/tm.png" class="w-100">
                <h5 class="mt-2">Random Name</h5>
              </div>
              <div class="swiper-slide bg-white text-center overflow-hidden rounded">
                <img src="images/about/tm.png" class="w-100">
                <h5 class="mt-2">Random Name</h5>
              </div>
              <div class="swiper-slide bg-white text-center overflow-hidden rounded">
                <img src="images/about/tm.png" class="w-100">
                <h5 class="mt-2">Random Name</h5>
              </div>
              <div class="swiper-slide bg-white text-center overflow-hidden rounded">
                <img src="images/about/tm.png" class="w-100">
                <h5 class="mt-2">Random Name</h5>
              </div>
              <div class="swiper-slide bg-white text-center overflow-hidden rounded">
                <img src="images/about/tm.png" class="w-100">
                <h5 class="mt-2">Random Name</h5>
              </div>
              

            </div>
         <div class="swiper-pagination"></div>
    </div>

    </div>

    


    <?php require('inc/footer.php');?>
    <script src="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.js"></script>

    <!-- Initialize Swiper -->
    <script>
      var swiper = new Swiper(".mySwiper", {
        slidesPerView: 4,
        spaceBetween: 40, 
        pagination: {
          el: ".swiper-pagination",
        },
        breakpoints: {
            320: {
                slidesPerView: 1,
            },
            640: {
                slidesPerView: 2,
            },
            768: {
                slidesPerView: 3,
            },
            1024: {
                slidesPerView: 4,
            },
        },
      });
    </script>
</body>
</html>