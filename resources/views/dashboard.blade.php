<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-content-between">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                {{ __('Dashboard') }}
            </h2>
            <div class="direct-btn">
                <a href="{{ route('post.index', ['id' => Auth::id()]) }}" class="btn btn-info">INDEX PAGE</a>
            <a href="{{ route('post.create', ['id' => Auth::id()]) }}" class="btn btn-primary">Create Post</a>
            </div>
        </div>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="container">
                    <div class="container">
                        @if (session('success'))
                            <div class="alert alert-success">{{ session('success') }}</div>
                        @endif
                    </div>
                </div>
                <div class="container">
                    <table class="table table-striped table-hover table-bordered">
                        <thead class="table-dark">
                            <tr>
                                <TH>sr.no</TH>
                                <th>POST_ID</th>
                                <th>TITLE</th>
                                <th>BODY</th>
                                <th>USER_ID</th>
                                <th colspan="3">ACTION</th>

                            </tr>
                        </thead>
                        @foreach ($posts as $post)
                            <tr>
                                <td>{{ $posts->firstItem() + $loop->index }}</td>
                                <td>{{ $post->id }}</td>
                                <td>{{ $post->title }}</td>
                                <td>{{ $post->body }}</td>
                                <td>{{ $post->user_id }}</td>
                                <!-- <td>
                                    @if (Auth::user()->can('view', $post))
                                        <a href="{{ route('post.index', parameters: $post->user_id) }}"
                                            class="btn btn-info">VIEW</a>
                                    @else
                                        <button class="btn btn-info" disabled>VIEW</button>
                                    @endif
                                </td> -->
                                <td>
                                    @if (Auth::user()->can('edit', $post))
                                        <a href="{{ route('post.edit', $post->id) }}" class="btn btn-warning">EDIT</a>
                                    @else
                                        <button class="btn btn-warning" disabled>EDIT</button>
                                    @endif
                                </td>
                                <td>
                                    @if (Auth::user()->can('delete', $post))
                                        <a href="{{ route('post.delete', $post->id) }}" class="btn btn-danger"
                                            onclick="return confirm('are you sure you want to delete this post?');">DELETE</a>
                                    @else
                                        <button class="btn btn-danger" disabled>DELETE</button>
                                    @endif
                                </td>
                            </tr>
                        @endforeach
                    </table>
                    <div class="mt-3">
                        {{ $posts->links() }}
                    </div>
                </div>
            </div>


        </div>

    </div>

</x-app-layout>