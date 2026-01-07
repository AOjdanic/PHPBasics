<?php
if ($_SERVER['REQUEST_METHOD'] == "POST") {
    $title = $_POST['title'];
    $description = $_POST['description'];

    $todo->createTodo($title, $description, $_SESSION['user_id']);
}
?>
  
<div>
  <a href="/todos">
<button>List</button>
  </a>
</div>
<form method="post" action="/create">
  <input type="text" name="title" />
  <textarea name="description"></textarea>

  <button>submit</button>
</form>
