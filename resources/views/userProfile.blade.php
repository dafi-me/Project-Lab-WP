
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
    <div class="container mt-5" style="padding-top: 90px ">

        <div class="row d-flex justify-content-center">

            <div class="col-md-7">

                <div class="card p-3 py-4">

                    <div class="text-center">
                        <h1>My Profile</h1>
                        {{-- <img src="https://i.imgur.com/bDLhJiP.jpg" width="100" class="rounded-circle"> --}}
                    </div>
                    <div class="text-center mt-3">
                        <span class="bg-secondary p-1 px-4 rounded text-white">Member</span>
                        <h5 class="mt-2 mb-0">Username: {{ Auth::user()->username }}</h5>
                        <span>{{ Auth::user()->email }}</span>

                        <div class="px-4 mt-1">
                            <p class="fonts">Address: {{ Auth::user()->address }}</p>
                        </div>

                        <div class="px-4 mt-1">
                            <p class="fonts">Phone: {{ Auth::user()->phone_number }}</p>
                        </div>

                        <div class="buttons">
                            <button  class="btn px-4 ms-3" style="background-color: #C58940" ><a href="editProfile/{{ Auth::user()->id }}" style="text-decoration: none; color:white;"> Edit Profile</a></button>
                            <button class="btn px-4 ms-3" style="background-color: #C58940"><a href="editPassword/{{ Auth::user()->id }}" style="text-decoration: none; color:white;"> Change Password</a></button>
                        </div>

                    </div>
                </div>

            </div>

        </div>

    </div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.0-beta1/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
