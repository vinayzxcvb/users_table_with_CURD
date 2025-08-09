<!DOCTYPE html>
<html>
<body>
    <a href="{{ route('users.index') }}">Back to Users List</a>
    <p>@if (session('errors'))</p>
      @if (session('errors')->any())
        <p style="color: blue;">Please correct the errors below:</p>
        <ul style="color: red;">
            @foreach (session('errors')->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
 
    @endif
    @endif
<form action="{{ route('users.store') }}" method="post">
    @csrf
  <label for="name">name:</label><br>
  <input type="text" id="name" name="name" value="John"><br>
    <label for="email">Email:</label><br>
    <input type="email" id="email" name="email" value="john@example.com"><br><br>
    <label for="password">Password:</label><br>
    <input type="password" id="password" name="password"><br><br>
  <input type="submit" value="Submit">
</form> 

<!-- <p>If you click the "Submit" button, the form-data will be sent to a page called "/action_page.php".</p> -->

</body>
</html>