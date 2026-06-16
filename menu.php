<?php include 'header.php'; ?>
<link rel="stylesheet" href="style.css">

<body>

   <!-- Radio buttons for slider control -->
<input type="radio" name="slider" id="slide1" checked>
<input type="radio" name="slider" id="slide2">
<input type="radio" name="slider" id="slide3">
<input type="radio" name="slider" id="slide4">
<input type="radio" name="slider" id="slide5">

<div class="slider-container">

  <!-- Slides -->
  <div class="slides">
    
    <!-- Slide 1 -->
    <div class="slide">
      <div class="dish"><img src="images/pizza.png"><div class="dish-name">Pizza</div><div class="dish-price">₹250</div></div>
      <div class="dish"><img src="images/burger.png"><div class="dish-name">Burger</div><div class="dish-price">₹180</div></div>
      <div class="dish"><img src="images/Screenshot 2025-07-29 213300.png"><div class="dish-name">Pasta</div><div class="dish-price">₹220</div></div>
      <div class="dish"><img src="images/Screenshot 2025-07-29 213612.png"><div class="dish-name">Fries</div><div class="dish-price">₹100</div></div>
      <div class="dish"><img src="images/Screenshot 2025-07-29 213717.png"><div class="dish-name">Salad</div><div class="dish-price">₹90</div></div>
    </div>

    <!-- Slide 2 -->
    <div class="slide">
      <div class="dish"><img src="images/Screenshot 2025-07-29 213749.png"><div class="dish-name">Soup</div><div class="dish-price">₹110</div></div>
      <div class="dish"><img src="images/Screenshot 2025-07-29 214111.png"><div class="dish-name">Biriyani</div><div class="dish-price">₹240</div></div>
      <div class="dish"><img src="images/noodles.png"><div class="dish-name">Noodles</div><div class="dish-price">₹130</div></div>
      <div class="dish"><img src="images/Screenshot 2025-07-29 214149.png"><div class="dish-name">Samosa</div><div class="dish-price">₹60</div></div>
      <div class="dish"><img src="images/Screenshot 2025-07-29 214204.png"><div class="dish-name">Ice Cream</div><div class="dish-price">₹70</div></div>
    </div>

    <!-- Slide 3 -->
    <div class="slide">
      <div class="dish"><img src="images/Screenshot 2025-07-29 214244.png"><div class="dish-name">Sandwich</div><div class="dish-price">₹120</div></div>
      <div class="dish"><img src="images/Screenshot 2025-07-29 214300.png"><div class="dish-name">Taco</div><div class="dish-price">₹150</div></div>
      <div class="dish"><img src="images/Screenshot 2025-07-29 214338.png"><div class="dish-name">Coffee</div><div class="dish-price">₹80</div></div>
      <div class="dish"><img src="images/Screenshot 2025-07-29 214418.png"><div class="dish-name">Tea</div><div class="dish-price">₹50</div></div>
      <div class="dish"><img src="images/Screenshot 2025-07-29 214455.png"><div class="dish-name">Smoothie</div><div class="dish-price">₹100</div></div>
    </div>

    <!-- Slide 4 -->
    <div class="slide">
      <div class="dish"><img src="images/Screenshot 2025-07-29 214532.png"><div class="dish-name">Cake</div><div class="dish-price">₹200</div></div>
      <div class="dish"><img src="images/Screenshot 2025-07-29 214604.png"><div class="dish-name">Muffin</div><div class="dish-price">₹90</div></div>
      <div class="dish"><img src="images/Screenshot 2025-07-29 214621.png"><div class="dish-name">Brownie</div><div class="dish-price">₹100</div></div>
      <div class="dish"><img src="images/Screenshot 2025-07-29 214650.png"><div class="dish-name">Waffle</div><div class="dish-price">₹150</div></div>
      <div class="dish"><img src="images/Screenshot 2025-07-29 214743.png"><div class="dish-name">Pancake</div><div class="dish-price">₹140</div></div>
    </div>

    <!-- Slide 5 -->
    <div class="slide">
      <div class="dish"><img src="images/Screenshot 2025-07-29 214820.png"><div class="dish-name">Juice</div><div class="dish-price">₹60</div></div>
      <div class="dish"><img src="images/Screenshot 2025-07-29 214841.png"><div class="dish-name">Milkshake</div><div class="dish-price">₹110</div></div>
      <div class="dish"><img src="images/Screenshot 2025-07-29 214858.png"><div class="dish-name">Rolls</div><div class="dish-price">₹130</div></div>
      <div class="dish"><img src="images/Screenshot 2025-07-29 215001.png"><div class="dish-name">Cutlet</div><div class="dish-price">₹80</div></div>
      <div class="dish"><img src="images/Screenshot 2025-07-29 215022.png"><div class="dish-name">Wrap</div><div class="dish-price">₹100</div></div>
    </div>
  </div>
</div>

<!-- Navigation Dots -->
<div class="nav">
  <input type="radio" name="slider" id="slide1" checked><label for="slide1"></label>
  <input type="radio" name="slider" id="slide2"><label for="slide2"></label>
  <input type="radio" name="slider" id="slide3"><label for="slide3"></label>
  <input type="radio" name="slider" id="slide4"><label for="slide4"></label>
  <input type="radio" name="slider" id="slide5"><label for="slide5"></label>
</div>

</body>

<?php include 'footer.php'; ?>
