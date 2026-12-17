<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <link rel="stylesheet" href="../../public/assets/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.1/font/bootstrap-icons.min.css">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Add Tutors</title>
</head>

<body class="bg-light">

    <!-- NAVIGATION BAR -->

    <?php include __DIR__ . '/../Includes/navbar1.php'; ?>

    <div class="container vh-100">

        <!-- INPUT FORM -->

        <form action="/tutor_management_system/src/Controllers/tutorcontrollers.php" method="post" name="form1" onsubmit="return final_validation() && passvalue();">

            <div class="row m-5">
                <div class="col-12 d-flex justify-content-center align-items-center">
                    <h1><b><i class="bi bi-person-plus-fill text-primary"></i> Add Tutors</b></h1>
                </div>
            </div>

            <div class="row">
                <div class="col-12 mb-3">

                    <!-- STAFF NUMBER INPUT -->

                    <label for="snum" class="form-label"><b>Staff Number :</b></label>
                    <span id="snumerror"></span>
                    <input type="snum" name="snum" id="snum" onblur="snum_validation()" oninput="snum_validation()" class="form-control" placeholder="Enter Staff Number (STXXXX)">

                    <!-- TUTOR NAME INPUT -->

                    <label for="name" class="form-label"><b>Tutor Name :</b></label>
                    <span id="inameerror"></span>
                    <input type="text" name="name" id="name" onblur="name_validation()" oninput="name_validation()" class="form-control" placeholder="Enter Tutor Name">

                    <!-- TUTOR ADDRESS INPUT -->

                    <label for="addr" class="form-label"><b>Tutor Address</b></label>
                    <span id="iaddrerror"></span>
                    <input type="text" name="addr" id="addr" onblur="addr_validation()" oninput="addr_validation()" class="form-control" placeholder="Enter Address">

                    <!-- TUTOR EMAIL INPUT -->

                    <label for="email" class="form-label"><b>Tutor Email</b></label>
                    <span id="iemailerror"></span>
                    <input type="email" id="email" name="email" onblur="email_validation()" oninput="email_validation()" class="form-control" placeholder="Enter Email">

                    <!-- CITY INPUT -->

                    <label for="doe" class="form-label"><b>Tutor Date Of Employment</b></label>
                    <span id="iaddrerror"></span>
                    <input type="date" id="doe" name="doe" class="form-control">

                </div>
            </div>

            <!-- SUBMIT & RESET BUTTON -->

            <button type="submit" class="btn btn-primary" name="submit_btn">Add</button>
            <button type="reset" class="btn btn-primary">Clear</button>
            <button type="#" class="btn btn-primary">Back</button>

        </form>

    </div>

    <!-- FOOTER -->

    <?php include __DIR__ . '/../Includes/footer.php'; ?>

    <script src="public/assets/libs/bootstrap-5.3.8/dist/js/bootstrap.bundle.min.js"></script>
    <script src="public/assets/js/validation.js"></script>

</body>

</html>