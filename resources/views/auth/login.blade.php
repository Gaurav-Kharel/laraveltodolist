@extends("layouts.default")
@section("title","Login")
@section("content")
@if(session()->has("success"))
    <div class="alert alert-success">{{session()->get("success")}}</div>
@endif
@if(session()->has("failed"))
    <div class="alert alert-danger">{{session()->get("failed")}}</div>
@endif
<div>
<h3>Login</h3>
    <form method="POST" action="{{route('login.post')}}">
        @csrf
        <div class="form-group">
            <label for="exampleInputEmail1">Email address</label>
            <input type="email" style="width:300px;" class="form-control" id="exampleInputEmail1" aria-describedby="emailHelp" name="email" placeholder="Enter email" required autofocus>
             @if($errors->has('email'))
                <span class="text-danger">
                    {{$errors->first('email')}}</span>
            @endif
            <small id="emailHelp" class="form-text text-muted">We'll never share your email with anyone else.</small>
        </div>
        <div class="form-group">
            <label for="exampleInputPassword1">Password</label>
            <input type="password" style="width:300px;" class="form-control" id="exampleInputPassword1" name="password" placeholder="Password">
            @if($errors->has('password'))
                <span class="text-danger">
                    {{$errors->first('password')}}</span>
            @endif
        </div>
        <button type="submit" style="margin-left:80px; width:100px; margin-top:15px; margin-bottom:15px" class="btn btn-primary">Login</button>
    </form>
    <a href="{{route('register')}}">Create new acoount</a>
</div>
@endsection