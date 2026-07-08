<head>
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
</head>
<footer>
  <div class="foot">
    <div class="container">
      <div class="row gx-7">
        <div class="col-lg-3 col-md-4 col-sm-6">
          <h4>RapidRescue</h4>
          <p style="color: gainsboro; width: 100%;" class="h6 my-4">
            Your one-stop solution for emergency services. Stay safe, stay informed.
          </p>
        </div>
        <div class="col-lg-3 col-md-4 col-sm-6">
          <ul class="lists">
            <li>About Us</li>
            <li>Contact Us</li>
            <li>Privacy Policy</li>
            <li>Terms & Conditions</li>
          </ul>
        </div>
        <div class="col-lg-3 col-md-4 col-sm-6">
          <ul class="lists my-3">
            <li><i class="fa-solid fa-phone mx-2"></i> 033342323298</li>
            <li><i class="fa-solid fa-envelope mx-2"></i> rapidrescue@gmail.com</li>
          </ul>
        </div>
        <div class="col-lg-3 col-md-4 col-sm-6">
          <div class="icons gx-4">
            <a href="#" aria-label="Facebook"><i class="fa-brands fa-facebook mx-2"></i>Facebook</a>
            <a href="#" aria-label="WhatsApp"><i class="fa-brands fa-whatsapp mx-2"></i>Whatsapp</a>
            <a href="#" aria-label="Instagram"><i class="fa-brands fa-instagram mx-2"></i>Instagram</a>
          </div>
        </div>
      </div>

      <p class="text-center" style="color: rgb(193, 192, 192); padding-bottom: 10px;">
        Copyright © RapidRescue.com All Rights Reserved 2024
      </p>
    </div>
  </div>
</footer>
<style>.foot {
      color: gainsboro;
  background-color: maroon;
  padding: 20px 0  10px 0;
  font-family: "Playfair Display", serif;
        font-optical-sizing: auto;
        font-weight: weight;
        font-style: normal;
}

.icons {
  color: gainsboro;
  font-size: 18px;
  display: flex;
  flex-direction: column;
  gap: 15px;
}

.icons a {
  color: gainsboro;
  text-decoration: none;
}

.icons a:hover {
  color: white;
}

.lists {
  color: gainsboro;
  list-style: none;
  font-size: 14px;
  display: flex;
  flex-direction: column;
  gap: 10px;
}

.lists li {
  margin-bottom: 10px;
}

@media (max-width: 768px) {
  .icons {
    display: flex;
    flex-direction: column;
    align-items: center;
    gap: 10px;
  }

  .foot {
    text-align: center;
  }

  .row {
    flex-direction: column;
    text-align: center;
  }

  .col-lg-3 {
    margin-bottom: 20px;
  }

  .lists {
    align-items: center;
    text-align: center;
  }

  .lists li {
    margin-bottom: 5px;
  }
}

@media (max-width: 576px) {
  .icons {
    font-size: 20px;
  }

  .lists {
    font-size: 12px;
  }

  .h6 {
    font-size: 14px;
  }

  p {
    font-size: 12px;
  }
}
</style>