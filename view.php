<!doctype html>
<html lang="en">
  <head>
    <!-- Required meta tags -->
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-EVSTQN3/azprG1Anm3QDgpJLIm9Nao0Yz1ztcQTwFspd3yD65VohhpuuCOmLASjC" crossorigin="anonymous">

    <title>Fetching Data</title>
  </head> 
  <body>
    <h1 class="text-center mt-3 text-success">User Data List</h1>
    <div class="container">
        <div class="row">
            <div class="col-8 mx-auto">
                <button type="submit" class="btn btn-secondary mb-3"><a href="register.php" style="text-decoration:none; color:white">Add User</a></button>
                <table class="table table-striped table-hover ">


                <tr>
                    <th>id</th>
                    <th>Name</th>
                    <th>Email</th>
                    <th>Password</th> 
                    <th>Status</th>
                    <th colspan="2" class="text-center">Action</th>
                </tr>
                <?php
                include "connection.php";
                $query=mysqli_query($con , "SELECT * FROM form");
                
                foreach($query as $data){
                ?>
                <tr>
                    <td> <?php echo $data['id']; ?> </td>
                    <td> <?php echo $data['Name']; ?> </td>
                    <td> <?php echo $data['Email']; ?> </td>
                    <td> <?php echo $data['Password']; ?> </td>
                    <td> <?php echo $data['status']; ?> </td>
                    

                    <!--Update Modal -->

                    <td><button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#update<?php echo $data['id']; ?>">
                       Edit
                    </button></td>

                    <div class="modal fade" id="update<?php echo $data['id']; ?>" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
                      <div class="modal-dialog">
                        <div class="modal-content">
                          <form action="code.php" method="post">
                          <div class="modal-header">
                            <h1 class="modal-title fs-5" id="exampleModalLabel">Update Data</h1>
                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                          </div>

                          <div class="modal-body">
                            <input type="hidden" class="form-control mt-3" value="<?php echo $data['id']; ?>" name="id" >
                            <input type="text" class="form-control mt-3" value="<?php echo $data['Name']; ?>" name="name" >
                            <input type="email" class="form-control mt-3" value="<?php echo $data['Email']; ?>" name="email" >
                            <input type="text" class="form-control mt-3" value="<?php echo $data['Password']; ?>" name="pass" >
                            <input type="text" class="form-control mt-3" value="<?php echo $data['status']; ?>" name="status" >
                            

                          </div>

                          <div class="modal-footer">
                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                            <button type="submit" class="btn btn-primary" name="update">Update</button>
                          </div>
                          </form>
                        </div>
                      </div>
                    </div>
                    <!--Update Modal End -->

                    <!-- Delete Modal -->

                    <td><button type="button" class="btn btn-danger" data-bs-toggle="modal" data-bs-target="#delete<?php echo $data['id']; ?>">
                       Delete
                    </button></td>

                    <div class="modal fade" id="delete<?php echo $data['id']; ?>" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
                      <div class="modal-dialog">
                        <div class="modal-content">
                          <form action="code.php" method="post">
                          <div class="modal-header">
                            <h1 class="modal-title fs-5" id="exampleModalLabel">Delete Data</h1>
                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                          </div>
                          <div class="modal-body">
                            <input type="hidden" class="form-control mt-3" value="<?php echo $data['id']; ?>" name="id" >
                            Do you really want to delete this data !?
                          </div>
                          <div class="modal-footer">
                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                            <button type="submit" class="btn btn-danger" name="delete">Delete</button>
                          </div>
                          </form>
                        </div>
                      </div>
                    </div>
                    <!-- Delete Modal End -->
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
    <!--
    <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.9.2/dist/umd/popper.min.js" integrity="sha384-IQsoLXl5PILFhosVNubq5LC7Qb9DXgDA9i+tQ8Zj3iwWAwPtgFTxbJ8NT4GN1R8p" crossorigin="anonymous"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.min.js" integrity="sha384-cVKIPhGWiC2Al4u+LWgxfKTRIcfu0JTxR+EQDz/bgldoEyl4H0zUF0QKbrJ0EcQF" crossorigin="anonymous"></script>
    -->
  </body>
</html>

