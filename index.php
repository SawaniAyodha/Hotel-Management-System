<?php

//connect to database

include 'components/connect.php';



if (isset($_COOKIE['user_id'])) {
   $user_id = $_COOKIE['user_id'];
} else {
   setcookie('user_id', create_unique_id(), time() + 60 * 60 * 24 * 30, '/');
   header('location:index.php');
   exit(); 
}

function validate_dates($check_in, $check_out) {
   $check_in_date = new DateTime($check_in);
   $check_out_date = new DateTime($check_out);
   $today = new DateTime(); 

  
   if ($check_in_date < $today) {
      return 'Check-in date must be today or in the future.';
   }

   if ($check_out_date <= $check_in_date) {
      return 'Check-out date must be after the check-in date.';
   }

   return true; 
}

if (isset($_POST['check'])) {
   $check_in = filter_var($_POST['check_in'], FILTER_SANITIZE_STRING);

   $total_rooms = 0;

   
   $check_bookings = $conn->prepare("SELECT * FROM `bookings` WHERE check_in = ?");
   $check_bookings->execute([$check_in]);

   while ($fetch_bookings = $check_bookings->fetch(PDO::FETCH_ASSOC)) {
      $total_rooms += $fetch_bookings['rooms'];
   }

   if ($total_rooms >= 20) {
      $warning_msg[] = 'Rooms are not available for the selected date.';
   } else {
      $success_msg[] = 'Rooms are available for the selected date.';
   }
}

if (isset($_POST['book'])) {

   $booking_id = create_unique_id();
   $name = filter_var($_POST['name'], FILTER_SANITIZE_STRING);
   $email = filter_var($_POST['email'], FILTER_SANITIZE_EMAIL);
   $number = filter_var($_POST['number'], FILTER_SANITIZE_NUMBER_INT);
   $rooms = filter_var($_POST['rooms'], FILTER_SANITIZE_NUMBER_INT);
   $check_in = $_POST['check_in'];
   $check_out = $_POST['check_out'];
   $adults = filter_var($_POST['adults'], FILTER_SANITIZE_NUMBER_INT);
   $childs = filter_var($_POST['childs'], FILTER_SANITIZE_NUMBER_INT);

 
   $date_validation = validate_dates($check_in, $check_out);
   if ($date_validation !== true) {
      $warning_msg[] = $date_validation;
   } else {
      $total_rooms = 0;

      $check_bookings = $conn->prepare("SELECT * FROM `bookings` WHERE check_in = ?");
      $check_bookings->execute([$check_in]);

      while ($fetch_bookings = $check_bookings->fetch(PDO::FETCH_ASSOC)) {
         $total_rooms += $fetch_bookings['rooms'];
      }

      if ($total_rooms >= 30) {
         $warning_msg[] = 'Rooms are not available for the selected date.';
      } else {
        
         $verify_bookings = $conn->prepare("SELECT * FROM `bookings` WHERE user_id = ? AND name = ? AND email = ? AND number = ? AND rooms = ? AND check_in = ? AND check_out = ? AND adults = ? AND childs = ?");
         $verify_bookings->execute([$user_id, $name, $email, $number, $rooms, $check_in, $check_out, $adults, $childs]);

         if ($verify_bookings->rowCount() > 0) {
            $warning_msg[] = 'Room already booked!';
         } else {
            
            $book_room = $conn->prepare("INSERT INTO `bookings`(booking_id, user_id, name, email, number, rooms, check_in, check_out, adults, childs) VALUES(?,?,?,?,?,?,?,?,?,?)");
            $book_room->execute([$booking_id, $user_id, $name, $email, $number, $rooms, $check_in, $check_out, $adults, $childs]);
            $success_msg[] = 'Room booked successfully!';
         }
      }
   }
}

if (isset($_POST['send'])) {

  
   $id = create_unique_id();
   $name = filter_var($_POST['name'], FILTER_SANITIZE_STRING);
   $email = filter_var($_POST['email'], FILTER_SANITIZE_EMAIL);
   $number = filter_var($_POST['number'], FILTER_SANITIZE_NUMBER_INT);
   $message = filter_var($_POST['message'], FILTER_SANITIZE_STRING);

   $verify_message = $conn->prepare("SELECT * FROM `messages` WHERE name = ? AND email = ? AND number = ? AND message = ?");
   $verify_message->execute([$name, $email, $number, $message]);

   if ($verify_message->rowCount() > 0) {
      $warning_msg[] = 'Message already sent!';
   } else {
    
      $insert_message = $conn->prepare("INSERT INTO `messages`(id, name, email, number, message) VALUES(?,?,?,?,?)");
      $insert_message->execute([$id, $name, $email, $number, $message]);
      $success_msg[] = 'Message sent successfully!';
   }
}

?>


?>

<!DOCTYPE html>
<html lang="en">
<head>
   <meta charset="UTF-8">
   <meta http-equiv="X-UA-Compatible" content="IE=edge">
   <meta name="viewport" content="width=device-width, initial-scale=1.0">
   <title>Home</title>

   <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/swiper@8/swiper-bundle.min.css" />

   <!-- font link  -->
   <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.2.0/css/all.min.css">

   <!-- custom css link -->
   <link rel="stylesheet" href="css/style.css">

   

</head>
<body >
   

<?php include 'components/user_header.php'; ?>


<!-- availability section starts  -->

<section class="availability" id="availability">

   <form action="" method="post">
      <div class="flex">
         <div class="box">
            <p>Check in </p>
            <input type="date" name="check_in" class="input" required>
         </div>
         <div class="box">
            <p>Check out <span></span></p>
            <input type="date" name="check_out" class="input" required>
         </div>
         <div class="box">
            <p>Adults</p>
            <select name="adults" class="input" required>
               <option value="1">1 adult</option>
               <option value="2">2 adults</option>
               <option value="3">3 adults</option>
               <option value="4">4 adults</option>
               <option value="5">5 adults</option>
               <option value="6">6 adults</option>
               <option value="6">7 adults</option>
               <option value="6">8 adults</option>

            </select>
         </div>
         <div class="box">
            <p>childs </p>
            <select name="childs" class="input" required>
               <option value="-">0 child</option>
               <option value="1">1 child</option>
               <option value="2">2 childs</option>
               <option value="3">3 childs</option>
               <option value="4">4 childs</option>
               <option value="5">5 childs</option>
               <option value="6">6 childs</option>
            </select>
         </div>
         <div class="box">
            <p>Rooms </p>
            <select name="rooms" class="input" required>
               <option value="1">1 room</option>
               <option value="2">2 rooms</option>
               <option value="3">3 rooms</option>
               <option value="4">4 rooms</option>
               <option value="5">5 rooms</option>
               
            </select>
         </div>
      </div>
      <input type="submit" value="check availability" name="check" class="btn">
   </form>

</section>

<!-- availability section ends -->

<!-- about section starts  -->

<section class="about" id="about">

   <div class="row">
      <div class="image">
         <img src="images/aboutuss.jpg" alt="">
      </div>
      <div class="content">
         <h3>About Us</h3>
         <p>For more than 125 years, Kempinski has been welcoming guests to spectacular destinations in the most stunning style. Together we’ve explored the world and discovered new places, possibilities and horizons. The very epitome of luxury, our brand is 
            passionate about creating and crafting rich, meaningful and memorable experiences for every guest.</p>
         <a href="#reservation" class="btn">make a reservation</a>
      </div>
   </div>

   <div class="row revers">
      <div class="image">
         <img src="images/ourservice.jpg" alt="">
      </div>
      <div class="content">
         <h3>Our Service</h3>
         <p>"Our services ensure a comfortable, luxurious stay with top-notch dining, wellness, and personalized experiences for every guest."</p>
         <a href="#contact" class="btn">contact us</a>
      </div>
   </div>

   <div class="row">
      <div class="image">
         <img src="images/pool.jpg" alt="">
      </div>
      <div class="content">
         <h3>luxury Rooms & pool Acess</h3>
         <p>"Enjoy luxury rooms with exclusive pool access for a truly relaxing stay."</p>
         <a href="#availability" class="btn">check availability</a>
      </div>
   </div>

</section>

<!-- about section ends -->

<!-- services section starts  -->

<section class="services">

   <div class="box-container">

      <div class="box">
         <img src="images/food.jpg" alt="">
         <h3>Delicious Dining </h3>
         <p>Savor tasty meals at our restaurant.</p>
      </div>

      <div class="box">
         <img src="images/family.jpg" alt="">
         <h3>Family-Friendly</h3>
         <p> We offer amenities for all ages.</p>
      </div>

      <div class="box">
         <img src="images/beach.jpg" alt="">
         <h3>beach view</h3>
         <p>Enjoy breathtaking beach views right from your room</p>
      </div>

      <div class="box">
         <img src="images/events.jpg" alt="">
         <h3>Event Spaces</h3>
         <p>Host your event in our elegant venues.</p>
      </div>

      <div class="box">
         <img src="images/pol.jpg" alt="">
         <h3>swimming pool</h3>
         <p> Cool off in our beautiful outdoor pool.</p>
      </div>

      

</section>

<!-- services section ends -->

<!-- reservation section starts  -->

<section class="reservation" id="reservation">

   <form action="" method="post">
      <h3>make a reservation</h3>
      <div class="flex">
         <div class="box">
            <p>your name <span>*</span></p>
            <input type="text" name="name" maxlength="50" required placeholder="enter your name" class="input">
         </div>
         <div class="box">
            <p>your email <span>*</span></p>
            <input type="email" name="email" maxlength="50" required placeholder="enter your email" class="input">
         </div>
         <div class="box">
            <p>your number <span>*</span></p>
            <input type="number" name="number" maxlength="10" min="0" max="9999999999" required placeholder="enter your number" class="input">
         </div>
         <div class="box">
            <p>rooms <span>*</span></p>
            <select name="rooms" class="input" required>
               <option value="1" selected>1 room</option>
               <option value="2">2 rooms</option>
               <option value="3">3 rooms</option>
               <option value="4">4 rooms</option>
               <option value="5">5 rooms</option>
               <option value="6">6 rooms</option>
            </select>
         </div>
         <div class="box">
            <p>check in <span>*</span></p>
            <input type="date" name="check_in" class="input" required>
         </div>
         <div class="box">
            <p>check out <span>*</span></p>
            <input type="date" name="check_out" class="input" required>
         </div>
         <div class="box">
            <p>adults <span>*</span></p>
            <select name="adults" class="input" required>
               <option value="1" selected>1 adult</option>
               <option value="2">2 adults</option>
               <option value="3">3 adults</option>
               <option value="4">4 adults</option>
               <option value="5">5 adults</option>
               <option value="6">6 adults</option>
            </select>
         </div>
         <div class="box">
            <p>childs <span>*</span></p>
            <select name="childs" class="input" required>
               <option value="0" selected>0 child</option>
               <option value="1">1 child</option>
               <option value="2">2 childs</option>
               <option value="3">3 childs</option>
               <option value="4">4 childs</option>
               <option value="5">5 childs</option>
               <option value="6">6 childs</option>
            </select>
         </div>
      </div>
      <input type="submit" value="book now" name="book" class="btn">
   </form>

</section>

<!-- reservation section ends -->

<!-- roomsphotos section starts  -->

<section class="gallery" id="gallery">

   <div class="swiper gallery-slider">
      <div class="swiper-wrapper">
         <img src="images/luc9.jpg" class="swiper-slide" alt="">
         <img src="images/luc8.jpg" class="swiper-slide" alt="">
         <img src="images/luc3.jpg" class="swiper-slide" alt="">
         <img src="images/luc4.jpg" class="swiper-slide" alt="">
         <img src="images/luc5.jpg" class="swiper-slide" alt="">
         <img src="images/luc6.jpg" class="swiper-slide" alt="">
         <img src="images/luc7.jpg" class="swiper-slide" alt="">
         <img src="images/luc1.jpg" class="swiper-slide" alt="">
         <img src="images/luc10.jpg" class="swiper-slide" alt="">
         <img src="images/luc2.jpg" class="swiper-slide" alt="">
      </div>
      <div class="swiper-pagination"></div>
   </div>

</section>

<!-- rooms photo section ends -->

<!-- contact section starts  -->

<section class="contact" id="contact">

   <div class="row">

      <form action="" method="post">
         <h3>send us message</h3>
         <input type="text" name="name" required maxlength="50" placeholder="enter your name" class="box">
         <input type="email" name="email" required maxlength="50" placeholder="enter your email" class="box">
         <input type="number" name="number" required maxlength="10" min="0" max="9999999999" placeholder="enter your number" class="box">
         <textarea name="message" class="box" required maxlength="1000" placeholder="enter your message" cols="30" rows="10"></textarea>
         <input type="submit" value="send message" name="send" class="btn">
      </form>

     

   </div>

</section>

<!-- contact section ends -->

<!-- fedback section starts  -->

<section class="reviews" id="reviews">

   <div class="swiper reviews-slider">

      <div class="swiper-wrapper">
         <div class="swiper-slide box">
            <img src="images/feed1.jpg" alt="">
            <h3>H.A.Dasanayake</h3>
            <p>"Friendly and personal service
The staff were all very friendly and helpful and no request for assistance was a problem for them. The hotel is well situated, being close to shopping, transport, and the tourist sites. We would definitely stay there again.
".</p>
         </div>
         <div class="swiper-slide box">
            <img src="images/feed2.jpg" alt="">
            <h3>S.A.Sandaruwan</h3>
            <p>"Lovely hotel
Lovely hotel and staff. Breakfast was enjoyable and had a good selection with attentive staff. Received good recommendations for food. Room was clean with the essentials. Hotel central, everything we needed for a short visit to Hotel Rose.
"</p>
         </div>
         <div class="swiper-slide box">
            <img src="images/feed3.jpg" alt="">
            <h3>Pubudu Malith</h3>
            <p>"The hotel room was clean, nice and spacious. Breakfast offered with a wide variety of food. The staff were friendly and helpful. The location is just perfect for a walk around the city centre."</p>
         </div>
         <div class="swiper-slide box">
            <img src="images/feed4.jpg" alt="">
            <h3>Kawshan Bandara</h3>
            <p>"Affordable price, excellent location!
            Quite smooth reservation process, very friendly service at the desk, clean & large room for two, very quiet over the rooftops of Hotel Rose - a very pleasant stay at the heart of Hotel Rose, in the middle of practically everything!".</p>
         </div>
         

      <div class="swiper-pagination"></div>
   </div>

</section>

<!-- feedback section ends  -->





<?php include 'components/footer.php'; ?>

<script src="https://cdn.jsdelivr.net/npm/swiper@8/swiper-bundle.min.js"></script>

<script src="https://cdnjs.cloudflare.com/ajax/libs/sweetalert/2.1.2/sweetalert.min.js"></script>

<!-- custom js file link  -->
<script src="js/script.js"></script>

<?php include 'components/message.php'; ?>

</body>
</html>