@extends('admin.navbarAdmin')


@section('content')
    <div class="container" style="text-align: center">
        <h1>Search Your Favourite Clothes!</h1>
    </div>
    <form action={{route('searchAdmin')}}>
        <div class="input-group" style="padding-right: 30px; padding-left:30px; justify-content:space-between">
            <input type="search" class="form-control rounded" name="title" placeholder="Search" aria-label="Search">
            <button class="btn btn-outline" style="margin-left:15px; border-radius:5px; color:white; background-color:#C58940" type="submit">search</button>
        </div>
    </form>
    <div class="row justify-content-space-between">
        @foreach ($search_product as $product)
            <div class="col-md-3"style="padding-top:10px">
                <div class="card shadow border" style="width: 17rem; height: 300px;  margin-left:40px; align-items:center">
                    <img src="{{ $product->img_url }}" class="card-img-top img-fluid" style="width: 50%; height: 50%"
                        alt="...">
                    <div class="card-body p-2 mt-2">
                        <h5 class="card-title fs-4 fw-bold">{{ $product->name }}</h5>
                        <h6 class="fw-semibold my-3 text-secondary fs-5">Rp. {{ number_format($product->price, 0, ',', '.') }}
                        </h6>
                        <a href="/clothAdminDetail/{{$product->id}}" class="btn" style="background-color:#C58940; color:white" >More Detail</a>
                    </div>
                </div>
            </div>
        @endforeach
        <div class="d-flex justify-content-center" style="margin: 2rem">
            {{ $search_product->links() }}
        </div>
    </div>
@endsection
