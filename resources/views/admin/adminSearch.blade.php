@extends('admin.navbarAdmin')


@section('content')
    <div class="container" style="text-align: center">
        <h1>Search Your Favourite Clothes!</h1>
    </div>
    <form action={{ route('searchAdmin') }}>
        <div class="input-group" style="padding-right: 30px; padding-left:30px; justify-content:space-between">
            <input type="search" class="form-control rounded" name="title" placeholder="Search" aria-label="Search">
            <button class="btn btn-outline"
                style="margin-left:15px; border-radius:5px; color:white; background-color:#C58940"
                type="submit">search</button>
        </div>
    </form>
@endsection
