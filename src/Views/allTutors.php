<?php

require_once __DIR__ . '/../Controllers/tutorcontrollers.php';

$db = new tutormodel();
$messages = $db->fetch();
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <link rel="stylesheet" href="../../public/assets/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.1/font/bootstrap-icons.min.css">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>viewalltutors</title>
</head>

<body class="bg-light">

    <!-- NAVBAR -->

    <?php include __DIR__ . '/../Includes/navbar1.php'; ?>

    <div class="container vh-100">

        <!-- TITLE & BUTTON -->

        <div class="row m-5">
            <div class="col-12 d-flex justify-content-center align-items-center">
                <h1><b><i class="bi bi-people-fill text-primary"></i> Tutor List</b></h1>
            </div>
            <div class="col-4">
            </div>
            <div class="col-4 ms-auto">
                <a href="searchTutor.php"><button class="btn btn-primary mx-1" type="button"><b>Search</b></button></a>
                <a href="input_form.php"><button class="btn btn-primary mx-1" type="button"><b>Add New Tutor</b></button></a>
                <a href="../Views/updateTutor.php"><button class="btn btn-primary mx-1" type="button"><b>Edit Tutor</b></button></a>
            </div>
        </div>


        <!-- TUTOR TABLE -->

        <?php if (!empty($messages)): ?>
            <table class="table table-hover">
                <thead>
                    <tr>
                        <th>Staff Number</th>
                        <th>Tutor Name</th>
                        <th>Tutor Address</th>
                        <th>Tutor E-mail</th>
                        <th>Tutor Date Of Employment</th>
                    </tr>
                </thead>
                <tbody>

                    <?php foreach ($messages as $row): ?>
                        <tr>
                            <div class="row">
                                <div class="col-2">
                                    <td><?= htmlspecialchars($row['snum']) ?></td>
                                </div>
                                <div class="col-2">
                                    <td><?= htmlspecialchars($row['name']) ?></td>
                                </div>
                                <div class="col-3">
                                    <td><?= htmlspecialchars($row['address']) ?></td>
                                </div>
                                <div class="col-3">
                                    <td><?= htmlspecialchars($row['email']) ?></td>
                                </div>
                                <div class="col-2">
                                    <td><?= htmlspecialchars($row['DOE']) ?></td>
                                </div>
                        </tr>
                    <?php endforeach; ?>
                <?php else: ?>
                    <div class="row">
                        <div class="col-12">
                            <h1><b>No data found in database !</b></h1>
                        </div>
                    </div>
                <?php endif; ?>
                </tbody>
            </table>

    </div>

    <!-- FOOTER -->

    <?php include __DIR__ . '/../Includes/footer.php'; ?>

    <script src="public/assets/libs/bootstrap-5.3.8/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>