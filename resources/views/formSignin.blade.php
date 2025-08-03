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
        <div class="container-fluid vh-100" style="padding-top:160px;">
            <div class="">
                <div class="rounded d-flex justify-content-center">
                    <div class="col-md-4 col-sm-12 shadow-lg p-5 bg-light">
                        <div class="text-center">
                            <h3 class="text" style="color:#C58940">Sign In</h3>
                        </div>
                        <form action={{url('/signIn')}} method="POST" enctype="multipart/form-data">
                            @csrf
                            <div class="p-4">
                                <div class="input-group mb-3">
                                    <span class="input-group-text bg" style="background-color:#C58940" ><i
                                            class="bi bi-person-plus-fill text-white"></i></span>
                                    <input name="email" type="email" id="email" class="form-control" placeholder="Email address">
                                    @error('email')
                                        {{$message}}
                                    @enderror
                                </div>
                                <div class="input-group mb-3">
                                    <span class="input-group-text bg" style="background-color:#C58940"><i
                                            class="bi bi-key-fill text-white"></i></span>
                                    <input name="password" type="password" id="password" class="form-control" placeholder="Password">
                                    @error('password')
                                        {{$message}}
                                    @enderror
                                </div>
                                <div class="form-check">
                                    <input class="form-check-input" type="checkbox" value=""
                                     id="flexCheckDefault">
                                    <label class="form-check-label" for="flexCheckDefault">
                                        Remember Me
                                    </label>
                                </div>
                                <button class="btn text-center mt-2" style="background-color:#C58940; color:whitesmoke"  type="submit">
                                    Login
                                </button>
                                <p class="text-center mt-3">Don't have an account?
                                    <span class="text"><a href={{url('/signUp')}} style="color:#C58940; text-decoration:none">Sign Up</a></span>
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
