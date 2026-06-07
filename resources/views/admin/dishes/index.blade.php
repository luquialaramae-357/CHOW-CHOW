@extends('layouts.admin')

@section('title', 'All Menu')

@section('content')
<div class="card card-outline-primary">
    <div class="card-header bg-dark text-white">All Dishes</div>

    <div class="card-body">
        <div class="table-responsive m-t-10"> 
            <table class="table table-hover table-bordered">
                <thead>
                 <tr class="tbl-header">
                        <th style="width: 15%;">Category</th>
                        <th style="width: 15%;">Dish</th>
                        <th style="width: 25%;">Description</th>
                        <th style="width: 10%;">Price</th>
                        <th style="width: 20%;">Image</th>
                        <th style="width: 15%;">Action</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($dishes as $dish)
                        <tr>
                            <td>{{ $dish->category->title ?? 'N/A' }}</td>
                            <td>{{ $dish->title }}</td>
                            <td>{{ $dish->slogan }}</td>
                            <td>₱{{ number_format($dish->price, 2) }}</td>
                            <td>
                                @if($dish->img)
                                    <img src="{{ asset('uploads/dishes/'.$dish->img) }}" 
                                         class="img-fluid rounded" 
                                         style="height:100px; width:100%; object-fit: cover;">
                                @else
                                    <span class="text-muted">No Image</span>
                                @endif
                            </td>
                            <td>
                                <a href="{{ route('admin.dishes.edit', $dish->d_id) }}" class="btn btn-info btn-sm">Edit</a>
                                <form action="{{ route('admin.dishes.destroy', $dish->d_id) }}" method="POST" style="display:inline-block;">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-danger btn-sm"
                                        onclick="return confirm('Are you sure?')">Delete</button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="text-center">No Menu</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
