<!doctype html>
<html lang="en">
  <head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Bootstrap demo</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
  </head>
  <body>



    <div class="card" style="width: 18rem;">
  <img src="{{asset('storage/'. $post->image)}}" class="card-img-top" alt="...">
  <div class="card-body">
    <h5 class="card-title">{{$post->title}}</h5>
    <p class="card-text">{{$post->content}}</p>
    <a href="#" class="btn btn-primary">Go somewhere</a>
  </div>
</div>
@foreach ($comments as  $comment )
    <h4>{{$comment->name}}</h4>
    <p>{{$comment->comment}}</p>
    <hr>

@endforeach
<form action="{{route('comment.store')}}" method="POST">
    <h4>Add Your Comments</h4>
    @csrf
    <input type="hidden" name="post_id" value="{{$post->id}}">
<div>
    <label for="">Name</label>
    <input type="text" name="name" id="">
</div>
<div>
    <label for="">Comments</label>
    <textarea name="comment" id="" cols="30" rows="10"></textarea>
</div>
<input type="submit" value="Add Comment" class="btn btn-primary">
</form>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js" integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI" crossorigin="anonymous"></script>
  </body>
</html>
