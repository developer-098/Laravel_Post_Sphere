<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>index page</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.6/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-4Q6Gf2aSP4eDXB8Miphtr37CMZZQ5oXLH2yaXMJ2w8e2ZtHTl7GptT4jmndRuHDT" crossorigin="anonymous">

</head>

<body>
    <div class="container">
        <div class="container">
            @if (session('success'))
            <div class="alert alert-success">{{ session('success') }}</div>
            @endif
        </div>
    </div>
    <div class="container">
    <h2 class="text-center">USERS DETAILS</h2>
    </div>
    <div class="container">
        <table class="table table-striped table-bordered table-hover">
            <thead class="table-dark">
                <tr>
                    <th> user_id</th>
                    <th> user_name</th>
                    <th> user_email</th>
                </tr>
            </thead>
            
            <tr>
                <td>{{ $user->id }}</td>
                <td>{{ $user->name }}</td>
                <td>{{ $user->email }}</td>
                
            </tr>
           
        </table>
    </div>
    <div class="container">
    <h2 class="text-center">USER POST DETAILS</h2>
    </div>
    <div class="container">
        <table class="table table-bordered table-striped">
            <tr class="table-dark">
                <th>POST_ID</th>
                <th>POST_TITLE</th>
                <th>POST_BODY</th>
            </tr>
            @foreach ($posts as $post )
            <tr>
                <td>{{ $post->id }}</td>
                <td>{{ $post->title }}</td>
                <td>{{ $post->body }}</td>
            </tr>
            
            @endforeach
        </table>
    </div>

    <div class="container mx-auto my-5">
        <h2 class="text-center bg-dark text-light p-4">YOU CAN ADD POOSTS FROM HERE</h2>

        <a href="{{ route('post.create',$user->id) }}">CREATE YOUR POST</a>
    </div>

</body>

</html>