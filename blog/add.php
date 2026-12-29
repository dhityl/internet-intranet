<?php 
$errors = [];
$title = "";
$author = "";
$body = "";
$sent = false;

if ($_SERVER["REQUEST_METHOD"] == "POST") {
  $title = trim($_POST["title"]);
  $author = trim($_POST["author"]);
  $body = trim($_POST["body"]);

  if (empty($title)) {
    $errors[] = "Title is required.";
  }

  if (empty($author)) {
    $errors[] = "Author is required.";
  }

  if (empty($body)) {
    $errors[] = "Body is required.";
  }

  if (count($errors) == 0) {
    $sent = true;
  }
}

require "includes/header.php";
?>

  <section class="posts">
    <h2>Add New Post</h2>

    <?php foreach ($errors as $e) { ?>
      <p class="error"><?php echo $e; ?></p>
    <?php } ?>

    <?php if ($sent) { ?>
      <div class="post success">
        <h3>Post received</h3>
        <p>Title: <?php echo htmlspecialchars($title); ?></p>
        <p>Author: <?php echo htmlspecialchars($author); ?></p>
        <p><?php echo htmlspecialchars($body); ?></p>
        <p>(Not saved because no database is integrated yet.)</p>
      </div>
    <?php } ?>
    <form method="post" action="add.php">
        <fieldset>
          <legend>Post details</legend>

          <label for="title">Title</label>
          <input type="text" id="title" name="title" required>

          <label for="author">Author</label>
          <input type="text" id="author" name="author" required>

          <label for="body">Body</label>
          <textarea id="body" name="body" rows="6" required></textarea>

          <button type="submit">Publish</button>
        </fieldset>
      </form>
  </section>
<?php require "includes/footer.php"; ?>

