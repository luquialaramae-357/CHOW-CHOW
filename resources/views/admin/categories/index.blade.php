@extends('layouts.admin')

@section('title', 'Categories')

@section('content')
<div class="card card-outline-primary">
    <div class="card-header bg-dark text-white">All Categories</div>

    <div class="card-body">
        @if(session('success'))
            <div class="alert alert-success">{{ session('success') }}</div>
        @endif

        <div class="table-responsive m-t-10"> 
            <table class="table table-hover table-bordered">
                <thead> 
                    <tr class="tbl-header">
                        <th style="width: 35%;">Name</th>
                        <th style="width: 25%;">Image</th>
                        <th style="width: 25%;">Date</th>
                        <th style="width: 15%;">Actions</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse($categories as $category)
                        <tr>
                            <td>{{ $category->title }}</td>

                            <td>
                                @if($category->image)
                                    <center>
                                        <img src="{{ asset('uploads/categories/'.$category->image) }}" 
                                             class="img-responsive radius" 
                                             style="height:100px; width:100%; object-fit: cover;">
                                    </center>
                                @endif
                            </td>

                            <td>{{ $category->created_at->format('Y-m-d') }}</td>

                            <td>
                                <form action="{{ route('admin.categories.destroy', $category->c_id) }}" 
                                      method="POST" 
                                      onsubmit="return confirm('Are you sure you want to delete this category?');" 
                                      style="display:inline-block;">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-danger btn-sm">Delete</button>
                                </form>

                                <a href="{{ route('admin.categories.edit', $category->c_id) }}" 
                                   class="btn btn-info btn-sm">Edit</a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" class="text-center">No Categories Found</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
