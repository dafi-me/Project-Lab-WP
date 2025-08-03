<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.0-beta1/dist/css/bootstrap.min.css">
    <title>Document</title>
</head>

<body>
    @include('navbar')
    <div class="BG">
        <div class="container-fluid vh-100" style="padding-top:50px;">
            <div class="">
                <div class="rounded d-flex justify-content-center">
                    <div class="col-md-4 col-sm-12 shadow-lg p-5 bg-light">
                        <div class="text-center" style="color:#C58940">
                            <h3 class="text">Update Profile</h3>
                        </div>
                        <form action="/edit/{{$user->id}}" method="POST" enctype="multipart/form-data">
                            @csrf
                            {{method_field('PUT')}}
                            <div class="p-4">
                                <div class="mb-3">
                                    <span class="" ><i
                                            class="bi text-white"></i>Username</span>
                                    <input name="username" type="text" class="form-control" placeholder="Username">
                                </div>
                                <div class="mb-3">
                                    <span class="" ><i
                                            class="bi text-white"></i>Email</span>
                                    <input name="email" type="text" class="form-control" placeholder="Email">
                                </div>
                                <div class="mb-3">
                                    <span class="" ><i
                                            class="bi text-white"></i>Phone Number</span>
                                    <input name="phone_number" type="text" class="form-control" placeholder="Phone Number">
                                </div>
                                <div class="mb-3">
                                    <span class="" ><i
                                            class="bi text-white"></i>Address</span>
                                    <input name="address" type="text" class="form-control" placeholder="Address">
                                </div>
                                <div class="d-flex justify-content-center">
                                    <button type="submit" style="background-color:#C58940; color:white"
                                    class="btn">Save Update</button>
                                </div>
                                <div class="d-flex justify-content-center" style="padding-top:10px;">
                                    <button type="button" style="background-color:rgb(190, 5, 5)"
                                        class="btn"><a href="/profile">Back</a></button>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.0-beta1/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>
