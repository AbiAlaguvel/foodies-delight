<?php include 'header.php'; ?>
<link rel="stylesheet" href="style.css">
<body>
  <div class="contact-container">

    <div class="map-container">
      <h2>Find Us on the Map</h2>
      <iframe 
        src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d15665.907750426912!2d76.95985782181245!3d11.002798057058525!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x3ba859bae53eb1c5%3A0x2e51fc1049394542!2sRace%20Course%2C%20Coimbatore%2C%20Tamil%20Nadu%20641018!5e0!3m2!1sen!2sin!4v1753284371513!5m2!1sen!2sin" 
        width="600" height="450" style="border:0;" allowfullscreen loading="lazy" referrerpolicy="no-referrer-when-downgrade">
      </iframe>
    </div>

    <div class="contact-info">
      <h2>Our Location & Details</h2>
      <p><strong>Address:</strong> 123 Spice Street, Flavor Town, India</p>
      <p><strong>Phone:</strong> +91 98765 43210</p>
      <p><strong>Email:</strong> support@foodiesdelight.com</p>
      <p><strong>Working Hours:</strong> Mon - Sun: 10:00 AM to 11:00 PM</p>
    </div>

    <div class="contact-form">
      <h2>Place Your Order</h2>
      <form action="food.php" method="POST">

  <label for="name">Name</label>
  <input type="text" name="n" placeholder="Enter your name" required>

  <label for="phone">Phone number</label>
  <input type="text" name="p" pattern="\d{10}" placeholder="Enter your phone" required>

  <label for="email">Email</label>
  <input type="email" name="e" placeholder="Enter your email" required>

  <label for="address">Delivery Address</label>
  <textarea name="a" placeholder="Enter your address" required></textarea>

  <label for="landmark">Landmark</label>
  <input type="text" name="landmark" placeholder="Nearby landmark">

  <label for="food">Food items</label>
  <select name="f[]" multiple required>
      <option value="Pizza">Pizza</option>
      <option value="Burger">Burger</option>
      <option value="Pasta">Pasta</option>
      <option value="Fries">Fries</option>
      <option value="Salad">Salad</option>
      <option value="Soup">Soup</option>
      <option value="Biriyani">Biriyani</option>
      <option value="Noodles">Noodles</option>
      <option value="Samosa">Samosa</option>
      <option value="Ice Cream">Ice Cream</option>
      <option value="Sandwich">Sandwich</option>
      <option value="Taco">Taco</option>
      <option value="Coffee">Coffee</option>
      <option value="Tea">Tea</option>
      <option value="Smoothie">Smoothie</option>
      <option value="Cake">Cake</option>
      <option value="Muffin">Muffin</option>
      <option value="Brownie">Brownie</option>
      <option value="Waffle">Waffle</option>
      <option value="Pancake">Pancake</option>
      <option value="Juice">Juice</option>
      <option value="Milkshake">Milkshake</option>
      <option value="Rolls">Rolls</option>
      <option value="Cutlet">Cutlet</option>
      <option value="Wrap">Wrap</option>
  </select>

  <label for="payment">Payment Method</label>
  <select name="payment" required>
      <option value="Cash on Delivery">Cash on Delivery</option>
      <option value="UPI">UPI</option>
  </select>

  <label for="upi">UPI ID (Only for UPI)</label>
  <input type="text" name="upi" placeholder="example@upi">

  <button type="submit">Buy Now</button>

</form>
    </div>

  </div>
</body>
<?php include 'footer.php'; ?>
