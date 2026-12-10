@extends('layouts.app')

@section('content')
<head>
<link rel="stylesheet" href="{{ asset('css/style7.css') }}">
</head>
<div class="container2">
    <div class="row">
        <div class="col-md-4">
            <div class="card">
            <a href="{{ route('addmatches') }}" >  <img src="{{ asset('./images/1721865.png') }}" class="card-img-top" alt="Image 1"  width="100px" height="80px" ></a>
                <div class="card-body">
                    <a href="{{ route('addmatches') }}" class="btn btn-success btn-lg btn-block">Ajouter un match</a>
                </div>
            </div>
        </div>
        <div class="col-md-4">
    <div class="card">
    <a href="{{ route('updatematches') }}" > <img src="{{ asset('./images/pngegg(3).png') }}" class="card-img-top" alt="Image 2" width="100px" height="80px"></a>
        <div class="card-body">
            <a href="{{ route('updatematches') }}" class="btn btn-success btn-lg btn-block">Modifier un match</a>
        </div>
    </div>
</div>

        <div class="col-md-4">
            <div class="card">
            <a href="" ><img src="{{ asset('./images/pngegg(2).png') }}" class="card-img-top" alt="Image 3"  width="100px" height="80px" ></a>

                <div class="card-body">
                <a href="{{ route('deletematches') }}" class="btn btn-danger btn-lg btn-block">Supprimer un match</a>
                </div>
            </div>
        </div>
    </div>
</div>

@endsection
