<?php
include 'connect.php';
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" />
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" />
  <title>Contact</title>
  <style>
    body, html {
      height: 100%;
      margin: 0;
      font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
      background: url('contactus.jpg') no-repeat center center fixed;
      background-size: cover;
      display: flex;
      justify-content: center;
      align-items: center;
    }

    .card {
      background-color: rgba(255, 255, 255, 0.95);
      padding: 30px;
      border-radius: 20px;
      box-shadow: 0 8px 20px rgba(0, 0, 0, 0.3);
      max-width: 450px;
      width: 100%;
      transition: transform 0.3s ease, box-shadow 0.3s ease;
    }

    .card:hover {
      transform: translateY(-10px);
      box-shadow: 0 15px 30px rgba(0, 0, 0, 0.4);
    }

    .card-header {
      font-size: 1.8rem;
      font-weight: 600;
      color: #0d6efd;
      border-bottom: 2px solid #0d6efd;
      margin-bottom: 20px;
    }

    .card-body p {
      font-size: 1.1rem;
      margin-bottom: 12px;
      color: #333;
    }

    .btn-primary {
      margin-top: 10px;
      padding: 10px 25px;
      font-size: 1rem;
      border-radius: 8px;
    }

    .card-footer {
      margin-top: 20px;
      color: #444;
      font-size: 1.1rem;
      border-top: 1px solid #ccc;
    }
  </style>
</head>
<body>
  <div class="card text-center">
    <div class="card-header">
      <i class="fa-solid fa-phone-volume"></i> CONTACT
    </div>
    <div class="card-body">
      <p><i class="fa-solid fa-phone"></i> 8710042392</p>
      <p><i class="fa-solid fa-phone"></i> 6289816497</p>
      <p><i class="fa-solid fa-phone"></i> 9474843690</p>
      <p><i class="fa-solid fa-envelope"></i> palankus690@gmail.com</p>
      <p><i class="fa-solid fa-envelope"></i> adey011003@gmail.com</p>
      <a href="front.php" class="btn btn-primary">
        <i class="fa-solid fa-arrow-left"></i> Back to Home
      </a>
    </div>
    <div class="card-footer">
      <i class="fa-solid fa-heart"></i> THANK YOU
    </div>
  </div>
</body>
</html>
