<?php

require_once __DIR__ . '/../Models/tutormodel.php';

class tutorcontroller
{
    private tutormodel $tutormodel;

    public function fetchAllTutors()
    {
        return $this->tutormodel->fetch();
    }

    public function __construct()
    {
        $this->tutormodel = new tutormodel();
    }

    public function getTutorById(string $tNumber): ?array
    {
        foreach ($this->tutormodel->fetch() as $tutor) {
            if (isset($tutor['snum']) && (string) $tutor['snum'] === (string) $tNumber) {
                return $tutor;
            }
        }

        return null;
    }

    public function formSubmit()
    {

        if (isset($_POST['snum']) && isset($_POST['name']) && isset($_POST['addr']) && isset($_POST['email']) && isset($_POST['doe'])) {

            $snum = $_POST['snum'];
            $name = $_POST['name'];
            $addr = $_POST['addr'];
            $email = $_POST['email'];
            $doe = $_POST['doe'];

            $this->tutormodel->insertTutor($snum, $name, $addr, $email, $doe);

            echo "<script>alert('Record Added Successfully');</script>";
            echo "<script>window.location.href='../../src/Views/input_form.php';</script>";
        } else {
            echo "<script>alert('empty');</script>";
            echo "<script>window.location.href='src/Views/input_form.php';</script>";
        }
    }

    public function updateTutor()
    {
        if (isset($_POST['snum'], $_POST['name'], $_POST['addr'], $_POST['email'], $_POST['doe'])) {
            $this->tutormodel->updateTutor(
                $_POST['snum'],
                $_POST['name'],
                $_POST['addr'],
                $_POST['email'],
                $_POST['doe']
            );

            echo "<script>alert('Tutor Updated Successfully');</script>";
            echo "<script>window.location.href='../../src/Views/allTutors.php';</script>";
        } else {
            echo "<script>alert('empty');</script>";
            echo "<script>window.location.href='src/Views/allTutors.php';</script>";
        }
    }

    public function deleteTutor($snum)
    {
        if ($this->tutormodel->deleteTutor("$snum")) {
            echo "<script>alert('Tutor Deleted Successfully');</script>";
            echo "<script>window.location.href='../../src/Views/allTutors.php';</script>";
        }
    }
}


if (isset($_POST['submit_btn'])) {
    $tutorcontroller = new tutorcontroller();
    $tutorcontroller->formSubmit();
}

if (isset($_POST['update-tutor'])) {
    $tutorcontroller = new tutorcontroller();
    $tutorcontroller->updateTutor();
}

if (isset($_POST['delete-tutor'])) {

    $snum = $_POST['snum'];

    if (isset($_POST['snum'])) {
        $snum = $_POST['snum'];
    }
    $tutorcontroller = new tutorcontroller();
    $tutorcontroller->deleteTutor($snum);
}
