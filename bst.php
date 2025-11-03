<?php
class Node {
    public $data;
    public $left;
    public $right;
    public function __construct($data) { $this->data = $data; $this->left = null; $this->right = null; }
}

$booksFile = __DIR__ . '/books.json';
if (!file_exists($booksFile)) die("❌ Error: books.json not found.");
$booksData = json_decode(file_get_contents($booksFile), true);
if (!is_array($booksData)) die("❌ Error: Invalid books.json format.");
shuffle($booksData);
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>📚 Book Explorer</title>
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<style>
@import url('https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600&display=swap');
:root {
    --bg:#0a0a0f;
    --primary:#0ff;
    --secondary:#ff00ff;
    --card-bg:#111;
    --shadow:rgba(0,255,255,0.2);
}
body {
    font-family:'Poppins',sans-serif;
    margin:0; padding:0;
    background:var(--bg);
    color:#e0e0e0;
}
h1 {
    text-align:center;
    font-size:2.5em;
    margin:40px 0 20px;
    color:var(--primary);
    text-shadow: 0 0 8px var(--primary),0 0 12px var(--secondary);
}
.search-container {
    text-align:center;
    margin-bottom:30px;
}
#searchInput {
    width:60%;
    max-width:400px;
    padding:12px 20px;
    font-size:16px;
    border-radius:50px;
    border:none;
    outline:none;
    background:#111;
    color:#fff;
    box-shadow:0 0 8px var(--primary) inset,0 0 12px var(--secondary) inset;
    transition:all 0.3s ease;
}
#searchInput::placeholder { color:#aaa; }
#searchInput:focus { transform:scale(1.03); box-shadow:0 0 12px var(--primary),0 0 18px var(--secondary); }

.book-grid {
    display:grid;
    grid-template-columns:repeat(auto-fill,minmax(220px,1fr));
    gap:25px;
    padding:20px 40px 60px;
}
.card {
    background:var(--card-bg);
    border-radius:16px;
    text-align:center;
    padding:15px;
    cursor:pointer;
    transition:all 0.3s ease;
    border:2px solid transparent;
    box-shadow:0 0 10px var(--primary),0 0 15px var(--secondary) inset;
}
.card:hover {
    transform:translateY(-10px);
    border-color:var(--secondary);
    box-shadow:0 0 20px var(--primary),0 0 25px var(--secondary) inset;
}
.card img {
    width:100%;
    height:240px;
    object-fit:cover;
    border-radius:12px;
    margin-bottom:10px;
}
.card strong {
    display:block;
    font-size:1.1em;
    margin-top:8px;
    color:var(--primary);
    text-shadow:0 0 6px var(--primary);
}
.small {
    color:#ccc;
    opacity:0.8;
    font-size:0.9em;
    margin-top:4px;
}

/* Modal */
.modal {
    display:none;
    position:fixed;
    z-index:999;
    inset:0;
    background:rgba(0,0,0,0.85);
    justify-content:center;
    align-items:center;
}
.modal-content {
    background:var(--card-bg);
    border-radius:18px;
    padding:25px;
    width:90%;
    max-width:500px;
    text-align:center;
    position:relative;
    box-shadow:0 0 20px var(--primary),0 0 25px var(--secondary);
    border-top:6px solid var(--secondary);
}
.modal-content img {
    width:100%;
    height:260px;
    object-fit:cover;
    border-radius:12px;
    margin-bottom:15px;
}
.close-btn {
    position:absolute;
    top:12px; right:15px;
    background:var(--secondary);
    border:none;
    color:#fff;
    font-size:18px;
    padding:6px 12px;
    border-radius:50%;
    cursor:pointer;
    transition:background 0.2s;
}
.close-btn:hover { background:var(--primary); }
.more-info-btn {
    background:var(--secondary);
    color:#000;
    padding:12px 22px;
    border-radius:8px;
    font-weight:bold;
    margin-top:12px;
    display:inline-block;
    text-decoration:none;
    transition:all 0.25s ease;
}
.more-info-btn:hover {
    background:var(--primary);
    color:#fff;
    transform:translateY(-2px);
}

.no-results {
    text-align:center;
    color:var(--primary);
    font-size:1.1em;
    margin-top:30px;
}
</style>
</head>
<body>
<h1>📘 Book Explorer</h1>
<div class="search-container">
    <input type="text" id="searchInput" placeholder="🔍 Search for a book...">
</div>
<div class="book-grid" id="bookGrid">
<?php foreach ($booksData as $b): ?>
<?php $imageLink = (!empty($b['imageLink']) && preg_match('/^https?:\/\//',$b['imageLink'])) ? $b['imageLink'] : 'https://via.placeholder.com/150x220?text=No+Image'; ?>
<div class="card" data-title="<?php echo strtolower(htmlspecialchars($b['title'])); ?>" onclick='showBook(<?php echo htmlspecialchars(json_encode($b)); ?>)'>
    <img src="<?php echo htmlspecialchars($imageLink); ?>" alt="<?php echo htmlspecialchars($b['title']); ?>">
    <strong><?php echo htmlspecialchars($b['title']); ?></strong>
    <div class="small">✍️ <?php echo htmlspecialchars($b['author']); ?></div>
    <div class="small">📅 <?php echo htmlspecialchars($b['year']); ?></div>
</div>
<?php endforeach; ?>
</div>
<p id="noResults" class="no-results" style="display:none;">❌ No matching books found.</p>

<div class="modal" id="bookModal">
<div class="modal-content">
<button class="close-btn" onclick="closeModal()">✖</button>
<img id="modalImage" src="" alt="Book Image">
<h2 id="modalTitle" style="color:var(--primary);"></h2>
<p><strong>✍️ Author:</strong> <span id="modalAuthor"></span></p>
<p><strong>🌍 Country:</strong> <span id="modalCountry"></span></p>
<p><strong>🗣️ Language:</strong> <span id="modalLanguage"></span></p>
<p><strong>📖 Pages:</strong> <span id="modalPages"></span></p>
<p><strong>📅 Year:</strong> <span id="modalYear"></span></p>
<a id="modalLink" href="#" target="_blank" class="more-info-btn" style="display:none;">More Info.</a>
</div>
</div>

<script>
function showBook(book){
    document.getElementById('bookModal').style.display='flex';
    document.getElementById('modalTitle').textContent=book.title||'Unknown';
    document.getElementById('modalAuthor').textContent=book.author||'Unknown';
    document.getElementById('modalCountry').textContent=book.country||'Unknown';
    document.getElementById('modalLanguage').textContent=book.language||'Unknown';
    document.getElementById('modalPages').textContent=book.pages||'—';
    document.getElementById('modalYear').textContent=book.year||'—';
    document.getElementById('modalImage').src=(book.imageLink&&book.imageLink.startsWith('http'))?book.imageLink:'https://via.placeholder.com/150x220?text=No+Image';
    if(book.link){const l=document.getElementById('modalLink');l.style.display='inline-block';l.href=book.link;}else document.getElementById('modalLink').style.display='none';
}
function closeModal(){document.getElementById('bookModal').style.display='none';}
window.onclick=e=>{if(e.target==document.getElementById('bookModal'))closeModal();}
document.getElementById('searchInput').addEventListener('input',function(){
    const f=this.value.toLowerCase();
    let v=0;
    document.querySelectorAll('.card').forEach(c=>{c.style.display=c.dataset.title.includes(f)?(v++, 'block'):'none';});
    document.getElementById('noResults').style.display=v?'none':'block';
});
</script>
</body>
</html>
