@extends('layouts.app')

@section('mainContent')

@foreach ($macskak as $item)
<p>{{ "$item->name egy $item->breed fajba tartozó $item->color színű $item->age korú, világuralomra törő " . ($item->isFemale ? "nőstény." : "kandúr.") }}</p>
<a href="{{ route("cats.show", $item) }}"><strong>Mutasd ennek a macskának az összes adatát</strong></a>
@endforeach

@endsection