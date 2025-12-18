<?php
@include 'connect.php';
//update
if(isset($_POST['update_cart_quantity'])){
    $update_value = $_POST['update_quantity'];
    //update value
    $update_id = $_POST['update_quantity_id'];
    $update_quantity_query = mysqli_query($conn, "UPDATE `cart` SET quantity = '$update_value' WHERE id = '$update_id'");
    if($update_quantity_query){
       header('location:cart.php');
    };
 };
 
 if(isset($_GET['remove'])){
    $remove_id = $_GET['remove'];
    mysqli_query($conn, "DELETE FROM `cart` WHERE id = '$remove_id'");
    header('location:cart.php');
 };
 
 if(isset($_GET['delete_all'])){
    mysqli_query($conn, "DELETE FROM `cart`");
    header('location:cart.php');
 }
?>
<!-- 3rd add header -->
<?php include 'header.php';?>

    <div class="container">
        <section class="shopping_cart">
            <h1 class="heading">My Cart</h1>
<table>
  

    <?php
$select_cart_products = mysqli_query($conn, "SELECT * FROM `cart`");
$grand_total=0;
$num=1;
if(mysqli_num_rows($select_cart_products) > 0){
    echo "  <thead>
    <th>Sl No</th>
    <th>Product Name</th>
    <th>Product Image</th>
    <th>Product Price</th>
    <th>Product Quantity</th>
    <th>Total Price</th>
    <th>Action</th>
</thead>
<tbody>";
   while($fetch_cart_product = mysqli_fetch_assoc($select_cart_products)){
    ?>
        <tr>
            <td><?php echo $num; ?></td>
            <td><?php echo $fetch_cart_product['name']; ?></td>
            <td> <img src="images/<?php echo $fetch_cart_product['image']; ?>"  alt=""> </td>
            <td>$<?php echo number_format($fetch_cart_product['price']); ?></td>
            <td>
            <form action="" method="post">
                  <input type="hidden" name="update_quantity_id"  value="<?php echo $fetch_cart_product['id']; ?>" >
                  <div class="quantity_box">
                  <input type="number" name="update_quantity" min="1"  value="<?php echo $fetch_cart_product['quantity']; ?>" >
                  <input type="submit" value="update" name="update_cart_quantity" class="update_quantity">
                  </div>
                </form>   
            </td>
            <td>$<?php echo $sub_total = number_format($fetch_cart_product['price'] * $fetch_cart_product['quantity']); ?></td>
            <td><a href="cart.php?remove=<?php echo $fetch_cart_product['id']; ?>" onclick="return confirm('remove item from cart?')" 
            class="delete_btn"> 
            <i class="fas fa-trash"></i> Remove</a></td>
        </tr>
       
<?php
$grand_total += ($fetch_cart_product['price'] * $fetch_cart_product['quantity']);
$num++;
   }
}else{
    echo "<div class='empty_text message'>Cart is empty</div>";
}
?>
    </tbody>
</table>

<!--table eke yata tika-->
<?php
if($grand_total>0){
    echo "<div class='table_bottom'><a href='shop_product.php' class='bottom_btn'>Continue Shopping</a>";
    ?>
    <h3 class='bottom_btn'>Grand Total : $<span><?php echo number_format($grand_total)?> </span></h3>

<a href="cart.php?delete_all" onclick="return confirm('are you sure you want to delete all?');" class="delete_all_btn">
             <i class="fas fa-trash"></i>Delete All</a>
             <?php 
  }  else{
    echo "";
}
?>
</section>
</div> 
<script src="js/script.js"></script>
</body>
</html>