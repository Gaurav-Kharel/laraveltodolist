@extends("layouts.default")
@section("title","Register")
@section("content")
@if(session()->has("success"))
    <div class="alert alert-success">{{session()->get("success")}}</div>
@endif
@if(session()->has("failed"))
    <div class="alert alert-danger">{{session()->get("failed")}}</div>
@endif
<div>
<h3>Register</h3>
    <form method="POST" action="{{ route('register.post') }}">
        @csrf
        <div class="form-group">
            <label for="exampleInputEmail1">Full name</label>
            <input type="text" style="width:300px;" class="form-control" id="name" name="name" placeholder="Enter full name" required autofocus>
             @if($errors->has('fullname'))
                <span class="text-danger">
                    {{$errors->first('fullname')}}</span>
            @endif
        </div>
        <div class="form-group">
            <label for="exampleInputEmail1">Email address</label>
            <input type="email" style="width:300px;" class="form-control" id="exampleInputEmail1" name="email" aria-describedby="emailHelp" placeholder="Enter email" required autofocus>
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
        <!-- <div class="form-group">
            <label for="exampleInputPassword1">Confirm Password</label>
            <input type="password" style="width:300px;" class="form-control" id="exampleInputPassword1" name="confirmpassword" placeholder="Confirm Password">
            @if($errors->has('confirmpassword'))
                <span class="text-danger">
                    {{$errors->first('confirmpassword')}}</span>
            @endif
        </div> -->
        <button type="submit" style="margin-left:80px; width:100px;" class="btn btn-primary">Register</button>
    </form>
</div> 
@endsection