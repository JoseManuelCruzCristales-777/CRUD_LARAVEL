@extends('layout.app')

@section('title', 'Create product')

@section('content')

<div class="container">


    <h1>Detalles Producto</h1>

          <div class="mb-3">
            <b>ID:</b> {{ $product->id }}
          </div>

          <div class="mb-3">
            <b>Name:</b> {{ $product->name }}
          </div>

          <div class="mb-3">
            <b>Description:</b> {{ $product->description }}
          </div>

          <div class="mb-3">
            <b>Created At:</b> {{ $product->created_at }}
          </div>

          <div class="mb-3">
            <b>Updated At:</b> {{ $product->updated_at }}
          </div>


          <a href="{{ route('products.index') }}" class="btn btn-secondary"><i class="bi bi-arrow-left"></i> Back</a>


</div>

@endsection