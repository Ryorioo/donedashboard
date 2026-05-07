<?php 
  require_once 'header.php';
?>

<div class="container">
  <div class="welcome-bar">
    <div>
      <h2>Good day, <?=htmlspecialchars($_SESSION['full_name'])?>! 👋</h2>
      <p>Logged in as <strong>@<?=htmlspecialchars($_SESSION['username'])?></strong> · What would you like to explore?</p>
    </div>
    <div class="welcome-time" id="wTime"></div>
  </div>
  
  <div class="nav-cards">
    <a href="/dummyjson_app/products.php" class="nav-card">
      <div class="nc-icon purple">🛍️</div>
      <div><div class="nc-label">Products</div><div class="nc-desc">Browse the catalog</div></div>
      <span class="nav-card-arrow">›</span>
    </a>
    <a href="/dummyjson_app/users.php" class="nav-card">
      <div class="nc-icon pink">👥</div>
      <div><div class="nc-label">Users</div><div class="nc-desc">Profiles & carts</div></div>
      <span class="nav-card-arrow">›</span>
    </a>
    <a href="/dummyjson_app/users.php" class="nav-card">
      <div class="nc-icon teal">🛒</div>
      <div><div class="nc-label">Carts</div><div class="nc-desc">Via the Users page</div></div>
      <span class="nav-card-arrow">›</span>
    </a>
    <a href="/dummyjson_app/posts.php" class="nav-card">
      <div class="nc-icon amber">📝</div>
      <div><div class="nc-label">Posts</div><div class="nc-desc">Read the feed</div></div>
      <span class="nav-card-arrow">›</span>
    </a>
  </div>
</div>
<script>
const t=document.getElementById('wTime');
function tick(){const n=new Date();t.textContent=n.toLocaleTimeString('en-US',{hour:'2-digit',minute:'2-digit',second:'2-digit'});}
tick();setInterval(tick,1000);
</script>
</body></html>