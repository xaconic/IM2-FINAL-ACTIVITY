<?php include 'views/header.php'; ?>
<div class ="container">
    
    <!-- Banner -->
    <div class="banner">
        <div class="pro-pic">
            
            
        </div>
        <div class="banner-name">
            <?= $_SESSION['firstname']." ".$_SESSION['lastname']; ?>   
        </div>
        </div>
    
    
<!-- POST -->
<div class="post-container">
      <form id=""post-form" action="models/add_post.php" method="POST">
          <textarea id="post-text" name="post-text" placeholder="What's on your mind?"></textarea>
            
          <input type="submit" id="post-btn" value="post">
      </form>
    
    <div class="account-posts">
        <?php include 'models/load_account_posts.php'; ?>
    </div>
   
       
</div>


<?php include 'views/footer.php'; ?>
