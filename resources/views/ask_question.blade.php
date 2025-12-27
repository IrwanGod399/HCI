@extends('layout/layout-home')

@section('content')
<div style="display:flex;height: 100vh; overflow: hidden;background-color: white;">
    @include('layout/profilebar')
    <div class="container-question" style="flex: 1;">
        <h2 class="h2-question">Create Post</h2>
        <form action="/question" method="POST" enctype="multipart/form-data">
            @csrf
            <input type="text" class="input-question" name="title" placeholder="Title*" maxlength="300">
                @error('title')
                    <div class="error-message">{{ $message }}</div>
                @enderror
            <div class="tag-button-question">
                <input type="file" name="image" class="question-ttile3226">
            </div>
            <div style="padding-bottom: 9px;">
                <select class="input-question-category" id="categorySelect" name="category_id" style="width: 200px;">   
                    <option value="">Select Category</option>
                    <option value="1">Mobile Pentest</option>
                    <option value="2">Web Pentest</option>
                    <option value="3">Reverse Engineering</option>
                    <option value="4">DevOps</option>
                    <option value="5">DevSecOps</option>
                    <option value="6">Cryptography</option>
                </select>
            </div>
    
            <div class="editor-question">
                <textarea class="textarea-question" name="description" placeholder="Description"></textarea>
            </div>
    
            <div class="actions-question">
                <button type="submit">Publish your Question</button>
                <button disabled>Reset</button>
            </div>
        </form>
    </div>

</div>

@endsection