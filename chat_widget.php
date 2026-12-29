<?php
// includes/chat_widget.php
// The floating assistant button and chat panel.
// Its behaviour is in assets/chat.js, its looks are in assets/style.css.
?>
<button id="chat-open-button" class="chat-fab" aria-label="Open assistant"><i class="fa-solid fa-wand-magic-sparkles"></i></button>

<div id="chat-panel" class="chat-panel" hidden>
  <div class="chat-head">Assistant<button id="chat-close-button" class="btn-close btn-close-white" aria-label="Close"></button></div>
  <div id="chat-log" class="chat-log"></div>
  <form id="chat-form" class="chat-form"><input id="chat-input" class="form-control" placeholder="Type your answer" autocomplete="off"><button class="btn btn-brand" aria-label="Send"><i class="fa-solid fa-paper-plane"></i></button></form>
</div>
