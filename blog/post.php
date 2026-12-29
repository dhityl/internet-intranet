<?php require "includes/data.php";

$id = (int) ($_GET["id"] ?? 0);

$found = null;
foreach ($posts as $p) {
  if ($p["id"] == $id) {
    $found = $p;
  }
}

require "includes/header.php";
?>

    <section class="posts">
      <?php if ($found == null) { ?>
        <p class="error">Post not found.</p>
      <?php } else { ?>
      <article class="post">
        <h2><?php echo $found["title"]; ?></h2>
        <p class="meta">
          By <?php echo $found["author"]; ?> on
          <time datetime="<?php echo $found["date"]; ?>">
            <?php echo $found["date"]; ?>
          </time>
        </p>
        <p><?php echo $found["body"]; ?></p>
        <p><a href="index.php">&larr; Back to all posts</a></p>
      </article>
      <?php } ?>
    </section>

<?php require "includes/footer.php"; ?>

