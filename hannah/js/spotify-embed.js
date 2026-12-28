// Click-to-load Spotify player.
//
// The page shows a lightweight "play the playlist" button in the same box
// the player will occupy. Only when it is pressed is Spotify's iframe
// created, so the page doesn't download the player or set Spotify's
// third-party cookies for visitors who never press play.
//
// Without JavaScript the button is a plain link that opens the playlist on
// open.spotify.com. It lives in its own file (not an inline <script>)
// because hannah/.htaccess sets a Content-Security-Policy that only allows
// scripts from this site.
(function () {
  var boxes = document.querySelectorAll(".spotify-embed[data-embed-src]");
  Array.prototype.forEach.call(boxes, function (box) {
    var button = box.querySelector(".spotify-load");
    if (!button) return;
    button.addEventListener("click", function (event) {
      event.preventDefault();
      var iframe = document.createElement("iframe");
      iframe.title = "Spotify playlist";
      iframe.src = box.getAttribute("data-embed-src");
      iframe.width = "100%";
      iframe.height = "152";
      iframe.style.border = "0";
      iframe.style.borderRadius = "12px";
      iframe.allow =
        "autoplay; clipboard-write; encrypted-media; fullscreen; picture-in-picture";
      box.replaceChild(iframe, button);
      iframe.focus();
    });
  });
})();
