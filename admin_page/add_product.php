<!doctype html>
<html lang="en">
  <head>
    <!-- Required meta tags -->
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-EVSTQN3/azprG1Anm3QDgpJLIm9Nao0Yz1ztcQTwFspd3yD65VohhpuuCOmLASjC" crossorigin="anonymous">

    <title>Products</title>
  </head>
  <body> 
    <h1 class="text-center mt-3 text-success">Add Product</h1>
    
      <div class="container">
        <div class="row">
            <div class="col-10 mx-auto">
              <form action="../code.php" method="post" enctype="multipart/form-data">

                <input type="text" placeholder="Enter Product Name" class="form-control mt-3" name="p_name">

                <input type="text" placeholder="Enter Product Description" class="form-control mt-3" name="p_descript">

                <input type="text" placeholder="Enter Product Quantity" class="form-control mt-3" name="p_qty">

                <input type="text" placeholder="Enter Product Price" class="form-control mt-3" name="p_price">

               <select name="cat_id" class="form-control mt-3">
                <option value="">Select Category</option>

                <?php
                include("../connection.php");
                $query=mysqli_query($con,"SELECT * FROM category");
                foreach($query as $data){
                ?>
                <option value="<?php echo $data['cat_id']; ?> "><?php echo $data['cat_name'] ?></option>

                <?php
                }
                ?>
               </select>


               <input type="file" class="form-control mt-3" name="p_image">

               <button type="submit" class="btn btn-success mt-3" name="add_product">Add Product</button>
              </form>




              
              <h1 class="text-center mt-5 text-secondary">View Product</h1>

              <table class=" table table-hover table-striped mt-4">
                <tr class="text-center">
                  <th>Product ID</th>
                  <th>Product Name</th>
                  <th>Product Description</th>
                  <th>Product Quantity</th>
                  <th>Product Price</th>
                  <th>Product Image</th>
                </tr>
                

                <?php
                include("../connection.php");
                $query=mysqli_query($con,"SELECT * FROM add_product");
                foreach($query as $data){
                  ?>
                  <tr class="text-center">
                    <td> <?php echo $data['p_id']; ?> </td>
                    <td> <?php echo $data['p_name']; ?> </td>
                    <td> <?php echo $data['p_description']; ?> </td>
                    <td> <?php echo $data['p_qty']; ?> </td>
                    <td> <?php echo $data['p_price']; ?> </td>
                    <td><img src="../image/<?php echo $data['p_image']; ?>" alt="" width="80"></td>

                  </tr>

                  <?php
                }
                ?>
                

              </table>

            </div>
        </div>
    </div>
    
    

    <!-- Optional JavaScript; choose one of the two! -->

    <!-- Option 1: Bootstrap Bundle with Popper -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.bundle.min.js" integrity="sha384-MrcW6ZMFYlzcLA8Nl+NtUVF0sA7MsXsP1UyJoMp4YLEuNSfAP+JcXn/tWtIaxVXM" crossorigin="anonymous"></script>

    <!-- Option 2: Separate Popper and Bootstrap JS -->
    
    <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.9.2/dist/umd/popper.min.js" integrity="sha384-IQsoLXl5PILFhosVNubq5LC7Qb9DXgDA9i+tQ8Zj3iwWAwPtgFTxbJ8NT4GN1R8p" crossorigin="anonymous"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.min.js" integrity="sha384-cVKIPhGWiC2Al4u+LWgxfKTRIcfu0JTxR+EQDz/bgldoEyl4H0zUF0QKbrJ0EcQF" crossorigin="anonymous"></script>
   
  </body>
</html>