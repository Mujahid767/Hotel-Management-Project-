<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>HOTEL - Rooms</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <?php require('inc/links.php');?>

</head>
<body class="bg-light">

    <?php require('inc/header.php');?>

    <div class="my-5 px-4"> 
    <!-- my top bottm -->
     <h2 class="fw-bold h-font text-center">OUR ROOMS</h2>

    <div class="container mb-5">
        <div class="row">
            <div class="col-lg-3">
            <nav class="navbar navbar-expand-lg bg-body-tertiary bg-white rounded shadow  ">
                <div class="container-fluid flex-lg-column align-items-stretch">
                    <h4 class="mt-2 px-3 mb-0">FILTERS</h4>
                    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#filerDropdown" aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
                    <span class="navbar-toggler-icon"></span>
                    </button>
                    <div class="collapse navbar-collapse p-3 m-0 flex-column align-items-stretch mt-2" id="#filerDropdown">
                        <div class="border bg-light p-3 rounded mb-3">
                            <h5 class="mb-3" style="font-size: 18px;">CHECK AVAILBILITY</h5>
                            <label class="form-label ">Check-In</label>
                            <input type="date" class="form-control shadow-none mb-2"  >
                            <label class="form-label">Check-OUT</label>
                            <input type="date" class="form-control shadow-none"  >

                        </div>
                        <div class="border bg-light p-3 rounded mb-3">
                            <h5 class="mb-3" style="font-size: 18px;">Facilites</h5>
                            <div class="mb-2">
                                <input type="checkbox" id="f1" class="form-check-input shadow-none me-1"  >
                                <label class="form-check-label" for="f1">Facility one</label>
                            </div>
                            <div class="mb-2">
                                <input type="checkbox" id="f2" class="form-check-input shadow-none me-1"  >
                                <label class="form-check-label" for="f2">Facility two</label>
                            </div>
                            <div class="mb-2">
                                <input type="checkbox" id="f3" class="form-check-input shadow-none me-1"  >
                                <label class="form-check-label" for="f3">Facility three</label>
                            </div>

                        </div>
                        <div class="border bg-light p-3 rounded mb-3">
                            <h5 class="mb-3" style="font-size: 18px;">GUEST</h5>
                            <div class="d-flex">
                                <div class="me-3">
                                    <label class="form-check-label">Adults</label>
                                    <input type="number"class="form-control shadow-none "  >
                                </div>
                                <div class="div">
                                    <label class="form-check-label">Childrens</label>
                                    <input type="number"class="form-control shadow-none "  >
                                </div>


                            </div>



                        </div>
                    </div>

                </div>
            </nav>
            </div>

        </div>
    </div>




    <?php require('inc/footer.php');?>

</body>
</html>