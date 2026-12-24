<?php

    session_start();
    if (!isset($_SESSION['login_user'])) {
        header('Location: login_reg.php');
        exit;
    }
    include ("credentials.php");

    // Create connection
    $conn = new mysqli($servername, $username, $password, $dbname);
    // Check connection
    if ($conn->connect_error) 
    {
        die("Connection failed: " . $conn->connect_error);
    } 
    
    if($_SERVER["REQUEST_METHOD"]=="POST")
    {
        $ids=$_POST['id'];
        $amount=$_POST['Amount-of-Payment'];
        $payment=$_POST['payment-status'];
        $acco=$_POST['acco-status'];
        $reg=$_POST['regdesk-status'];
        $room=$_POST['room-no'];
        $guesthouse=$_POST['guest-house'];
        $comment=$_POST['comment'];
        $accompany=$_POST['accompany'];
        $cardmade=$_POST['card-made'];
        $cardgiven=$_POST['card-given'];

        print_r($_POST);
        $stmt = $conn->prepare("UPDATE `user` SET amount=?, payment_status=?, room=?, acco_status=?, guest_house=?, reg_status=?, comment=?, accompany=?, `card_made`=?, `card_given`=? WHERE id=?");
        $stmt->bind_param("sssssssssss", $amount, $payment, $room, $acco, $guesthouse, $reg, $comment, $accompany, $cardmade, $cardgiven, $ids);
        if ($stmt->execute()) {
            echo "Record updated successfully";
        } else {
            echo "Error updating record: " . $conn->error;
        }

        header('Location: index_reg.php');
    }

?>