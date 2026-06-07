@extends('layouts.admin')

@section('title', 'Edit Dish')

@section('content')
<div class="card card-outline-primary shadow-sm">
    <div class="card-header bg-dark text-white">
        <i class="page-icon"><svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 640 640" fill="currentColor" width="25px" height="25px"><!--!Font Awesome Free v7.0.0 by @fontawesome - https://fontawesome.com License - https://fontawesome.com/license/free Copyright 2025 Fonticons, Inc.--><path d="M535.6 85.7C513.7 63.8 478.3 63.8 456.4 85.7L432 110.1L529.9 208L554.3 183.6C576.2 161.7 576.2 126.3 554.3 104.4L535.6 85.7zM236.4 305.7C230.3 311.8 225.6 319.3 222.9 327.6L193.3 416.4C190.4 425 192.7 434.5 199.1 441C205.5 447.5 215 449.7 223.7 446.8L312.5 417.2C320.7 414.5 328.2 409.8 334.4 403.7L496 241.9L398.1 144L236.4 305.7zM160 128C107 128 64 171 64 224L64 480C64 533 107 576 160 576L416 576C469 576 512 533 512 480L512 384C512 366.3 497.7 352 480 352C462.3 352 448 366.3 448 384L448 480C448 497.7 433.7 512 416 512L160 512C142.3 512 128 497.7 128 480L128 224C128 206.3 142.3 192 160 192L256 192C273.7 192 288 177.7 288 160C288 142.3 273.7 128 256 128L160 128z"/></svg></i> Edit Dish
    </div>

    <div class="card-body">
        <form action="{{ route('admin.dishes.update', $dish->d_id) }}" method="POST" enctype="multipart/form-data">
            @csrf
            @method('PUT')

            <div class="row g-3">
                {{-- Dish Name --}}
                <div class="col-md-6">
                    <div class="input-container">
                        <input type="text" name="title" value="{{ old('title', $dish->title) }}" 
                               class="custom-input" required>
                        <label class="custom-label">Dish Name</label>
                    </div>
                    @error('title') <small class="text-danger">{{ $message }}</small> @enderror
                </div>

                {{-- Description --}}
                <div class="col-md-6">
                    <div class="input-container">
                        <input type="text" name="slogan" value="{{ old('slogan', $dish->slogan) }}" 
                               class="custom-input" required>
                        <label class="custom-label">Description</label>
                    </div>
                    @error('slogan') <small class="text-danger">{{ $message }}</small> @enderror
                </div>
            </div>

            <div class="row g-3 mt-2">
                {{-- Price --}}
                <div class="col-md-6">
                    <div class="input-container">
                        <input type="number" step="0.01" name="price" 
                               value="{{ old('price', $dish->price) }}" class="custom-input" required>
                        <label class="custom-label">Price (₱)</label>
                    </div>
                    @error('price') <small class="text-danger">{{ $message }}</small> @enderror
                </div>

                {{-- Category --}}
                <div class="col-md-6">
                    <div class="input-container">
                        <select name="c_id" class="custom-input" required>
                            <option value="" disabled selected hidden></option>
                            @foreach($categories as $category)
                                <option value="{{ $category->c_id }}" 
                                    {{ (string) old('c_id', $dish->c_id) === (string) $category->c_id ? 'selected' : '' }}>
                                    {{ $category->title }}
                                </option>
                            @endforeach
                        </select>
                        <label class="custom-label">Select Category</label>
                    </div>
                    @error('c_id') <small class="text-danger">{{ $message }}</small> @enderror
                </div>
            </div>

            <div class="row g-3 mt-2">
                {{-- Dish Image --}}
                <div class="col-md-6">
                    <div class="input-container file-input-wrapper">
                        
                        <div class="mt-3">
                            <img id="preview" 
                                 src="{{ $dish->img ? asset('uploads/dishes/'.$dish->img) : 'https://via.placeholder.com/250x250?text=No+Image' }}" 
                                 class="img-thumbnail" style="width:100%; height:250px; object-fit:cover;">

                        </div>
                        <input type="file" name="img" id="imgUpload" class="file-input" accept="image/*" onchange="previewImage(event)">
                        <label for="imgUpload" class="btn btn-primary mt-2">Choose Image</label>
                    </div>
                    @error('img') <small class="text-danger">{{ $message }}</small> @enderror
                </div>

                
            </div>
            <div class="save-cancel">
                <button type="submit" class="btn btn-primary">Update</button>
                <a href="{{ route('admin.dishes.index') }}" class="btn btn-secondary">Cancel</a>
            </div>

            
        </form>
    </div>
</div>

{{-- Preview script --}}
<script>
    function previewImage(event) {
        const reader = new FileReader();
        reader.onload = function(){
            document.getElementById('preview').src = reader.result;
        };
        reader.readAsDataURL(event.target.files[0]);
    }
</script>

{{-- Custom Input Styles --}}

@endsection
