@extends('layouts.master')

@section('content')
    <div class="right_col" role="main">
        <div>
            @if (Session::has('message'))
                <div class="alert alert-info">{{ Session::get('message') }}</div>
            @endif
            @if (Session::has('errormessage'))
                <div class="alert alert-danger" role="alert">
                    <a href="#" class="close" data-dismiss="alert" aria-label="close">&times;</a>
                    {{ Session::get('errormessage') }}
                </div>
            @endif
            @if ($errors->count() > 0 )
                <div class="alert alert-danger">
                    <a href="#" class="close" data-dismiss="alert" aria-label="close">&times;</a>
                    <h6>The following errors have occurred:</h6>
                    <ul>
                        @foreach( $errors->all() as $message )
                            <li>{{ $message }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif
        </div>
        @if (Auth::check() && Auth::user()->user_type == 'administrator')
            <p>Administrator comming soon..........</p>
        @elseif(Auth::check() && Auth::user()->user_type == 'divisional-administrator')
            <p>Divisional administrator comming soon..........</p>
        @else
            <p>District administrator comming soon..........</p>
        @endif
    </div>
@endsection