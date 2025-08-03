@extends('admin.navbarAdmin')

@section('title')
    Home Page
@endsection

@section('content')
    <div class="container" style="text-align: center">
        <h1>Find Your Best Cloth</h1>
    </div>
    <div class="row justify-content-space-between">
        @foreach ($cloth as $c)
            <div class="col-md-3"style="padding-top:10px">
                <div class="card shadow border" style="width: 17rem; height: 300px;  margin-left:40px; align-items:center">
                    <img src="{{ $c->img_url }}" class="card-img-top img-fluid" style="width: 50%; height: 50%"
                        alt="...">
                    <div class="card-body p-2 mt-2">
                        <h5 class="card-title fs-4 fw-bold">{{ $c->name }}</h5>
                        <h6 class="fw-semibold my-3 text-secondary fs-5">Rp. {{ number_format($c->price, 0, ',', '.') }}
                        </h6>
                        <a href="/clothAdminDetail/{{ $c->id }}" class="btn" style="background-color:#C58940; color:white">More Detail</a>
                    </div>
                </div>
            </div>
        @endforeach
        <div class="d-flex justify-content-center my-5" >
            {{ $cloth->links()}}
        </div>
    </div>
@endsection
