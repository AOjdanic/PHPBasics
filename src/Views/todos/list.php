
<div>

  <div>
    <a href="/create">
      <button>Create</button>
    </a>
  </div>


  <div>
    <?php foreach ($todos as ["title" => $title, "description" => $description]): ?>
    <p><?= $title?></p>
    <p><?= $description?></p>
    <?php endforeach; ?>
  </div>
</div>
