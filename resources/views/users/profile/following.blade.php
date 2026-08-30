@extends('layouts.app')

@section('title', 'Following')


@section('content')
    @include('users.profile.header')

    <div style="margin-top: 100px;">
        @if ($user->following->isNotEmpty())
            <div class="row justify-content-center">
                <div class="col-4">
                    <h3 class="text-muted text-center">Following</h3>

                    @foreach ($user->following as $following)
                        <div class="row align-items-center mt-3">
                            <div class="col-auto">
                                <a href="{{ route('profile.show', $following->following->id) }}">
                                    @if ($following->following->avatar)
                                        <img src="{{ $following->following->avatar }}"
                                            alt="{{ $following->following->name }}">
                                    @else
                                        <i class="fa-solid fa-circle-user text-secondary icon-sm"></i>
                                    @endif
                                </a>
                            </div>
                            <div class="col ps-0 text-truncate">
                                <a href="" class="text-decoration-none text-dark fw-bold">
                                    {{ $following->following->name }}
                                </a>
                            </div>
                            <div class="col-auto text-end">
                                @if ($following->following->id != Auth::user()->id)
                                    @if ($following->following->isFollowed())
                                    @else
                                    @endif
                                @endif
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        @else
            <h3 class="text-muted text-center">No Following Yet</h3>
        @endif
    </div>


@endsection
