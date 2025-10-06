index.blade.php file content

{{-- display a list of comments in laravel blade view --}}

<ul>
    @foreach ($comments as $comment)
    <li>{{$comment->content}} <form action="{{route('delete')}}" method="PUT">@method(DELETE)<input type="submit"> Delete</input></form></li>
    @endforeach
</ul>
<a href="{{route('create')}}">Create New Comment</a>

{{-- create a link back to create form --}}