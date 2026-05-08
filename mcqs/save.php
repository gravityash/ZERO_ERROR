<?php

$name = $_POST['name'];
$rollno = $_POST['rollno'];
$branch = $_POST['branch'];

$result = 0;


/* count only correct answers */

foreach($_POST as $key => $value){

    if($value == "correct"){

        $result++;

    }

}


/* time */

date_default_timezone_set("Asia/Kolkata");

$time = date("d-m-Y h:i:s A");


/* connection */

$conn = new mysqli(
    "localhost",
    "gravity",
    "1234",
    "testdb",
    3307
);


if($conn->connect_error){
    die("Connection failed");
}


/* insert only result */

$stmt = $conn->prepare(

"INSERT INTO answers
(name, rollno, branch, result, submission_time)

VALUES (?, ?, ?, ?, ?)"

);


$stmt->bind_param(
    "sssis",
    $name,
    $rollno,
    $branch,
    $result,
    $time
);


$stmt->execute();

$stmt->close();
$conn->close();

header("Location: thankyou.html");
exit();

?>