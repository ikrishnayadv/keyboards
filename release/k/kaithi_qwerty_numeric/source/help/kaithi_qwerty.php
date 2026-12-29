<?php
  $pagename = 'Kaithi QWERTY Numeric Keyboard Help';
  $pagetitle = $pagename;
  $pagestyle = <<<END
    .kaithi { font-family: "Noto Sans Kaithi", sans-serif; font-size: 1.25em; }
    table.mapping { border-collapse: collapse; margin: 10px 0 18px; }
    table.mapping th, table.mapping td { border: 1px solid #ccc; padding: 6px 10px; text-align: left; }
    table.mapping th { background-color: #eef2ff; }
END;
  require_once('header.php');
?>

<p>
  Kaithi QWERTY Numeric is a Hinglish-style phonetic keyboard for typing Bhojpuri and related
  languages in the Kaithi script (<code>bho-Kthi-IN</code>). It includes Devanagari
  digits (०–९, <code>U+0966</code>–<code>U+096F</code>) and Kaithi number signs.
</p>

<h2>Vowels &amp; Matras</h2>
<table class="mapping">
  <tr><th>Keys</th><th>Independent Vowel</th><th>After Consonant (example with <code>k</code>)</th></tr>
  <tr><td><code>a</code></td><td class="kaithi">𑂃 (U+11083)</td><td class="kaithi"><code>ka</code> → 𑂍 (inherent)</td></tr>
  <tr><td><code>aa</code> / <code>A</code></td><td class="kaithi">𑂄 (U+11084)</td><td class="kaithi"><code>kaa</code> / <code>kA</code> → 𑂍𑂰</td></tr>
  <tr><td><code>i</code></td><td class="kaithi">𑂅 (U+11085)</td><td class="kaithi"><code>ki</code> → 𑂍𑂱</td></tr>
  <tr><td><code>ii</code> / <code>I</code></td><td class="kaithi">𑂆 (U+11086)</td><td class="kaithi"><code>kii</code> / <code>kI</code> → 𑂍𑂲</td></tr>
  <tr><td><code>u</code></td><td class="kaithi">𑂇 (U+11087)</td><td class="kaithi"><code>ku</code> → 𑂍𑂳</td></tr>
  <tr><td><code>uu</code> / <code>U</code></td><td class="kaithi">𑂈 (U+11088)</td><td class="kaithi"><code>kuu</code> / <code>kU</code> → 𑂍𑂴</td></tr>
  <tr><td><code>e</code></td><td class="kaithi">𑂉 (U+11089)</td><td class="kaithi"><code>ke</code> → 𑂍𑂵</td></tr>
  <tr><td><code>ai</code> / <code>E</code></td><td class="kaithi">𑂊 (U+1108A)</td><td class="kaithi"><code>kai</code> / <code>kE</code> → 𑂍𑂶</td></tr>
  <tr><td><code>o</code></td><td class="kaithi">𑂋 (U+1108B)</td><td class="kaithi"><code>ko</code> → 𑂍𑂷</td></tr>
  <tr><td><code>au</code> / <code>O</code></td><td class="kaithi">𑂌 (U+1108C)</td><td class="kaithi"><code>kau</code> / <code>kO</code> → 𑂍𑂸</td></tr>
</table>

<h2>Consonants</h2>
<table class="mapping">
  <tr><th>Group</th><th>Keys → Kaithi</th></tr>
  <tr><td>Velars</td><td class="kaithi"><code>k</code> 𑂍, <code>kh</code> 𑂎, <code>g</code> 𑂏, <code>gh</code> 𑂐, <code>ng</code> 𑂑</td></tr>
  <tr><td>Palatals</td><td class="kaithi"><code>c</code> 𑂒, <code>ch</code> 𑂓, <code>j</code> 𑂔, <code>jh</code> 𑂕, <code>ny</code> 𑂖</td></tr>
  <tr><td>Retroflex</td><td class="kaithi"><code>T</code> 𑂗, <code>Th</code> 𑂘, <code>D</code> 𑂙, <code>Dh</code> 𑂛, <code>R</code> 𑂚, <code>Rh</code> 𑂜, <code>N</code> 𑂝</td></tr>
  <tr><td>Dentals</td><td class="kaithi"><code>t</code> 𑂞, <code>th</code> 𑂟, <code>d</code> 𑂠, <code>dh</code> 𑂡, <code>n</code> 𑂢</td></tr>
  <tr><td>Labials</td><td class="kaithi"><code>p</code> 𑂣, <code>ph</code>/<code>f</code> 𑂤, <code>b</code> 𑂥, <code>bh</code> 𑂦, <code>m</code> 𑂧</td></tr>
  <tr><td>Others</td><td class="kaithi"><code>y</code> 𑂨, <code>r</code> 𑂩, <code>l</code> 𑂪, <code>v</code>/<code>w</code> 𑂫, <code>sh</code>/<code>S</code> 𑂬, <code>Sh</code> 𑂭, <code>s</code> 𑂮, <code>h</code> 𑂯</td></tr>
  <tr><td>Nukta pairs</td><td class="kaithi"><code>q</code> 𑂍𑂺, <code>z</code> 𑂔𑂺</td></tr>
</table>

<h2>Digits &amp; Kaithi Number Signs</h2>
<p>Unicode unified Kaithi decimal digits with Devanagari digits (<code>U+0966</code>–<code>U+096F</code>):</p>
<table class="mapping">
  <tr><th>Key</th><th>Output</th><th>Unicode</th><th>Key</th><th>Output</th><th>Unicode</th></tr>
  <tr><td><code>0</code></td><td class="kaithi">०</td><td><code>U+0966</code></td><td><code>5</code></td><td class="kaithi">५</td><td><code>U+096B</code></td></tr>
  <tr><td><code>1</code></td><td class="kaithi">१</td><td><code>U+0967</code></td><td><code>6</code></td><td class="kaithi">६</td><td><code>U+096C</code></td></tr>
  <tr><td><code>2</code></td><td class="kaithi">२</td><td><code>U+0968</code></td><td><code>7</code></td><td class="kaithi">७</td><td><code>U+096D</code></td></tr>
  <tr><td><code>3</code></td><td class="kaithi">३</td><td><code>U+0969</code></td><td><code>8</code></td><td class="kaithi">८</td><td><code>U+096E</code></td></tr>
  <tr><td><code>4</code></td><td class="kaithi">४</td><td><code>U+096A</code></td><td><code>9</code></td><td class="kaithi">९</td><td><code>U+096F</code></td></tr>
</table>

<table class="mapping">
  <tr><th>Key</th><th>Character</th><th>Name</th></tr>
  <tr><td><code>#</code></td><td class="kaithi">𑂽</td><td>Kaithi Number Sign (<code>U+110BD</code>)</td></tr>
  <tr><td><code>$</code></td><td class="kaithi">𑂼</td><td>Kaithi Enumeration Sign (<code>U+110BC</code>)</td></tr>
  <tr><td><code>^</code></td><td class="kaithi">𑃍</td><td>Kaithi Number Sign Above (<code>U+110CD</code>)</td></tr>
</table>

<h2>Diacritics &amp; Punctuation</h2>
<table class="mapping">
  <tr><th>Key</th><th>Character</th><th>Name</th></tr>
  <tr><td><code>~</code></td><td class="kaithi">𑂀</td><td>Candrabindu (<code>U+11080</code>)</td></tr>
  <tr><td><code>M</code></td><td class="kaithi">𑂁</td><td>Anusvara (<code>U+11081</code>)</td></tr>
  <tr><td><code>H</code></td><td class="kaithi">𑂂</td><td>Visarga (<code>U+11082</code>)</td></tr>
  <tr><td><code>\</code> or <code>x</code></td><td class="kaithi">𑂹</td><td>Virama / Halant (<code>U+110B9</code>)</td></tr>
  <tr><td><code>`</code></td><td class="kaithi">𑂺</td><td>Nukta (<code>U+110BA</code>)</td></tr>
  <tr><td><code>@</code></td><td class="kaithi">𑂻</td><td>Abbreviation Sign (<code>U+110BB</code>)</td></tr>
  <tr><td><code>|</code> / <code>||</code></td><td class="kaithi">𑃀 / 𑃁</td><td>Danda / Double Danda</td></tr>
  <tr><td><code>]</code> / <code>]]</code></td><td class="kaithi">𑂾 / 𑂿</td><td>Section Mark / Double Section Mark</td></tr>
</table>

<h2>Desktop Keyboard Layout</h2>
<div id='osk' data-states='default shift'></div>

<h2>Mobile / Tablet Keyboard Layout</h2>
<div id='osk-phone' data-states='default shift numeric'></div>
