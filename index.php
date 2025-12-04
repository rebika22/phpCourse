
<body>
    <?php
    // $name = "PHP";
    // $age = "21";
    // echo "<h2>I am learning $name</h2>";
    // $message =  "<h1>HELLO MY NAME IS REBIKA GURUNG. I AM LEARNING PHP.</h1>"; 
    // echo$message;
    // $day = "Tuesday";

    // if ($day == "Monday") {
    //     echo "Today is Monday";
    // } else if ($day == "Wednesday") {
    //     echo "Today is Wednesday";
    // } else if ($day == "Tuesday") {
    //     echo "Today is Tuesday";
    // }
    // else{
    //     echo "Something is wrong";
    // }

    //WHILE
    // $i =1;
    // while ($i < 10) {
    //     echo $i . "<br>";
    //     $i++;
    // }

    //DO WHILE
    // $i = 1;
    // do {
    //     echo $i . "<br>";
    //     $i++;
    // }
    // while ($i < 10);

    //FOR LOOP
    // for ($i=0; $i <= 10; $i++) {
    //     echo $i . "<br>";
    // }

    //FOR EACH LOOP
    $names = array("Rebika", "Renuka", "Kshitij"); //$name 
    // foreach ($names as $a) 
    // {
    //     echo $a . "<br>";
    // }
    // ?>

<!-- <form action = "index.php"method="post">
    <label for = "username">Username:</label>
    <input type = "text" name ="username">

    <br>

    <label for ="password">Password:</label>
    <input type = "password" name="password">

    <br>

    <input type = "submit" value = "Submit">

</form>

<?php
    echo "$_POST[username] <br>";
    echo "$_POST[password]";
?>     -->

<!-- <form action = "index.php"method="post">
    <label for = "product">Product:</label>
    <input type = "text" name ="product">

    <br>

    <label for ="quantity">Quantity:</label>
    <input type = "quantity" name="quantity">

    <br>

    <input type = "submit" value = "Submit">

</form>

<?php
$price = 2500;

    echo "$_POST[product] <br>";
    echo "$_POST[quantity]";
?>   -->


<!-- <form action = "index.php"method="POST">
    <input type = "radio" name ="payment" value="esewa">Esewa<br>
    <input type = "radio" name ="payment" value="mb">Mobile Banking<br>
    <input type = "radio" name ="payment" value="Visa">Visa<br>
    <input type = "submit" value = "Submit">
</form>

<?php
    $payment = $_POST['payment'];
    echo "You have selected:". $payment;
?> -->

<!-- //checkbox// -->
<!-- <form action = "index.php"method="POST">
    <input type = "checkbox" name ="pizza" value="pizza">Pizza<br>
    <input type = "checkbox" name ="momo" value="momo">Momo<br>
    <input type = "checkbox" name ="drinks" value="drinks">Drinks<br>
    <input type = "submit" value = "Submit" name="submit">
</form>

<?php
   if(isset($_POST['submit'])) {
    if (isset($_POST['pizza'])) {
        echo "YOu have order pizza.<br>";
    }
    if (isset($_POST['momo'])) {
        echo "YOu have order Momo.<br>";
   }
   if (isset($_POST['drinks'])) {
        echo "YOu have order drinks.<br>";
   } else {
    echo "Not selected.";
   }
}
?> -->

<?php 
include 'layouts/header.php';
include 'layouts/nav.php';
?>

<main>
    <div id="carouselExample" class="carousel slide">
  <div class="carousel-inner">
    <div class="carousel-item active">
      <img src="assets/image/landscape.webp" class="d-block w-100" alt="...">
    </div>
    <div class="carousel-item">
      <img src="assets/image/landscape2.jpg" class="d-block w-100" alt="...">
    </div>
    <div class="carousel-item">
      <img src="assets/image/landscape3.jpg" class="d-block w-100" alt="...">
    </div>
  </div>
  <button class="carousel-control-prev" type="button" data-bs-target="#carouselExample" data-bs-slide="prev">
    <span class="carousel-control-prev-icon" aria-hidden="true"></span>
    <span class="visually-hidden">Previous</span>
  </button>
  <button class="carousel-control-next" type="button" data-bs-target="#carouselExample" data-bs-slide="next">
    <span class="carousel-control-next-icon" aria-hidden="true"></span>
    <span class="visually-hidden">Next</span>
  </button>
</div>

 </main> 
 <?php
 include 'layouts/footer.php';
 ?>
 
</body>
</html>