@extends('layout/layout-home')

@section('content')
<div style="display:flex; height: 100vh; overflow: hidden; background-color: white;">
    @include('layout/profilebar')

    <div class="">
        <h2>Ganti Foto Profil</h2>

        @if(session('success'))
            <div style="color: green;">{{ session('success') }}</div>
        @endif

        <form action="{{ route('profile.updatePhoto') }}" method="POST" enctype="multipart/form-data">
            @csrf
            <div>
                <label for="photo">Foto Baru:</label>
                <input type="file" name="photo" id="photo" accept="image/*" required onchange="previewPhoto(event)">
            </div>

            @error('photo')
                <div style="color: red;">{{ $message }}</div>
            @enderror

            <button type="submit" style="margin-top: 10px;">Upload</button>
        </form>

        <div class="mt-3" style="margin-top: 20px;">
            <h4 id="pa" style="display:none;">Preview</h4>
            <img id="previewImage" style="display:none; width:100px; height:100px; object-fit:cover; border-radius:50%;">
            <p id="noImageText"></p>
        </div>
    </div>
</div>

<script>
    function previewPhoto(event) {
        const input = event.target;
        const reader = new FileReader();

        reader.onload = function () {
            document.getElementById('noImageText').style.display = 'none';
            const previewImage = document.getElementById('previewImage');
            const pa = document.getElementById('pa');
            pa.style.display = 'block'
            previewImage.style.display = 'block';
            previewImage.src = reader.result;
        };

        if (input.files && input.files[0]) {
            reader.readAsDataURL(input.files[0]);
        }
    }
</script>
@endsection
