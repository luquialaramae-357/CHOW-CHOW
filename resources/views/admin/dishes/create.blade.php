@extends('layouts.admin')

@section('title', 'Add Dish')

@section('content')
<div class="card card-outline-primary shadow-sm">
    <div class="card-header bg-dark text-white">
        <i class="page-icon">
            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 640 640" width="25px" height="25px" fill="#ffffff"><!--!Font Awesome Free v7.0.0 by @fontawesome - https://fontawesome.com License - https://fontawesome.com/license/free Copyright 2025 Fonticons, Inc.--><path d="M352 128C352 110.3 337.7 96 320 96C302.3 96 288 110.3 288 128L288 288L128 288C110.3 288 96 302.3 96 320C96 337.7 110.3 352 128 352L288 352L288 512C288 529.7 302.3 544 320 544C337.7 544 352 529.7 352 512L352 352L512 352C529.7 352 544 337.7 544 320C544 302.3 529.7 288 512 288L352 288L352 128z"/></svg>
        </i>
        <span class="ms-2">Add Dish</span>
    </div>

    <div class="card-body">
        @if(session('success'))
            <div class="alert alert-success">{{ session('success') }}</div>
        @endif

        {{-- Validation errors --}}
        @if ($errors->any())
            <div class="alert alert-danger">
                <strong>Please fix the following:</strong>
                <ul class="mb-0">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('admin.dishes.store') }}" method="POST" enctype="multipart/form-data">
            @csrf

            <div class="row g-3">
                {{-- Dish Name --}}
                <div class="col-md-6">
                    <div class="input-container">
                        <input type="text" name="title" value="{{ old('title') }}" class="custom-input" required>
                        <label class="custom-label">Dish Name</label>
                    </div>
                    @error('title') <small class="text-danger">{{ $message }}</small> @enderror
                </div>

                {{-- Description --}}
                <div class="col-md-6">
                    <div class="input-container">
                        <input type="text" name="slogan" value="{{ old('slogan') }}" class="custom-input" required>
                        <label class="custom-label">Description</label>
                    </div>
                    @error('slogan') <small class="text-danger">{{ $message }}</small> @enderror
                </div>
            </div>

            <div class="row g-3 mt-2">
                {{-- Price --}}
                <div class="col-md-6">
                    <div class="input-container">
                        <input type="number" step="0.01" name="price" value="{{ old('price') }}" class="custom-input" required>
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
                                <option value="{{ $category->c_id }}" {{ (string) old('c_id') === (string) $category->c_id ? 'selected' : '' }}>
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
                {{-- Image --}}
                <div class="col-md-6">
                    <div class="input-container file-input-wrapper">
                        <div class="mt-3 position-relative" style="width:100%; height:250px;">

                            {{-- Preview image (hidden by default) --}}
                            <img id="preview" 
                                 src="" 
                                 class="img-thumbnail border rounded-4 w-100 h-100 d-none position-absolute top-0 start-0" 
                                 style="object-fit:cover; z-index:2;" 
                                 alt="Preview">

                            {{-- Placeholder (shown initially) --}}
                            <div id="placeholder"
                                 class="d-flex flex-column align-items-center justify-content-center border rounded-4 bg-light position-absolute top-0 start-0 w-100 h-100"
                                 style="z-index:1;">
                                <i>
                                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 640 640" width="40px" height="40px" fill="#5c2f02">
                                        <path d="M160 96C124.7 96 96 124.7 96 160V480C96 515.3 124.7 544 160 544H480C515.3 544 544 515.3 544 480V160C544 124.7 515.3 96 480 96H160zM224 176C250.5 176 272 197.5 272 224C272 250.5 250.5 272 224 272C197.5 272 176 250.5 176 224C176 197.5 197.5 176 224 176zM368 288C376.4 288 384.1 292.4 388.5 299.5L476.5 443.5C481 450.9 481.2 460.2 477 467.8C472.8 475.4 464.7 480 456 480H184C175.1 480 166.8 475 162.7 467.1C158.6 459.2 159.2 449.6 164.3 442.3L220.3 362.3C224.8 355.9 232.1 352.1 240 352.1C247.9 352.1 255.2 355.9 259.7 362.3L286.1 400.1L347.5 299.6C351.9 292.5 359.6 288.1 368 288.1z"/>
                                    </svg>
                                </i>
                                <p class="mt-2 text-muted">Select an image</p>
                            </div>
                        </div>

                        <input type="file" name="img" id="imgUpload" class="file-input" accept="image/*" onchange="previewImage(event)">
                        <label for="imgUpload" class="btn btn-primary mt-2">Choose Image</label>
                    </div>
                    @error('img') <small class="text-danger">{{ $message }}</small> @enderror
                </div>
            </div>

            <div class="save-cancel mt-4">
                <button type="submit" class="btn btn-primary">Save</button>
                <a href="{{ route('admin.dishes.index') }}" class="btn btn-secondary">Cancel</a>
            </div>
        </form>
    </div>
</div>

{{-- Preview script --}}
<script>
    function previewImage(event) {
        const reader = new FileReader();
        reader.onload = function() {
            const preview = document.getElementById('preview');
            const placeholder = document.getElementById('placeholder');
            preview.src = reader.result;
            preview.classList.remove('d-none'); 
            placeholder.classList.add('d-none');  
        };
        if (event.target.files && event.target.files[0]) {
            reader.readAsDataURL(event.target.files[0]);
        }
    }
</script>
@endsection
