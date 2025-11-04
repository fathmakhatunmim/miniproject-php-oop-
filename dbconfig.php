<?php
// একটি function বানিয়েছো, যার নাম getdbconnection()।
// এই function-এর কাজ হলো — MySQL database-এর সাথে connect করা এবং সেই connection object রিটার্ন করা।
function getdbconnection(){

//এখানে তুমি চারটা variable তৈরি করেছো, যা database connection-এর জন্য দরকার:
// $servername → server এর নাম (XAMPP এ সাধারণত "localhost")
// $username → MySQL username (default "root")
// $password → MySQL password (default ফাঁকা থাকে)
// $dbname → যে database-এ connect হবে (তোমার ক্ষেত্রে "mms")

 $servername = "localhost";
    $username = "root";
    $password = ""; 
    $dbname = "mms"; 

//     try ব্লকের ভিতরে এমন কোড থাকে যা error হতে পারে,
// এবং যদি error হয় তাহলে সেটা catch ব্লকে যাবে।

    try{

//এই লাইনটাই মূল connection তৈরি করে:
// new PDO() → এটা একটি PDO object তৈরি করে।
// "mysql:host=$servername;dbname=$dbname" → MySQL server আর database-এর নাম।
// $username, $password → লগইনের তথ্য।
// 🔹 যদি সব ঠিক থাকে, তাহলে $conn এর মধ্যে একটা PDO connection object চলে আসে।

        $conn = new PDO("mysql:host=$servername;dbname=$dbname",$username,$password);

// যদি কোনো database error হয়, তাহলে সেটা exception হিসেবে ধরবে,
// অর্থাৎ সরাসরি catch ব্লকে চলে যাবে

// PDO সাধারণত error হলে শুধু warning message দেখায়।
// কিন্তু আমরা চাই error ঘটলে catch block-এ যাক, যেন আমরা সেটা ঠিকভাবে handle করতে পারি।

        $conn -> setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);


//PDO::ATTR_ERRMODE	এটি একটি attribute key, যা বলে দিচ্ছে "আমি error mode সেট করতে চাই"।
//PDO::ERRMODE_EXCEPTIONB এটি একটি value, যা বলে “error হলে exception ছুঁড়ে দাও।”

// এটা $conn ভ্যারিয়েবল-এর ভেতরের ডেটা দেখায়।

        var_dump($conn);

    }



    catch(PDOException $e){
        echo "connection failed " . $e->getMessage();

    }
}




?>