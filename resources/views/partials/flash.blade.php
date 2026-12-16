@if(session('success'))
    <div class="alert alert-success">{{ session('success') }}</div>
@endif
@if(session('danger'))
    <div class="alert alert-danger">{{ session('danger') }}</div>
@endif
@if($errors->any())
    <div class="alert alert-danger">
        <div>Please check the following:</div>
        <ul class="mb-0">
            @foreach($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif
