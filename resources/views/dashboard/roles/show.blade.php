@extends('layouts.dashboard')

@section('title', $category->name)

@section('breabcrumb')
  <li class="breadcrumb-item active">Categories</li>
  <li class="breadcrumb-item active">{{ $category->name }}</li>
@endsection

@section('content')


<table class="table">
    <thead>
        <tr>
            <th></th>
            <th>Name</th>
            <th>Store</th>
            <th>Status</th>
            <th>Created At</th>
           
        </tr>
    </thead>
    <tbody>

        @php
        $products = $category->products()->with('store')->paginate(5);
        @endphp
       
             @forelse ( $products as $product )
            
        <tr>
            <td><img src="{{ asset('storage/' .$product->image) }}" height="50" alt=""></td>
          
            <td>{{ $product->name }}</td>
            <td>{{ $product->store->name}}</td>
            <td>{{ $product->status }}</td>
            <td>{{ $product->created_at }}</td>
            <td>
              
        </tr>
         @empty
         <tr>
            <td colspan="5">No Products defined..</td>
         </tr>
             @endforelse
       
    </tbody>
</table>

{{ $products->links() }}
@endsection