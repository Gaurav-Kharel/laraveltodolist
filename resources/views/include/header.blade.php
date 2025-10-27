<header>
      <!-- Fixed navbar -->
      <nav class="navbar navbar-expand-md navbar-dark fixed-top bg-dark">
        <a class="navbar-brand" href="#">ToDoAPP</a>
        <button class="navbar-toggler" type="button" data-toggle="collapse" data-target="#navbarCollapse" aria-controls="navbarCollapse" aria-expanded="false" aria-label="Toggle navigation">
          <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="navbarCollapse">
          <ul class="navbar-nav ml-auto">
            <li class="nav-item active">
              <a class="nav-link" href="{{route('welcome')}}">Home</a>
            </li>
          </ul>
          <ul class="d-flex navbar-nav mr-auto">
          <a class="btn btn-outline-success my-2 my-sm-0" href="{{route('task.add')}}" style="margin-right:10px;margin-left:1100px">Add Task</a>
          <a class="btn btn-outline-danger my-2 my-sm-0" href="{{route('logout')}}">LogOut</a>
          </ul>
        </div>
      </nav>
</header>