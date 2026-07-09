<?php
include('inc/header.php');
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>Contact Us - BRAVEFIT</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet"/>
  <style>
    body {
      background-color: #f2f2f2;
      font-family: 'Segoe UI', sans-serif;
    }

    .contact-section {
      padding: 100px 0;
      min-height: 110vh;
    }

    .contact-box {
      display: flex;
      flex-wrap: wrap;
      background: #fff;
      border-radius: 15px;
      overflow: hidden;
      box-shadow: 0 0 30px rgba(0, 0, 0, 0.15);
    }

    .contact-info {
      background-color: #000;
      color: #fff;
      padding: 60px;
      flex: 1 1 40%;
    }

    .contact-info h2 {
      color: #ffcc00;
      font-weight: bold;
      margin-bottom: 30px;
    }

    .contact-info p {
      margin: 15px 0;
      font-size: 16px;
    }

    .contact-form {
      flex: 1 1 60%;
      padding: 60px;
      background: #fff;
    }

    .contact-form h2 {
      margin-bottom: 30px;
      font-weight: bold;
      color: #333;
    }

    .form-control {
      border-radius: 10px;
      border: 1px solid #ddd;
    }

    .btn-submit {
      background-color: #ffcc00;
      color: #000;
      font-weight: bold;
      border-radius: 10px;
      transition: 0.3s;
    }

    .btn-submit:hover {
      background-color: #000;
      color: #ffcc00;
    }

    #success-alert {
      display: none;
    }
  </style>
</head>
<body>

<div class="container contact-section">
  <div class="contact-box">
    
    <!-- Contact Info -->
    <div class="contact-info">
      <h2>Contact BRAVEFIT</h2>
      <p><strong>Address:</strong><br>123 Fitness Street, Cairo, Egypt</p>
      <p><strong>Email:</strong><br>support@bravefit.com</p>
      <p><strong>Phone:</strong><br>+20 123 456 789</p>
    </div>

    <!-- Contact Form -->
    <div class="contact-form">
      <h2>Send Us a Message</h2>

      <!-- Success Alert -->
      <div id="success-alert" class="alert alert-success" role="alert">
        Your message has been sent successfully!
      </div>

      <form id="contact-form">
        <div class="row mb-3">
          <div class="col">
            <input type="text" name="first_name" class="form-control" placeholder="Full Name" required>
          </div>
          <!-- <div class="col">
            <input type="text" name="last_name" class="form-control" placeholder="Last Name" required>
          </div> -->
        </div>
        <div class="mb-3">
          <input type="email" name="email" class="form-control" placeholder="Email Address" required>
        </div>
        <div class="mb-3">
          <input type="tel" name="phone" class="form-control" placeholder="Phone Number" required>
        </div>
        <div class="mb-3">
          <input type="text" name="subject" class="form-control" placeholder="Subject" required>
        </div>
        <div class="mb-3">
          <textarea name="message" class="form-control" rows="6" placeholder="Your Message..." required></textarea>
        </div>
        <button type="submit" class="btn btn-submit w-100">SEND MESSAGE</button>
      </form>
    </div>

  </div>
</div>

<!-- Scripts -->
<script src="https://code.jquery.com/jquery-3.7.0.min.js"></script>
<script>
  $("#contact-form").submit(function(e) {
    e.preventDefault();

    let name = $("input[name='first_name']").val();
    let email = $("input[name='email']").val();
    let phone = $("input[name='phone']").val();
    let subject = $("input[name='subject']").val();
    let massage = $("textarea[name='message']").val();

    $.post("send.php", {
      name: name,
      email: email,
      phone: phone,
      subject: subject,
      massage: massage
    }, function(data) {
      $("#success-alert").fadeIn();

      setTimeout(() => {
        $("#success-alert").fadeOut();
        $("#contact-form")[0].reset();
      }, 3000);
    });
  });
</script>


</body>
        <footer class="text-center text-white py-5" style="background-color: #000; font-size: 1.25rem;">
<small>&copy; <?= date("Y") ?> BRAVEFIT. All Rights Reserved.</small></footer>

</html>




