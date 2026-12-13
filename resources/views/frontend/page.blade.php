{{--
    This view ALWAYS extends the host application's master layout.
    The package never creates or replaces layouts.master.
--}}
@extends($layout)

@push('styles')
    <link rel="stylesheet" href="{{ route('pagebuilder.asset', ['type' => 'css', 'file' => 'frontend.css']) }}">
@endpush

@section($section)
    {!! $content !!}
@endsection
