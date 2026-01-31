<?php include('navbar.php'); ?>

  <div class="container mt-5">
    <h2 class="text-center mb-4">Contact Us</h2>
    <p class="text-center">We would love to hear from you! If you have any questions or feedback, please fill out the form below.</p>

    <div class="row justify-content-center">
      <div class="col-md-8">
        <form action="submit_contact.php" method="POST" id="contactForm">
          <div class="mb-3">
            <label for="name" class="form-label">Your Name</label>
            <input type="text" class="form-control" id="name" name="name" required>
          </div>
          <div class="mb-3">
            <label for="email" class="form-label">Your Email</label>
            <input type="email" class="form-control" id="email" name="email" required>
          </div>
          <div class="mb-3">
            <label for="subject" class="form-label">Subject</label>
            <input type="text" class="form-control" id="subject" name="subject" required>
          </div>
          <div class="mb-3">
            <label for="message" class="form-label">Your Message</label>
            <textarea class="form-control" id="message" name="message" rows="4" required></textarea>
          </div>
          <div class="mb-3 text-center">
            <button type="submit" class="btn btn-primary">Send Message</button>
          </div>
        </form>
      </div>
    </div>
  </div>

  <div class="container mt-5 text-center">
    <h3>Visit Us</h3>
    <p>
      <strong>Our Store:</strong>RAJKOT, INDIA<br>
      <strong>Phone:</strong> +91 84013 45151 <br>
      <strong>Email:</strong> support@zara.com
    </p>
  </div>

  <footer class="bg-dark text-white text-center p-3 mt-5">
    <p>&copy; <?php echo date("Y"); ?> ZARA | All rights reserved</p>
  </footer>

  </body>
</html>
