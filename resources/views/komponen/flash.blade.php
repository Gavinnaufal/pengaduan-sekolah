@if(session('sukses'))
    <div class="alert alert-sukses">{{ session('sukses') }}</div>
@endif

@if($errors->any())
    <div class="alert alert-error">
        <p></i>Terjadi kesalahan:</p>
        @foreach($errors->all() as $error)
            <p>{{ $error }}</p>
        @endforeach
    </div>
@endif
