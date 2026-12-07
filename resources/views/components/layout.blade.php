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
        <span class="login-status">Logged in as {{Auth::user()->name}}</span>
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
        @guest
        <li><a href="/login">Sign In</a></li>
        @endguest
      </ul>
    </nav>
    {{$slot}}
    <footer>
    <p>DS3 Bosses</p>
</footer>
  </body>
</html>