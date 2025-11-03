<?php
class Node {
    public $data;
    public $left;
    public $right;

    public function __construct($data) {
        $this->data = $data;
        $this->left = null;
        $this->right = null;
    }
}

$jsonPath = __DIR__ . "/books.json";
if (!file_exists($jsonPath)) die("Error: books.json file not found at $jsonPath");

$books = json_decode(file_get_contents($jsonPath), true);
if (json_last_error() !== JSON_ERROR_NONE) die("Error decoding JSON: " . json_last_error_msg());

$hashTable = [];
foreach ($books as $book) {
    $key = md5(strtolower($book['title'] . ' ' . $book['author']));
    $hashTable[$key] = new Node($book);
}

function searchBook($query, $hashTable) {
    $query = strtolower($query);
    $results = [];
    foreach ($hashTable as $node) {
        $book = $node->data;
        if (strpos(strtolower($book['title']), $query) !== false || strpos(strtolower($book['author']), $query) !== false) {
            $results[] = $book;
        }
    }
    return $results;
}

$search = isset($_GET['search']) ? trim($_GET['search']) : '';
$results = !empty($search) ? searchBook($search, $hashTable) : [];
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>📚Library Search</title>
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
<style>
@import url('https://fonts.googleapis.com/css2?family=Orbitron:wght@400;700&display=swap');
:root {
    --bg:#0D0D0D;
    --card-bg:rgba(255,255,255,0.05);
    --accent1:#00f0ff;
    --accent2:#ff00ff;
    --shadow:rgba(0,255,255,0.2);
    --hover-shadow:rgba(255,0,255,0.4);
}
* {box-sizing:border-box;margin:0;padding:0;font-family:'Orbitron',sans-serif;}
body {
    background: radial-gradient(circle at top left,#0D0D0D,#1A1A1A);
    min-height:100vh;
    color:#fff;
    display:flex;
    flex-direction:column;
    align-items:center;
    padding:30px;
}
h1 {
    font-size:3rem;
    background: linear-gradient(90deg,var(--accent1),var(--accent2));
    -webkit-background-clip:text;
    -webkit-text-fill-color:transparent;
    margin-bottom:30px;
    text-shadow:0 0 20px rgba(0,255,255,0.3);
}
form {
    display:flex;
    gap:12px;
    max-width:600px;
    width:100%;
    margin-bottom:40px;
    background: rgba(255,255,255,0.05);
    padding:20px;
    border-radius:15px;
    backdrop-filter: blur(12px);
    box-shadow:0 8px 20px rgba(0,0,0,0.5);
}
input[type="text"] {
    flex:1;
    padding:12px 15px;
    border:none;
    border-radius:8px;
    background:rgba(255,255,255,0.08);
    color:#fff;
    font-size:16px;
    outline:none;
    transition:0.3s;
}
input[type="text"]:focus {
    box-shadow:0 0 12px var(--accent1);
    background:rgba(255,255,255,0.12);
}
button {
    background: linear-gradient(135deg,var(--accent2),var(--accent1));
    border:none;
    padding:12px 20px;
    font-weight:700;
    cursor:pointer;
    border-radius:8px;
    display:flex;
    align-items:center;
    gap:8px;
    transition:all 0.3s ease;
}
button:hover {
    transform:translateY(-2px) scale(1.05);
    box-shadow:0 0 15px var(--accent2);
}
.results {
    display:grid;
    grid-template-columns:repeat(auto-fill,minmax(280px,1fr));
    gap:25px;
    width:100%;
    max-width:1000px;
}
.book {
    background: var(--card-bg);
    padding:18px;
    border-radius:15px;
    display:flex;
    flex-direction:column;
    gap:12px;
    box-shadow:0 4px 15px var(--shadow);
    transition:0.3s;
    position:relative;
    overflow:hidden;
}
.book::before {
    content:'';
    position:absolute;
    top:0; left:0;
    width:100%; height:100%;
    background: linear-gradient(45deg,var(--accent1),var(--accent2));
    opacity:0;
    transition:0.4s;
}
.book:hover {
    transform:translateY(-5px);
    box-shadow:0 8px 25px var(--hover-shadow);
}
.book:hover::before {opacity:0.1;}
.book img {
    width:100%;
    height:220px;
    object-fit:cover;
    border-radius:10px;
    box-shadow:0 0 12px rgba(0,255,255,0.2);
}
.book strong {color:var(--accent1);}
.book a {
    color: var(--accent2);
    text-decoration:none;
    font-weight:700;
    transition:0.2s;
}
.book a:hover {text-decoration:underline; color:var(--accent1);}
.no-result {
    grid-column:1/-1;
    text-align:center;
    padding:20px;
    background: rgba(255,255,255,0.05);
    border-radius:12px;
    font-style:italic;
    box-shadow:0 4px 12px rgba(0,0,0,0.3);
}
footer {
    margin-top:50px;
    text-align:center;
    color:#666;
    font-size:14px;
}
</style>
</head>
<body>

<h1>🔮Library Search</h1>

<form method="get">
    <input type="text" name="search" placeholder="Search by title or author..." value="<?= htmlspecialchars($search) ?>">
    <button type="submit"><i class="fa fa-search"></i> Search</button>
</form>

<div class="results">
<?php if (!empty($search)): ?>
    <?php if (empty($results)): ?>
        <p class="no-result">No matching books found.</p>
    <?php else: ?>
        <?php foreach ($results as $book): ?>
            <div class="book">
                <?php if (!empty($book['imageLink'])): ?>
                    <img src="<?= htmlspecialchars($book['imageLink']) ?>" alt="Book cover">
                <?php endif; ?>
                <div><strong>Title:</strong> <?= htmlspecialchars($book['title']) ?></div>
                <div><strong>Author:</strong> <?= htmlspecialchars($book['author']) ?></div>
                <?php if (!empty($book['category'])): ?>
                    <div><strong>Category:</strong> <?= htmlspecialchars($book['category']) ?></div>
                <?php endif; ?>
                <div><strong>Language:</strong> <?= htmlspecialchars($book['language']) ?></div>
                <div><strong>Year:</strong> <?= htmlspecialchars($book['year']) ?></div>
                <?php if (!empty($book['link'])): ?>
                    <a href="<?= htmlspecialchars($book['link']) ?>" target="_blank">More info →</a>
                <?php endif; ?>
            </div>
        <?php endforeach; ?>
    <?php endif; ?>
<?php endif; ?>
</div>

<footer>© <?= date('Y') ?>Library</footer>

</body>
</html>
