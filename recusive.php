<?php
class Node {
    public $data;
    public $left;
    public $right;
    public function __construct($data){$this->data=$data;$this->left=$this->right=null;}
}

$books=json_decode(file_get_contents("books.json"),true) ?: die("❌ Error: Unable to load books.json");
$fiction=$nonFiction=[];

foreach($books as $book){
    $title=strtolower($book['title']);
    $book['type']=preg_match('/history|science|diary|biography|philosophy/',$title)?'Non-Fiction':'Fiction';
    ${$book['type']==='Fiction'?'fiction':'nonFiction'}[]=new Node($book);
}

shuffle($fiction);
shuffle($nonFiction);
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>📘 Neon Library</title>
<link href="https://fonts.googleapis.com/css2?family=Orbitron:wght@400;700&family=Poppins:wght@400;500&display=swap" rel="stylesheet">
<style>

*{margin:0;padding:0;box-sizing:border-box;}
body{font-family:'Poppins',sans-serif;background:#0f0c29; background: linear-gradient(135deg,#0f0c29,#302b63,#24243e); color:#fff; min-height:100vh;}

header{text-align:center;padding:50px 20px;}
header h1{font-family:'Orbitron',sans-serif;font-size:3em;color:#00fff7;text-shadow:0 0 8px #00fff7,0 0 20px #0ff; letter-spacing:2px;}

.search-container{text-align:center;margin:20px;}
#searchInput{
  width:60%; max-width:500px; padding:14px 20px; font-size:16px;
  border-radius:50px; border:none; outline:none;
  background:rgba(0,255,255,0.15); color:#fff; backdrop-filter:blur(6px);
  box-shadow:0 0 15px rgba(0,255,255,0.4);
  transition:0.3s;
}
#searchInput::placeholder{color:#a0f0f5;}
#searchInput:focus{transform:scale(1.03); box-shadow:0 0 25px rgba(0,255,255,0.7);}

.book-grid{display:grid;grid-template-columns:repeat(auto-fill,minmax(220px,1fr));gap:25px;padding:20px 50px 60px;}
.card{
  background:rgba(255,255,255,0.05); border-radius:20px;
  backdrop-filter:blur(12px); box-shadow:0 0 15px rgba(0,255,255,0.2);
  overflow:hidden; cursor:pointer; transition:all 0.3s ease;
  border:2px solid rgba(0,255,255,0.2);
}
.card:hover{transform:translateY(-10px) scale(1.02); box-shadow:0 0 25px rgba(0,255,255,0.6);}
.card img{width:100%;height:240px;object-fit:cover;transition:all 0.3s;}
.card img:hover{filter:brightness(1.2);}
.card-content{padding:15px;text-align:center;}
.card-content h3{font-size:1.1em;color:#00fff7;text-shadow:0 0 6px #0ff;}
.card-content p{font-size:0.9em;color:#a0f0f5;margin:4px 0;}
.card-content em{color:#ff77ff; font-style:normal;}

h2{text-align:center;margin:40px 0 20px;font-family:'Orbitron',sans-serif;color:#ff77ff;text-shadow:0 0 6px #ff77ff,0 0 20px #f0f;}

.modal{display:none;position:fixed;top:0;left:0;width:100%;height:100%;background:rgba(0,0,0,0.75);justify-content:center;align-items:center;z-index:999;}
.modal-content{
  background:rgba(0,0,0,0.9); border-radius:20px; padding:30px;
  width:90%; max-width:420px; text-align:center; color:#fff;
  box-shadow:0 0 30px rgba(0,255,255,0.6);
  border:2px solid #00fff7;
  animation:slideIn 0.4s ease;
}
@keyframes slideIn{from{transform:translateY(50px);opacity:0;}to{transform:translateY(0);opacity:1;}}
.modal-content img{width:100%;height:260px;object-fit:cover;border-radius:12px;margin-bottom:15px;}
.close-btn{position:absolute;top:12px;right:15px;background:#ff3c7f;border:none;color:white;font-size:18px;padding:6px 12px;border-radius:50%;cursor:pointer;box-shadow:0 0 15px #ff3c7f;}
.more-info-btn{background:#00fff7;color:#000;padding:12px 22px;border-radius:12px;text-decoration:none;font-weight:600;margin-top:12px;display:inline-block;transition:all 0.25s;}
.more-info-btn:hover{background:#0ff; transform:scale(1.05);}
.no-results{text-align:center;color:#ff3c7f;font-size:1.2em;margin-top:30px;}
</style>
</head>
<body>
<header><h1>📚 Library</h1></header>

<div class="search-container">
<input type="text" id="searchInput" placeholder="🔍 Search by book, author, or type...">
</div>

<?php foreach(['Fiction'=>$fiction,'Non-Fiction'=>$nonFiction] as $label=>$nodes): ?>
<h2><?= $label ?> Books</h2>
<div class="book-grid">
<?php foreach($nodes as $node): $b=$node->data; ?>
<div class="card" data-title="<?= strtolower($b['title'].' '.$b['type'].' '.$b['author']) ?>" onclick='showBook(<?= json_encode($b) ?>)'>
<img src="<?= htmlspecialchars($b['imageLink'] ?: 'https://via.placeholder.com/150x220?text=No+Image') ?>" alt="<?= htmlspecialchars($b['title']) ?>">
<div class="card-content">
<h3><?= htmlspecialchars($b['title']) ?></h3>
<p><?= htmlspecialchars($b['author']) ?></p>
<p><em><?= htmlspecialchars($b['type']) ?></em></p>
</div>
</div>
<?php endforeach; ?>
</div>
<?php endforeach; ?>

<p id="noResults" class="no-results" style="display:none;">❌ No books found.</p>

<div class="modal" id="bookModal">
  <div class="modal-content">
    <button class="close-btn" onclick="closeModal()">✖</button>
    <img id="modalImage" src="" alt="Book Image">
    <h2 id="modalTitle"></h2>
    <p><strong>👤 Author:</strong> <span id="modalAuthor"></span></p>
    <p><strong>🌍 Country:</strong> <span id="modalCountry"></span></p>
    <p><strong>🗣️ Language:</strong> <span id="modalLanguage"></span></p>
    <p><strong>📖 Pages:</strong> <span id="modalPages"></span></p>
    <p><strong>📅 Year:</strong> <span id="modalYear"></span></p>
    <p><strong>📂 Type:</strong> <span id="modalType"></span></p>
    <a id="modalLink" href="#" target="_blank" class="more-info-btn" style="display:none;">More Info ↗</a>
  </div>
</div>

<script>
const modal=document.getElementById('bookModal'),mImage=document.getElementById('modalImage'),
mTitle=document.getElementById('modalTitle'),mAuthor=document.getElementById('modalAuthor'),
mCountry=document.getElementById('modalCountry'),mLanguage=document.getElementById('modalLanguage'),
mPages=document.getElementById('modalPages'),mYear=document.getElementById('modalYear'),
mType=document.getElementById('modalType'),mLink=document.getElementById('modalLink'),
noRes=document.getElementById('noResults');

function showBook(b){
  modal.style.display='flex';
  mTitle.textContent=b.title; mAuthor.textContent=b.author; mCountry.textContent=b.country||'—';
  mLanguage.textContent=b.language||'—'; mPages.textContent=b.pages||'—'; mYear.textContent=b.year||'—';
  mType.textContent=b.type; mImage.src=b.imageLink||'https://via.placeholder.com/150x220?text=No+Image';
  if(b.link){ mLink.href=b.link; mLink.style.display='inline-block'; }else mLink.style.display='none';
}
function closeModal(){ modal.style.display='none'; }
window.onclick=e=>{ if(e.target==modal) closeModal(); }

document.getElementById('searchInput').addEventListener('input', function() {
    const query = this.value.toLowerCase();
    let visibleCount = 0;
    document.querySelectorAll('.card').forEach(card => {
        if(card.dataset.title.includes(query)){
            card.style.display='block'; visibleCount++;
        } else {
            card.style.display='none';
        }
    });
    noRes.style.display = visibleCount ? 'none' : 'block';
});
</script>
</body>
</html>
