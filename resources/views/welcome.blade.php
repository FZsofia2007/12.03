@extends('layouts.app')

@section('mainContent')
<h5>It will be so good you will explode!</h5>

<a href="{{ route("cats.index" )}}">Az összes macsek lekérése</a>
@endsection