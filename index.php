<?php
$name = 'Pzye';

// Shown one after another each time she clicks "No". The list loops forever.
$pleas = [
  "Please? 🥺",
  "Pretty please, $name?",
  "Please, I brought you roses 🌹",
  "Look at these puppy eyes. Please?",
  "Please think about it again 💗",
  "Pleaseee, I'll bring you snacks 🍫",
  "Please? I'll always make time for you.",
  "My tail stopped wagging… please? 💔",
  "Please, just one little yes?",
  "I can do this all day. Please? 🐾",
];

// Saves her "yes" so you can read it later in answers.php
$saved = false;
if ($_SERVER['REQUEST_METHOD'] === 'POST' && ($_POST['answer'] ?? '') === 'yes') {
  $file = __DIR__ . '/answers.php';
  if (!file_exists($file)) file_put_contents($file, "<?php exit; ?>\n");
  $noes = max(0, (int)($_POST['noes'] ?? 0));
  $line = date('Y-m-d H:i') . " | YES after $noes no(s)\n";
  $saved = file_put_contents($file, $line, FILE_APPEND | LOCK_EX) !== false;
  header('Content-Type: application/json');
  echo json_encode(['saved' => $saved]);
  exit;
}
$safe = htmlspecialchars($name, ENT_QUOTES);
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>For <?= $safe ?> 💌</title>
  <link href="https://fonts.googleapis.com/css2?family=Cherry+Bomb+One&family=Quicksand:wght@500;700&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="style.css">
</head>
<body>
  <div id="sky" aria-hidden="true"></div>

  <main>
    <section id="s1" class="scene active">
      <h1>Psst, <?= $safe ?>…</h1>
      <p>A tiny delivery just arrived for you.</p>
      <button id="envelope" aria-label="Open the letter"><span class="seal">💗</span></button>
      <p class="hint">Tap the letter</p>
    </section>

    <section id="s2" class="scene">
      <h1 id="status">Someone's hiding here</h1>
      <p>Press and hold the heart to call them out.</p>
      <button id="heart" aria-label="Press and hold">💗</button>
      <div id="paws" aria-hidden="true"></div>
    </section>

    <section id="s3" class="scene">
      <img src="public/images/puppy.png" alt="A puppy with a red bow holding a bouquet of roses" class="puppy">
      <h1>Can I court you, <?= $safe ?>?</h1>
      <p id="plea" aria-live="polite">I promise to be sweet. 🌹</p>
      <div class="buttons">
        <button id="yes">Yes 💖</button>
        <button id="no">No</button>
      </div>
    </section>

    <section id="s4" class="scene">
      <img src="public/images/puppy.png" alt="The happy puppy with roses" class="puppy happy">
      <h1>Yay! Thank you, <?= $safe ?>!</h1>
      <p>I'll do my best to deserve that yes. 🥰</p>
      <p id="sent" class="hint" aria-live="polite"></p>
    </section>
  </main>

  <script>const PLEAS = <?= json_encode($pleas, JSON_HEX_TAG) ?>;</script>
  <script src="script.js"></script>
</body>
</html>