@session('errorMessages')
    @foreach($value as $errMsg)
        <div class="alert alert-danger" role="alert">
            {!! $errMsg !!}
        </div>
    @endforeach
@endsession

@session('warningMessages')
    @foreach($value as $warningMsg)
        <div class="alert alert-warning" role="alert">
            {!! $warningMsg !!}
        </div>
    @endforeach
@endsession

@session('successMessages')
    @foreach($value as $successMsg)
        <div class="alert alert-success" role="alert">
            {!! $successMsg !!}
        </div>
    @endforeach
@endsession

@session('success')
    <div class="alert alert-success" role="alert">
        {{ $value }}
    </div>
@endsession

@session('warning')
    <div class="alert alert-warning" role="alert">
        {{ $value }}
    </div>
@endsession


@session('error')
    <div class="alert alert-danger" role="alert">
        {{ $value }}
    </div>
@endsession

@if (count($errors) > 0) 
    @foreach($errors->all() as $error)
        <div class="alert alert-danger">
            {{$error}}
        </div>
    @endforeach
@endif