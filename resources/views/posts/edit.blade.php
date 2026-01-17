<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.6/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-4Q6Gf2aSP4eDXB8Miphtr37CMZZQ5oXLH2yaXMJ2w8e2ZtHTl7GptT4jmndRuHDT" crossorigin="anonymous">

</head>

<body>
    <div class="container m-auto">
        <div class="form-box">
            <form action="{{ route('post.update',$post->id) }}" method="post">
                @csrf
                <div class="row">
                    <div class="col-12 ">
                        <div class="title-box">
                            <label for="title">Title:</label>
                            <input type="text" name="title" id="" value="{{ $post->title }}">
                            @error('title')
                            <p class="text-danger">{{ $message }} </p>
                            @enderror
                        </div>
                    </div>
                    <div class="col-12">
                        <div class="body-box">
                            <label for="body">Body:</label>
                            <input type="text" name="body" value="{{ $post->body }}">
                            @error('body')
                            <p class="text-danger">{{ $message }} </p>
                            @enderror
                        </div>
                    </div>
                    <div class="col-12">
                        <label for="user_id">User</label>
                        <select name="user_id" id="">
                            <option value="{{ $post->user->id }}">{{ $post->user->name}}</option>
                            @foreach ($users as $user)
                            <option value="{{ $user->id }}">{{ $user->name }}</option>
                            @endforeach
                        </select>
                        @error('user_id')
                            <p class="text-danger">{{ $message }} </p>
                            @enderror
                    </div>
                    <div class="col-12">
                        <button type="submit" class="btn btn-primary">update</button>
                    </div>
                </div>
            </form>
        </div>
    </div>
    <a href="{{ route('post.index',$post->id) }}">GO TO INDEX PAGE</a>
</body>

</html>