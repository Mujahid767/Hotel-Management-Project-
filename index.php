<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>HOTEL - HOME</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <?php require('inc/links.php');?>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/swiper@12/swiper-bundle.min.css"/>
    <style>


.availabiliity-form{
    /* Change the fixed pixel value to a percentage */
    /* The percentage is calculated based on the height of its parent container. */
    margin-top: -18%; /* You'll need to experiment with this value (e.g., -25% to -40%) */
    position: relative;
    z-index: 2;
}

/* Keep your mobile media query */
@media screen and (max-width:575px) {
    .availabiliity-form {
        margin-top:-900px; /* Use a positive margin for mobile */ 
        padding: 0 35px;
    }
}

@media (min-width: 1850px) {
    .availability-form {
        top: -450px;
    }
}

@media (min-width: 2560px) {
    .availability-form {
        top: -420px;
    }
}

    </style>
</head>
<body class="bg-light">

    <?php require('inc/header.php');?>



<!-- carousel -->
        <div class="container-fluid px-lg-5 mt-4">
            <div class="swiper mySwiper">
                <div class="swiper-wrapper">
                <div class="swiper-slide">
                    <img src="images/carousel/1.jpg" class="w-100 d-block " />
                </div>
                <div class="swiper-slide">
                    <img src="images/carousel/2.jpg" class="w-100 d-block "  />
                </div>
                <div class="swiper-slide">
                    <img src="images/carousel/4.jpg" class="w-100 d-block "  />
                </div>
                <div class="swiper-slide">
                    <img src="images/carousel/6.jpg" class="w-100 d-block "  />
                </div>
                <div class="swiper-slide">
                    <img src="images/carousel/7.jpg" class="w-100 d-block "  />
                </div>
                <div class="swiper-slide">
                    <img src="images/carousel/9.jpg" class="w-100 d-block "  />
                </div>

                <div class="swiper-slide">
                    <img src="images/carousel/15.jpg" class="w-100 d-block "  />
                </div>
                <div class="swiper-slide">
                    <img src="images/carousel/18.jpg" class="w-100 d-block "  />
                </div>
               
                </div>
            </div>
        </div>

<!-- check availity from -->
        <div class="container availabiliity-form">
            <div class="row">
                <div class="col-lg-12 bg-white shadow p-4 ">
                    <h5 class="mb-4">Check Booking Availity</h5>
                    <form>
                        <div class="row align-items-end">
                            <div class="col-lg-3 mb-3">
                                <label class="form-label" style="font-weight: 500;">Check-In</label>
                                <input type="date" class="form-control"  >
                            </div>
                            <div class="col-lg-3 mb-3">
                                <label  class="form-label" style="font-weight: 500;">Check-Out</label>
                                <input type="date" class="form-control"  >
                            </div>
                            <div class="col-lg-3 mb-3">
                                <label class="form-label" style="font-weight: 500;">Adult</label>
                                <select class="form-select" >
                                    <option selected>Open this select menu</option>
                                    <option value="1">One</option>
                                    <option value="2">Two</option>
                                    <option value="3">Three</option>
                                </select>
                            </div>
                            <div class="col-lg-2 mb-3">
                                <label class="form-label" style="font-weight: 500;">Children</label>
                                <select class="form-select" >
                                    <option selected>Open this select menu</option>
                                    <option value="1">One</option>
                                    <option value="2">Two</option>
                                    <option value="3">Three</option>
                                </select>
                            </div>
                            <div class="col-lg-1 mb-lg-3 mt-2">
                                <button type="submit" class="btn text-white custom-bg">Submit</button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>


 <h2 class="mt-5 pt-4 mb-4 text-center fw-bold h-font" >OUR ROOMS</h2>
<!-- Room cards -->
 <div class="container">
    <div class="row">
        <div class="col-lg-4 col-md-6">
            <div class="card border-0 shadow" style="max-width:350px; margin:auto">
                <img src="images/rooms/5.jpg" class="card-img-top" >
                <div class="card-body">
                  <h5 >Simple Room Name</h5>
                  <h6 class="mb-4">$300 per night</h6>
                  <div class="features mb-2">
                        <h6 class="mb-1">Features</h6>
                        <span class="badge rounded-pill bg-light text-dark text-wrap ">
                            2 Rooms
                        </span>
                        <span class="badge rounded-pill bg-light text-dark text-wrap">
                            2 Bathrooms
                        </span>
                        <span class="badge rounded-pill bg-light text-dark text-wrap ">
                            2 Balcony
                        </span>
                        <span class="badge rounded-pill bg-light text-dark text-wrap ">
                            2 Sofa
                        </span>
                  </div>
                  <div class="facilites mb-4">
                        <h6 class="mb-1">Facilites</h6>
                        <span class="badge rounded-pill bg-light text-dark text-wrap ">
                            Wifi
                        </span>
                        <span class="badge rounded-pill bg-light text-dark text-wrap">
                            Television
                        </span>
                        <span class="badge rounded-pill bg-light text-dark text-wrap ">
                            AC
                        </span>
                        <span class="badge rounded-pill bg-light text-dark text-wrap ">
                            Room Heater
                        </span>
                  </div>
                  <div class="guest mb-4">
                    <h6 class="mb-1">Guests</h6>
                    <span class="badge rounded-pill bg-light text-dark text-wrap ">
                        5 Adults
                    </span>
                    <span class="badge rounded-pill bg-light text-dark text-wrap">
                        4 Children
                    </span>

                  </div>
                  <div class="rating mb-4">
                        <h6 class="mb-1">Rating</h6>
                        <span class="badge rounded-pill bg-light ">
                            <i class="bi bi-star-fill text-warning"></i>
                            <i class="bi bi-star-fill text-warning"></i>
                            <i class="bi bi-star-fill text-warning"></i>
                            <i class="bi bi-star-fill text-warning"></i>
                            <i class="bi bi-star-fill text-warning"></i>

                        </span>


                  </div>
                  <div class="d-flex justify-content-between mb-2">
                        <a href="#" class="btn btn-sm text-white custom-bg">Book Now</a>
                        <a href="#" class="btn btn-sm  btn-outline-dark">More details</a>
                  </div>
                  
                </div>
            </div>





        </div>
        <div class="col-lg-4 col-md-6">
            <div class="card border-0 shadow" style="max-width:350px; margin:auto">
                <img src="images/rooms/2.jpg" class="card-img-top" >
                <div class="card-body">
                  <h5 >Simple Room Name</h5>
                  <h6 class="mb-4">$300 per night</h6>
                  <div class="features mb-2">
                        <h6 class="mb-1">Features</h6>
                        <span class="badge rounded-pill bg-light text-dark text-wrap ">
                            2 Rooms
                        </span>
                        <span class="badge rounded-pill bg-light text-dark text-wrap">
                            2 Bathrooms
                        </span>
                        <span class="badge rounded-pill bg-light text-dark text-wrap ">
                            2 Balcony
                        </span>
                        <span class="badge rounded-pill bg-light text-dark text-wrap ">
                            2 Sofa
                        </span>
                  </div>
                  <div class="facilites mb-4">
                        <h6 class="mb-1">Facilites</h6>
                        <span class="badge rounded-pill bg-light text-dark text-wrap ">
                            Wifi
                        </span>
                        <span class="badge rounded-pill bg-light text-dark text-wrap">
                            Television
                        </span>
                        <span class="badge rounded-pill bg-light text-dark text-wrap ">
                            AC
                        </span>
                        <span class="badge rounded-pill bg-light text-dark text-wrap ">
                            Room Heater
                        </span>
                  </div>
                  <div class="guest mb-4">
                    <h6 class="mb-1">Guests</h6>
                    <span class="badge rounded-pill bg-light text-dark text-wrap ">
                        5 Adults
                    </span>
                    <span class="badge rounded-pill bg-light text-dark text-wrap">
                        4 Children
                    </span>

                  </div>
                  <div class="rating mb-4">
                        <h6 class="mb-1">Rating</h6>
                        <span class="badge rounded-pill bg-light ">
                            <i class="bi bi-star-fill text-warning"></i>
                            <i class="bi bi-star-fill text-warning"></i>
                            <i class="bi bi-star-fill text-warning"></i>
                            <i class="bi bi-star-fill text-warning"></i>
                            <i class="bi bi-star-fill text-warning"></i>

                        </span>


                  </div>
                  <div class="d-flex justify-content-between mb-2">
                        <a href="#" class="btn btn-sm text-white custom-bg">Book Now</a>
                        <a href="#" class="btn btn-sm  btn-outline-dark">More details</a>
                  </div>
                  
                </div>
            </div>





        </div>
        <div class="col-lg-4 col-md-6">
            <div class="card border-0 shadow" style="max-width:350px; margin:auto">
                <img src="images/rooms/4.jpg" class="card-img-top" >
                <div class="card-body">
                  <h5 >Simple Room Name</h5>
                  <h6 class="mb-4">$300 per night</h6>
                  <div class="features mb-2">
                        <h6 class="mb-1">Features</h6>
                        <span class="badge rounded-pill bg-light text-dark text-wrap ">
                            2 Rooms
                        </span>
                        <span class="badge rounded-pill bg-light text-dark text-wrap">
                            2 Bathrooms
                        </span>
                        <span class="badge rounded-pill bg-light text-dark text-wrap ">
                            2 Balcony
                        </span>
                        <span class="badge rounded-pill bg-light text-dark text-wrap ">
                            2 Sofa
                        </span>
                  </div>
                  <div class="facilites mb-4">
                        <h6 class="mb-1">Facilites</h6>
                        <span class="badge rounded-pill bg-light text-dark text-wrap ">
                            Wifi
                        </span>
                        <span class="badge rounded-pill bg-light text-dark text-wrap">
                            Television
                        </span>
                        <span class="badge rounded-pill bg-light text-dark text-wrap ">
                            AC
                        </span>
                        <span class="badge rounded-pill bg-light text-dark text-wrap ">
                            Room Heater
                        </span>
                  </div>
                  <div class="guest mb-4">
                    <h6 class="mb-1">Guests</h6>
                    <span class="badge rounded-pill bg-light text-dark text-wrap ">
                        5 Adults
                    </span>
                    <span class="badge rounded-pill bg-light text-dark text-wrap">
                        4 Children
                    </span>

                  </div>
                  <div class="rating mb-4">
                        <h6 class="mb-1">Rating</h6>
                        <span class="badge rounded-pill bg-light ">
                            <i class="bi bi-star-fill text-warning"></i>
                            <i class="bi bi-star-fill text-warning"></i>
                            <i class="bi bi-star-fill text-warning"></i>
                            <i class="bi bi-star-fill text-warning"></i>
                            <i class="bi bi-star-fill text-warning"></i>

                        </span>


                  </div>
                  <div class="d-flex justify-content-between mb-2">
                        <a href="#" class="btn btn-sm text-white custom-bg">Book Now</a>
                        <a href="#" class="btn btn-sm  btn-outline-dark">More details</a>
                  </div>
                  
                </div>
            </div>





        </div>
        <div class="col-lg-12 text-center mt-5">
            <a href="#" class="btn btn-sm btn-outline-dark rounded-0 fw-bold ">More Rooms>>></a>
        </div>
        
    </div>
 </div>

 <h2 class="mt-5 pt-4 mb-4 text-center fw-bold h-font" >OUR Facilites</h2>
 <!-- facilites code -->
 <div class="container">
    <div class="row justify-content-evenly px-lg-0 px-md-0 px-5">
        <div class="col-lg-2 col-md-2 text-center bg-white rounded py-4 my-3 shadow">
            <img src="images/features/download.png" width="80px">
            <h5 class="mt-3">Wifi</h5>

        </div>
        <div class="col-lg-2 col-md-2 text-center bg-white rounded py-4 my-3 shadow">
            <img src="images/features/download.png" width="80px">
            <h5 class="mt-3">Wifi</h5>

        </div>
        <div class="col-lg-2 col-md-2 text-center bg-white rounded py-4 my-3 shadow">
            <img src="images/features/download.png" width="80px">
            <h5 class="mt-3">Wifi</h5>

        </div>
        <div class="col-lg-2 col-md-2 text-center bg-white rounded py-4 my-3 shadow">
            <img src="images/features/download.png" width="80px">
            <h5 class="mt-3">Wifi</h5>

        </div>
        <div class="col-lg-2 col-md-2 text-center bg-white rounded py-4 my-3 shadow">
            <img src="images/features/download.png" width="80px">
            <h5 class="mt-3">Wifi</h5>

        </div>
        <div class="col-lg-12 text-center mt-5">
            <a href="#" class="btn btn-sm btn-outline-dark rounded-0 fw-bold ">More Facilites>>></a>
        </div>
    </div>
 </div>

 <!-- Testimonial code
 <h2 class="mt-5 pt-4 mb-4 text-center fw-bold h-font" >Testimonials</h2>
  -->
 <!-- again swiper -->
<!-- <div class="container mt-5">
    <div class="swiper swiper-testimonials">
        <div class="swiper-wrapper mb-5">
            <div  class="swiper-slide bg-white p-4">
                <div class="profile d-flex align-items-center mb-3">
                    <img src="images/features/download (1).png" width="30px">
                    <h6 class="m-0 ms-2">Random User1</h6>
                </div>
                <p>
                    Lorem ipsum dolor, sit amet consectetur adipisicing elit. 
                </p>
                <div class="rating">
                    <i class="bi bi-star-fill text-warning"></i>
                    <i class="bi bi-star-fill text-warning"></i>
                    <i class="bi bi-star-fill text-warning"></i>
                    <i class="bi bi-star-fill text-warning"></i>

                </div>


            </div>
            <div class="swiper-slide bg-white p-4 ">
                <div class="profile d-flex align-items-center mb-3">
                    <img src="images/features/download (1).png" width="30px">
                    <h6 class="m-0 ms-2">Random User1</h6>
                </div>
                <p>
                    Lorem ipsum dolor, sit amet consectetur adipisicing elit. 
                </p>
                <div class="rating">
                    <i class="bi bi-star-fill text-warning"></i>
                    <i class="bi bi-star-fill text-warning"></i>
                    <i class="bi bi-star-fill text-warning"></i>
                    <i class="bi bi-star-fill text-warning"></i>

                </div>


            </div>
            <div class="swiper-slide bg-white p-4">
                <div class="profile d-flex align-items-center mb-3">
                    <img src="images/features/download (1).png" width="30px">
                    <h6 class="m-0 ms-2">Random User1</h6>
                </div>
                <p>
                    Lorem ipsum dolor, sit amet consectetur adipisicing elit. 

                </p>
                <div class="rating">
                    <i class="bi bi-star-fill text-warning"></i>
                    <i class="bi bi-star-fill text-warning"></i>
                    <i class="bi bi-star-fill text-warning"></i>
                    <i class="bi bi-star-fill text-warning"></i>

                </div>


            </div>
            
        </div>

        <div class="swiper-pagination"></div>

    </div>
</div> -->
<div class="col-lg-12 text-center mt-5">
    <a href="#" class="btn btn-sm btn-outline-dark rounded-0 fw-bold ">Know More>>></a>
</div>

<!-- reach us -->
<h2 class="mt-5 pt-4 mb-4 text-center fw-bold h-font">REACH US</h2>
<div class="container mb-2">
    <div class="row">
        <div class="col-lg-8 col-md-8 p-4 mb-lg-0 mb-3 bg-white rounded">
            <iframe  class="w-100 rounded" src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3652.1518623776747!2d90.4099778!3d23.7419634!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x3755b88baa655555%3A0x961fd5236ff10149!2s2nd%20Floor%2C%20Gold%20Palace%2C%203%20New%20Bailey%20Rd%2C%20Dhaka%201000!5e0!3m2!1sen!2sbd!4v1763919195145!5m2!1sen!2sbd" height="320" style="border:0;" allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe>

        </div>
        <div class="col-lg-4 col-md-4">
            <div class="bg-white p-4 rounded mb-4">
                <h5>Call Us</h5>
                <a href="tel:01639121986" class="d-inline-block mb-2 text-decoration-none text-dark"><i class="bi bi-telephone-fill"></i> 01639121986</a>
                <br>
                <a href="tel:01639121986" class="d-inline-block mb-2 text-decoration-none text-dark"><i class="bi bi-telephone-fill"></i> 01639121986</a>
                
            </div>
            <div class="bg-white p-4 rounded mb-4">
                <h5>Follow Us</h5>
                <a href="#" class="d-inline-block mb-3">
                    <span class="badge bg-light text-dark">
                        <i class="bi bi-twitter me-1 "></i> Twitter
                    </span>
                </a>
                <br>
                <a href="#" class="d-inline-block mb-3">
                    <span class="badge bg-light text-dark">
                        <i class="bi bi-facebook"></i> Facebook
                    </span>
                </a>
                <br>
                <a href="#" class="d-inline-block">
                    <span class="badge bg-light text-dark">
                        <i class="bi bi-instagram"></i></i> Instagram
                    </span>
                </a>
             
            </div>

        </div>
    </div>
</div>

<!-- Footer -->
 <br>
 

<div class="container-fluid bg-white mt-5">
   

</div>

<?php require('inc/footer.php');?>

<script src="https://cdn.jsdelivr.net/npm/swiper@12/swiper-bundle.min.js"></script>
    <script>
    var swiper = new Swiper(".mySwiper", {
      spaceBetween: 30,
      effect: "fade",
      loop:true,
      autoplay:{
        delay:3500,
        disableOnInteraction:false,
      }
    });


    // var swiper = new Swiper(".swiper-testimonials", {
    //   effect: "coverflow",
    //   grabCursor: true,
    //   centeredSlides: true,
    //   slidesPerView: "3",
    //   loop:true,
    //   coverflowEffect: {
    //     rotate: 50,
    //     stretch: 0,
    //     depth: 100,
    //     modifier: 1,
    //     slideShadows: false,
    //   },
    //   pagination: {
    //     el: ".swiper-pagination",
    //   },
    //   breakpoints:{
    //     320:{
    //         slidesPerView:1,
    //     },
    //     640:{
    //         slidesPerView:1,
    //     },
    //     768:{
    //         slidesPerView:2,
    //     },
    //     1024:{
    //         slidesPerView:3,
    //     },
    //   }
    // });
  </script>
<script defer src="https://static.cloudflareinsights.com/beacon.min.js/vcd15cbe7772f49c399c6a5babf22c1241717689176015" integrity="sha512-ZpsOmlRQV6y907TI0dKBHq9Md29nnaEIPlkf84rnaERnq6zvWvPUqr2ft8M1aS28oN72PdrCzSjY4U6VaAw1EQ==" data-cf-beacon='{"version":"2024.11.0","token":"ec9a6c21600d4161aa74e6a2c77efad2","r":1,"server_timing":{"name":{"cfCacheStatus":true,"cfEdge":true,"cfExtPri":true,"cfL4":true,"cfOrigin":true,"cfSpeedBrain":true},"location_startswith":null}}' crossorigin="anonymous"></script>

</body>
</html>