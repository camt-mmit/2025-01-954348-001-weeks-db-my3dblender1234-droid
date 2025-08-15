@extends('products.main',[
    'title' => $product->name,
    ])

@section('content')
    <dl class="app-cmp-data-detail">
        <dt>Code</dt>
        <dd>{{$product->code}}</dd>

        <dt>Name</dt>
        <dd>{{$product->name}}</dd>

        <dt>Price</dt>
        <dd>{{$product->price}}</dd>
    </dl>

    <pre>{{ $product->desciption }}</pre>
@endsection