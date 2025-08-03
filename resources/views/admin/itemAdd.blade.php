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
        <div class="container-fluid vh-100" style="padding-top:30px;">
            <div class="">
                <div class="rounded d-flex justify-content-center">
                    <div class="col-md-4 col-sm-12 shadow-lg p-5 bg-light">
                        <div class="text-center">
                            <h3 class="text" style="color:#C58940">Add Item</h3>
                        </div>
                        <form action="/storeCloth" method="POST" enctype="multipart/form-data">
                            @csrf
                            <div class="p-4">
                                <div class="mb-3">
                                    <label for="formFile" class="form-label">Clothes Images</label>
                                    <input name="file" id="file" class="form-control" type="file">
                                </div>
                                <div class="mb-3">
                                    <span class=""><i class="bi text-white"></i>Clothes Name</span>
                                    <input name="name" id="name" type="text" class="form-control" placeholder="(5-20 letters)">
                                </div>
                                <div class="mb-3">
                                    <span class=""><i class="bi text-white"></i>Clothes Desc</span>
                                    <input name="desc" id="desc" type="text" class="form-control" placeholder="(min 5 letters)">
                                </div>
                                <div class="mb-3">
                                    <span class=""><i class="bi text-white"></i>Clothes Price</span>
                                    <input name="price" id="price" type="number" class="form-control" placeholder=" ≥ 1000" min="1000">
                                </div>
                                <div class="mb-3">
                                    <span class=""><i class="bi text-white"></i>Clothes Stock</span>
                                    <input name="qty" id="qty"  type="number" class="form-control" placeholder=" ≥ 1" min="1">
                                </div>
                                <div class="d-flex justify-content-center">
                                    <button type="submit" style="background-color:#C58940; color:white"
                                        class="btn">Add Item</button>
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
