const $ = id => document.getElementById(id);
const show = id => document.querySelectorAll('.scene')
  .forEach(s => s.classList.toggle('active', s.id === id));

function float(symbol) {
  const el = document.createElement('span');
  el.textContent = symbol;
  el.style.left = Math.random() * 95 + 'vw';
  el.style.fontSize = 14 + Math.random() * 22 + 'px';
  el.style.animationDuration = 4 + Math.random() * 4 + 's';
  el.onanimationend = () => el.remove();
  $('sky').append(el);
}
setInterval(() => float(['💗', '🌸', '💕'][Math.random() * 3 | 0]), 700);

$('envelope').onclick = () => show('s2');

// Suspense: hold the heart while paw prints walk in
let progress = 0, holding = false, done = false;
const heart = $('heart');
const hold = on => e => { e.preventDefault(); holding = on; };
heart.addEventListener('pointerdown', hold(true));
['pointerup', 'pointercancel', 'pointerleave'].forEach(n => heart.addEventListener(n, hold(false)));
heart.addEventListener('keydown', e => { if (e.key === ' ' || e.key === 'Enter') hold(true)(e); });
heart.addEventListener('keyup', hold(false));
heart.addEventListener('contextmenu', e => e.preventDefault());

const timer = setInterval(() => {
  if (done) return;
  progress = Math.max(0, Math.min(100, progress + (holding ? 1.2 : -2)));
  heart.style.setProperty('--p', progress);
  heart.style.animationDuration = 1.2 - progress / 120 + 's';
  $('paws').textContent = '🐾'.repeat(Math.floor(progress / 14));
  $('status').textContent =
    progress > 75 ? 'Here they come…!' :
    progress > 45 ? 'I hear tiny paws…' :
    progress > 10 ? 'Something is moving…' : "Someone's hiding here";
  if (progress >= 100) { done = true; clearInterval(timer); countdown(3); }
}, 30);

function countdown(n) {
  if (n === 0) return show('s3');
  $('status').textContent = n + '…';
  setTimeout(countdown, 800, n - 1);
}

// "No" never ends: the pleas loop and "Yes" grows (up to a limit)
let noes = 0;
$('no').onclick = () => {
  $('plea').textContent = PLEAS[noes % PLEAS.length];
  noes++;
  const grow = Math.min(noes, 8);
  $('yes').style.fontSize = 1.15 + grow * 0.14 + 'rem';
  $('yes').style.padding = `${12 + grow * 2}px ${30 + grow * 3}px`;
  $('no').textContent = noes % 2 ? 'Still no' : 'No';
  const card = $('s3');
  // restart the shake animation
  card.style.animation = 'none';
  void card.offsetWidth;
  card.style.animation = 'shake .4s';
};

$('yes').onclick = async () => {
  show('s4');
  for (let i = 0; i < 60; i++) setTimeout(float, i * 50, i % 3 ? '💖' : '🌹');
  try {
    const res = await fetch('index.php', {
      method: 'POST',
      body: new URLSearchParams({ answer: 'yes', noes })
    });
    const data = await res.json();
    if (data.saved) $('sent').textContent = 'Your yes has been saved 💌';
  } catch (e) { /* the celebration still works without PHP */ }
};