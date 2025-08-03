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
    @include('admin.navbarAdmin')
    <div class="BG">
        <div class="container-fluid vh-100" style="padding-top:50px;">
            <div class="">
                <div class="rounded d-flex justify-content-center">
                    <div class="col-md-4 col-sm-12 shadow-lg p-5 bg-light">
                        <div class="text-center">
                            <h3 class="text" style="color:#C58940">Update Password</h3>
                        </div>
                        <form action="/editPass/{{$user->id}}" method="POST" enctype="multipart/form-data">
                            @csrf
                            {{method_field('PUT')}}
                            <div class="p-4">
                                <div class="mb-3">
                                    <span class=""><i
                                            class="bi text-white"></i>Old Password</span>
                                    <input name="oldPassword" type="password" class="form-control" placeholder="(5-20 letters)">
                                </div>
                                <div class="mb-3">
                                    <span class=""><i
                                            class="bi text-white"></i>New Password</span>
                                    <input name="newPassword" type="password" class="form-control" placeholder="(5-20 letters)">
                                </div>
                                <div class="d-flex justify-content-center">
                                    <button type="submit" style="background-color:#C58940; color:white"
                                    class="btn">Save Update</button>
                                </div>
                                <div class="d-flex justify-content-center" style="padding-top:10px;">
                                    <button type="button" style="background-color:rgb(190, 5, 5)"
                                        class="btn"><a href="/profileAdmin" style="text-decoration: none; color:white">Back</a></button>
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
