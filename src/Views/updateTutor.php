<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <link rel="stylesheet" href="../../public/assets/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.1/font/bootstrap-icons.min.css">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>

<body class="bg-light">

    <!-- NAVIGATION BAR -->

    <?php include '../Includes/navbar1.php'; ?>

    <div class="container vh-100">
        <form method="post" action="#">
            <div class="row m-5">
                <div class="col-12 d-flex justify-content-center align-items-center">
                    <h1><b><i class="bi bi-pencil-square text-primary"></i> Search and Update</b></h1>
                </div>
            </div>
            <div class="mb-3">
                <label for="disabledtextinput" class="form-label"><b>Enter ID</b></label>
                <input type="text" class="form-control" placeholder="Enter Your ID" name="snum">
            </div>
            <button type="submit" name="search" class="btn btn-primary">Search</button>
            </fieldset>
        </form>


        <div class="col-8" justify-content-center><br>
            <div id="tutorDetails">
                <?php
                if (isset($_POST["search"])) {
                    $id = $_POST["snum"];
                    require_once("../Controllers/tutorcontrollers.php");

                    $tutorcontroller = new TutorController();
                    $registerform = $tutorcontroller->getTutorById($id);

                    if ($registerform) {
                        echo "<h3><b>Tutor Details</b></h3>";
                        echo '<form action="../Controllers/tutorcontrollers.php" method="post" onsubmit="">
        <div class="was-validated">
            <div class="form-group">
                <label><h5><b>Staff Number:</b></h5></label>
                <input type="hidden" name="id" value="' . $registerform['snum'] . '">
                <input type="text" class="form-control" placeholder="Enter Staff Number" name="snum" value="' . $registerform['snum'] . '" required id="snum" onblur="snum_validate()">
                <div id="out1" name="name="ou1">
            </div>
            <div class="form-group">
                <label><h5><b>Tutor Name:</b></h5></label>
                <input type="text" class="form-control" placeholder="Enter Name" name="name" value="' . $registerform['name'] . '" required id="name" onblur="name_validate()">
                <div id="out2" name="ou2"></div>
            </div>
            <div class="form-group">
                <label><h5><b>Tutor Address:</b></h5></label>
                <input type="text" class="form-control" placeholder="Enter Address" name="address" value="' . $registerform['address'] . '" required id="address" onblur="address_validate()">
                <div id="out2" name="ou2"></div>
            </div>
            <div class="form-group">
                <label><h5><b>Tutor Email:</b></h5></label>
                <input type="text" class="form-control" placeholder="Enter E-mail" name="email" value="' . $registerform['email'] . '" required id="email" onblur="email_validate()">
                <div id="out2" name="ou2"></div>
            </div>
            <div class="form-group">
                <label><h5><b>Tutor Date of Employment:</b></h5></label>
                <input type="text" class="form-control" placeholder="Enter Date of Employment" name="DOE" value="' . $registerform['DOE'] . '" required id="DOE" onblur="doe_validate()">
                <div id="out2" name="ou2"></div>
            </div>
        </div>
        <div class="row">
            <div class="col-sm-12 my-3">
                <button type="submit" class="btn btn-primary" name="update-tutor">Update</button>
                <button type="reset" class="btn btn-primary" name="clear">Clear</button>
            </div>
        </form>';
                    } else {
                        echo "<p>No tutor found.</p>";
                    }
                }
                ?>
            </div>
        </div>

    </div>

    <!-- FOOTER -->

    <?php include __DIR__ . '/../Includes/footer.php'; ?>

</body>

</html>