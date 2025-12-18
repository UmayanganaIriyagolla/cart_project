<?php include 'connect.php';
if(isset($_POST['add_to_cart'])){

    $product_name = $_POST['product_name'];
    $product_price = $_POST['product_price'];
    $product_image = $_POST['product_image'];
    $product_quantity = 1;
 
    $select_cart = mysqli_query($conn, "SELECT * FROM `cart` WHERE name = '$product_name'");
 
    if(mysqli_num_rows($select_cart) > 0){
       $display_message[] = '<p class="message">product already added to cart</p>';
    }else{
       $insert_product = mysqli_query($conn, "INSERT INTO `cart`(name, price, image, quantity) 
       VALUES('$product_name', '$product_price', '$product_image', '$product_quantity')");
       $display_message[] = '<p class="message">product added to cart succesfully</p>';
    }
 
 }

?>
    <!-- header -->
<?php include 'header.php';?>

<!-- displaying product added or not msg -->

<div class="container">
<?php
if(isset($display_message)){
foreach($display_message as $display_message){
    echo '<div class="display_message"><span>'.$display_message.'</span>
    <i class="fas fa-times cross" onclick="this.parentElement.style.display=`none`;"></i>
    </div>';
};
};
?>
    <section class="products">
    <h1 class="heading">Lets Shop</h1>
    <div class="product_container">
<!-- php code to display products -->
<?php
      
      $select_products = mysqli_query($conn, "SELECT * FROM `products`");
      if(mysqli_num_rows($select_products) > 0){
         while($fetch_product = mysqli_fetch_assoc($select_products)){
      ?>

    <form action="" method="post">
         <div class="edit_form">
         <img src="images/<?php echo $fetch_product['image']; ?>" alt="">
            <h3><?php echo $fetch_product['name']; ?></h3>
            <div class="price">Price : $<?php echo $fetch_product['price']; ?></div>
            <input type="hidden" name="product_name" value="<?php echo $fetch_product['name']; ?>">
            <input type="hidden" name="product_price" value="<?php echo $fetch_product['price']; ?>">
            <input type="hidden" name="product_image" value="<?php echo $fetch_product['image']; ?>">
            <input type="submit" class="submit_btn cart_btn" value="Add to Cart" name="add_to_cart">
         </div>
      </form>
      <?php
         }
        }
      ?>
    </div>
</section>
</div>
<script src="js/script.js"></script>
</body>
</html>