<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Bootstrap 5 Login Form Example</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet"
        integrity="sha384-EVSTQN3/azprG1Anm3QDgpJLIm9Nao0Yz1ztcQTwFspd3yD65VohhpuuCOmLASjC" crossorigin="anonymous">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.5.0/font/bootstrap-icons.css">
    <link rel="stylesheet" href="form.css">
</head>

<body>
    <div class="BG" style="background-image: linear-gradient(rgba(67, 68, 71, 0.7), rgba(67, 68, 71, 0.7)), url(assets/maiboutiqueBG.jpg);">
        <div class="container-fluid vh-100" style="padding-top:20px;">
            <div class="">
                <div class="rounded d-flex justify-content-center">
                    <div class="col-md-4 col-sm-10 shadow-lg p-10 bg-light">
                        <div class="text-center"style="padding-top:30px;">
                            <h3 class="text" style="color:#C58940">CREATE AN ACCOUNT</h3>
                        </div>
                        <form action={{url('/signUp')}} method="POST" enctype="multipart/form-data">
                            {{csrf_field()}}
                            <div class="p-4">
                                <div class="mb-3">
                                    <span class="" ><i
                                            class="bi text-white"></i>Username</span>
                                    <input name="username" type="text" id="username" class="form-control" placeholder="(5-20 letters)">
                                    @error('username')
                                        {{$message}}
                                    @enderror
                                </div>
                                <div class="mb-3">
                                    <span class=""><i
                                            class="bi text-white"></i>Email</span>
                                    <input name="email" type="email" id="email" class="form-control" placeholder="(use @)">
                                    @error('email')
                                        {{$message}}
                                    @enderror
                                </div>
                                <div class="mb-3">
                                    <span class="" ><i
                                            class="bi text-white"></i>Password</span>
                                    <input name="password" type="password" id="password" class="form-control" placeholder="(5-20 letters)">
                                    @error('password')
                                        {{$message}}
                                    @enderror
                                </div>
                                <div class="mb-3">
                                    <span class="" ><i
                                            class="bi text-white"></i>Phone Number</span>
                                    <input name="phone_number" type="text" id="phone_number" class="form-control" placeholder="(10-13 numbers)">
                                    @error('phone_number')
                                        {{$message}}
                                    @enderror
                                </div>
                                <div class="mb-3">
                                    <span class="" ><i
                                            class="bi text-white"></i>Address</span>
                                    <input name="address" type="text" id="address" class="form-control" placeholder="(min 5 letters)">
                                    @error('address')
                                        {{$message}}
                                    @enderror
                                </div>
                                <div class="form-check">
                                    <input class="form-check-input" type="checkbox" value=""
                                     id="flexCheckDefault">
                                    <label class="form-check-label" for="flexCheckDefault">
                                        I agree all statements in Terms of service
                                    </label>
                                </div>
                                <div class="d-flex justify-content-center" style="padding-top:40px;">
                                    <button type="submit"
                                    style="background-color:#C58940" class="btn btn-block text-body">Register</button>
                                  </div>
                                <p class="text-center mt-5">Have already an account?
                                    <span class="text"><a href={{url('/signIn')}} style="color:#C58940; text-decoration:none">Sign In</a></span>
                                </p>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</body>

</html>
