<!DOCTYPE html>
<html>
  <head>
    <title>{{$title}}</title>
    <meta http-equiv="content-type" content="text/html;charset=utf-8" />
    <link href="{{asset('css/style.css')}}" type="text/css" rel="stylesheet" />
  </head>
  <body>
    @auth
    <div>
        Logged in as {{Auth::user()->name}}
        <form method='POST' action='/logout'>
            @csrf
            <button type='submit'>Logout</button>
        </form>
    </div>
@endauth
    <nav>
      <ul>
        <li><a href="/bosses">Home</a></li>
        @can('edit')
        <li><a href="/bosses/create">Add new boss</a></li>
        @endcan
        <li><a href="/about">About</a></li>
        @guest
        <li><a href="/login">Sign In</a></li>
        @endguest
      </ul>
    </nav>
    {{$slot}}
  </body>
</html>