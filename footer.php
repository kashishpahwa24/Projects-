  <!-- Footer Start -->
  <div class="container-fluid bg-dark text-white-50 footer pt-5 mt-5 wow fadeIn" data-wow-delay="0.1s">
      <div class="container py-5">
          <div class="row g-5">
              <div class="col-lg-3 col-md-6">
                  <h3 class="text-white mb-4">Get In Touch</h3>
                  <p class="mb-2"><i class="fa fa-map-marker-alt me-3"></i>Phillaur</p>
                  <p class="mb-2"><i class="fa fa-phone-alt me-3"></i>77400 81552</p>
                  <p class="mb-2"><i class="fa fa-envelope me-3"></i>rituphawa044@gamil.com</p>
                  <div class="d-flex pt-2">
                      <a class="btn btn-outline-light btn-social" href="https://www.instagram.com/ritu_pahwas_english_classes/?utm_medium=copy_link"><i class="fab fa-instagram"></i></a>
                      <a class="btn btn-outline-light btn-social" href="https://www.facebook.com/ritupahwa123/"><i class="fab fa-facebook-f"></i></a>
                      <a class="btn btn-outline-light btn-social" href="https://www.youtube.com/@ritupahwasenglishclasses"><i class="fab fa-youtube"></i></a>
                  </div>
              </div>
              <div class="col-lg-3 col-md-6">
                  <h3 class="text-white mb-4">Quick Links</h3>
                  <a class="btn btn-link text-white-50" href="about_us.php">About Us</a>
                  <a class="btn btn-link text-white-50" href="contactus.php">Contact Us</a>
                  <a class="btn btn-link text-white-50" href="classes.php">Our Services</a>
                  <a class="btn btn-link text-white-50" href="">Privacy Policy</a>
                  <a class="btn btn-link text-white-50" href="">Terms & Condition</a>
              </div>
              <div class="col-lg-3 col-md-6">
                  <h3 class="text-white mb-4">Photo Gallery</h3>
                  <div class="row g-2 pt-2">
                      <div class="col-4">
                          <img class="img-fluid rounded bg-light p-1" src="img/classes-1.jpg" alt="">
                      </div>
                      <div class="col-4">
                          <img class="img-fluid rounded bg-light p-1" src="img/classes-2.jpg" alt="">
                      </div>
                      <div class="col-4">
                          <img class="img-fluid rounded bg-light p-1" src="img/classes-3.jpg" alt="">
                      </div>
                      <div class="col-4">
                          <img class="img-fluid rounded bg-light p-1" src="img/classes-4.jpg" alt="">
                      </div>
                      <div class="col-4">
                          <img class="img-fluid rounded bg-light p-1" src="img/classes-5.jpg" alt="">
                      </div>
                      <div class="col-4">
                          <img class="img-fluid rounded bg-light p-1" src="img/classes-6.jpg" alt="">
                      </div>
                  </div>
              </div>
              <div class="col-lg-3 col-md-6">
                  <h3 class="text-white mb-4">Write a review</h3>

                  <div class="position-relative mx-auto" style="max-width: 400px;">
                      <input class="form-control bg-transparent w-100 py-3 ps-4 pe-5" type="text" placeholder="share your views">
                      <button type="button" class="btn btn-primary py-2 position-absolute top-0 end-0 mt-2 me-2">submit</button>
                  </div>
              </div>
          </div>
      </div>
      <div class="container">
          <div class="copyright">
              <div class="row">
                  <div class="col-md-6 text-center text-md-start mb-3 mb-md-0">
                      &copy; <a class="border-bottom" href="#">Grammavine</a>, All Right Reserved.


                  </div>
                  <div class="col-md-6 text-center text-md-end">
                      <div class="footer-menu">
                          <a href="index.php">Home</a>
                          <a href="">Cookies</a>
                          <a href="">Help</a>
                          <a href="">FQAs</a>
                      </div>
                  </div>
              </div>
          </div>
      </div>
  </div>
  <!-- Footer End -->


  <!-- Back to Top -->
  <a href="#" class="btn btn-lg btn-primary btn-lg-square back-to-top"><i class="bi bi-arrow-up"></i></a>
  </div>

  <!-- JavaScript Libraries -->
  <script src="https://code.jquery.com/jquery-3.4.1.min.js"></script>
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.0/dist/js/bootstrap.bundle.min.js"></script>
  <script src="lib/wow/wow.min.js"></script>
  <script src="lib/easing/easing.min.js"></script>
  <script src="lib/waypoints/waypoints.min.js"></script>
  <script src="lib/owlcarousel/owl.carousel.min.js"></script>

  <!-- Template Javascript -->
  <script src="js/main.js"></script>

  <script>
      function checkEmail(id) {
          var email = document.getElementById(id).value
          const emailPattern = /^[a-zA-Z0-9._%+-]+@[a-zA-Z0-9.-]+\.[a-zA-Z]{2,}$/;
          if (emailPattern.test(email)) {
              document.getElementById('mailMessage').innerHTML = ''
          } else {
              document.getElementById('mailMessage').innerHTML = 'Enter Valid Email'
          }
      }

      function checkContact(id) {
          var contact = document.getElementById(id).value
          const mobilePattern = /^[6-9]\d{9}$/;


          if (mobilePattern.test(contact)) {
              document.getElementById('contactMessage').innerHTML = ''
          } else {
              document.getElementById('contactMessage').innerHTML = 'Enter Valid Contact Number'
          }

      }

      function submitFun() {
          var contact = document.getElementById('cage').value
          var email = document.getElementById('gmail').value
          if (contact == null || email == '') {

              alert('Fill the form')
              return false
          } else {
              return true
          }
      }
  </script>

  </body>

  </html>