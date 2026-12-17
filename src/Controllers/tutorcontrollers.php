<?php

require_once __DIR__ . '/../Models/tutormodel.php';

class tutorcontroller
{
    private $tutormodel;

    public function fetchAllTutors()
    {
        return $this->tutormodel->fetch();
    }

    public function __construct()
    {
        $this->tutormodel = new tutormodel();
    }

    public function getTutorById($tNumber)
    {
        return $this->tutormodel->fetch_single($tNumber);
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


    public function deleteTutor($snum)
    {
        if ($this->tutormodel->deleteTutor("$snum")) {
            echo "<script>alert('Tutor Deleted Successfully');</script>";
            echo "<script>window.location.href='..Views/allTutors.php';</script>";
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
