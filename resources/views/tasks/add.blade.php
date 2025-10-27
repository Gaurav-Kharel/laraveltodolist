@extends("layouts.default1")

@section("content")
<div class="d-flex align-items-center">
<div class='container card shadow-sm' style='max-width:500px; margin-top:100px'>
<form class="p-3" method='POST' action="{{route('task.add.post')}}">
@csrf
    <div class="fs-3 fw-bold text-center mb-3">Add new task</div>
  <div class="mb-3">
    <input type="text" name='title' class="form-control">
  </div>
  <div class='mb-3'>
    <input type='datetime-local' class='form-control' name='deadline'>
  </div>
  <div class="mb-3">
    <textarea name='description' class="form-control" rows="3"></textarea>
  </div>
  @if(session()->has("success"))
    <div class="alert alert-success">{{session()->get("success")}}</div>
  @endif
  @if(session()->has("failed"))
    <div class="alert alert-danger">{{session()->get("failed")}}</div>
  @endif
  <button class="btn btn-success rounded-pill"type='submit'>Submit</button>
</form>
</div>
</div>
@endsection