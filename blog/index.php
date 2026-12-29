<?php
require "includes/data.php";
require "includes/header.php";
?>

    <section class="posts">
      <h2>Latest Posts</h2>
      
      <?php foreach ($posts as $post) { ?>
      <article class="post">
        <h3>
          <a href="post.php?id=<?php echo $post["id"]; ?>">
            <?php echo $post["title"]; ?>
          </a>
        </h3>
        <p class="meta">
          By <?php echo $post["author"]; ?> on
          <time datetime="<?php echo $post["date"]; ?>">
            <?php echo $post["date"]; ?>
          </time>
        </p>
        <p><?php echo $post["body"]; ?></p>
        <a class="more"
          href="post.php?id=<?php echo $post["id"]; ?>">
          Read more
        </a>
      </article>
      <?php } ?>
    </section>

    <aside>
      <h2>About</h2>
      <p>A practice blog for the Internet and Intranet labs.</p>
      <h3>Categories</h3>
      <ul>
        <li><a href="#">Web</a></li>
        <li><a href="#">Networking</a></li>
        <li><a href="#">Databases</a></li>
      </ul>
    </aside>

<?php require "includes/footer.php"; ?>
