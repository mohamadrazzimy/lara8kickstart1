<!-- todo.blade.php -->
<!doctype html>
<html lang="en">
<head>
    <!-- Required meta tags -->
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.0-beta1/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-giJF6kkoqNQ00vy+HMDP7azOuL0xtbfIcaT9wjKHr8RbDVddVHyTfAAsrekwKmP1" crossorigin="anonymous">
    <style>
        body{
            padding:100px;
        }
    </style>
    <title>Todos</title>
</head>
<body>
    <h1>Todo List</h1>
    <hr>

    <h2>Add task</h2>
    @if ($errors->any())
    <div class="alert alert-danger">
        <ul>
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
    @endif
    <form action="{{ url('/todos') }}" method="POST">
    @csrf
        <input type="text" class="form-control" name="task" placeholder="Add new task">
        <button class="btn btn-primary" type="submit">Store</button>
    </form>
    <hr>

    <h2>Tasks</h2>
    @if (session('status'))
    <div class="alert alert-success">
        {{ session('status') }}
    </div>
    @endif
    <ul class="list-group">
        @foreach($todos as $todo)
            <li class="list-group-item">
                {{ $todo->task }}
                <button class="btn btn-primary" type="button" data-bs-toggle="collapse" data-bs-target="#collapse-{{ $loop->index }}" aria-expanded="false">
                    Edit
                </button>
                <form action="{{ url('todos/'.$todo->id) }}" method="POST" style="display: inline-block;">
                    @csrf
                    @method('DELETE')
                    <button class="btn btn-danger" type="submit">Delete</button>
                </form>     
                <div class="collapse mt-2" id="collapse-{{ $loop->index }}">
                    <div class="card card-body">
                        <form action="{{ url('todos/'.$todo->id) }}" method="POST">
                            @csrf
                            @method('PUT')
                            <input type="text" name="task" value="{{ $todo->task }}">
                            <button class="btn btn-secondary" type="submit">Update</button>
                            <button class="btn btn-secondary" type="button" data-bs-toggle="collapse" data-bs-target="#collapse-{{ $loop->index }}" aria-expanded="false">
                                Cancel
                            </button>
                        </form>
                    </div>
                </div>
            </li>
        @endforeach
    </ul>
    <hr>

    @disk('local')
    <!-- The application is using the local disk... -->
@elsedisk('s3')
    <!-- The application is using the s3 disk... -->
@else
    <!-- The application is using some other disk... -->
@enddisk
 
@unlessdisk('local')
    <!-- The application is not using the local disk... -->
@enddisk


    @php
    $var = now(); // Assigning a value to $var, you can replace `now()` with your desired value or expression
    @endphp
    <p>The formatted date and time is: {{ $var->format('m/d/Y H:i') }}</p>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.0-beta1/dist/js/bootstrap.bundle.min.js" integrity="sha384-ygbV9kiqUc6oa4msXn9868pTtWMgiQaeYH7/t7LECLbyPA2x65Kgf80OJFdroafW" crossorigin="anonymous"></script>
</body>
</html>