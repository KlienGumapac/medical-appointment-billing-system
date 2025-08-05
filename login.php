<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <meta name="description" content="">
    <meta name="author" content="">

    <title>MEDICAL SYSTEM</title>

    <link href="vendor/fontawesome-free/css/all.min.css" rel="stylesheet" type="text/css">
    <link
        href="https://fonts.googleapis.com/css?family=Nunito:200,200i,300,300i,400,400i,600,600i,700,700i,800,800i,900,900i"
        rel="stylesheet">

    <link href="css/sb-admin-2.min.css" rel="stylesheet">

</head>
<style>
    .toggle-btn {
        cursor: pointer;
        padding: 10px;
        border: 1px solid #ccc;
        border-radius: 5px;
        margin: 5px;
        display: inline-block;
    }

    .active {
        color: white;
    }

    .guest.active {
        background-color: blue;
    }

    .user.active {
        background-color: blue;
    }

    .admin.active {
        background-color: blue;
    }
</style>

<body class="bg-gradient-primary d-flex justify-content-center align-items-center vh-100">
<div class="card shadow-lg border-0 rounded-lg p-4" style="width: 350px;">
    <div class="card-body">
        <h3 class="text-center text-gray-900 mb-4">Login</h3>
        <div class="text-center mb-3">
            <span class="toggle-btn guest" onclick="setRole('Guest')">Guest</span>
            <span class="toggle-btn user" onclick="setRole('User')">User</span>
            <span class="toggle-btn admin" onclick="setRole('Admin')">Admin</span>
        </div>
        <form class="user" action="php/login.php" method="POST">
            <input type="hidden" name="user_type" id="user_type" value=""> 
            <div class="form-group">
                <input type="email" class="form-control form-control-user" name="email" placeholder="Enter Email Address..." required>
            </div>
            <div class="form-group">
                <input type="password" class="form-control form-control-user" name="password" placeholder="Password" required>
            </div>
            <button type="submit" class="btn btn-primary btn-user btn-block">Login</button>
        </form>
        <div class="text-center mt-3">
            <a href="#" data-toggle="modal" data-target="#registerModal">Register</a>
        </div>
    </div>
</div>

<script>
    function setRole(role) {
        document.getElementById('user_type').value = role; 
        document.querySelectorAll('.toggle-btn').forEach(btn => btn.classList.remove('active'));
        document.querySelector('.' + role.toLowerCase()).classList.add('active');
    }
</script>


    <div class="modal fade" id="registerModal" tabindex="-1" role="dialog" aria-labelledby="registerModalLabel" aria-hidden="true">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="registerModalLabel">Register</h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body">
                    <form action="php/register.php" method="POST">
                        <div class="form-group">
                            <input type="text" class="form-control" name="first_name" placeholder="First Name">
                        </div>
                        <div class="form-group">
                            <input type="text" class="form-control" name="middle_name" placeholder="Middle Name">
                        </div>
                        <div class="form-group">
                            <input type="text" class="form-control" name="last_name" placeholder="Last Name">
                        </div>
                        <div class="form-group">
                            <input type="email" class="form-control" name="email" placeholder="Email">
                        </div>
                        <div class="form-group">
                            <input type="password" class="form-control" name="password" placeholder="Password">
                        </div>
                        <div class="form-group">
                            <input type="text" class="form-control" name="contact" placeholder="Contact">
                        </div>
                        <div class="form-group">
                            <input type="number" class="form-control" name="age" placeholder="Age">
                        </div>
                        <div class="form-group">
                            <select class="form-control" name="sex">
                                <option value="">Select Sex</option>
                                <option value="Male">Male</option>
                                <option value="Female">Female</option>
                            </select>
                        </div>
                        <button type="submit" class="btn btn-primary btn-block">Register</button>
                    </form>

                </div>
            </div>
        </div>
    </div>


    <script src="vendor/jquery/jquery.min.js"></script>
    <script src="vendor/bootstrap/js/bootstrap.bundle.min.js"></script>

    <script src="vendor/jquery-easing/jquery.easing.min.js"></script>

    <script src="js/sb-admin-2.min.js"></script>
 

</body>

</html>