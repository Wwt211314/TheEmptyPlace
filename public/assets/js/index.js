
(function () {
  var intro = document.getElementById('epIntro');
  if (!intro) return;
  var forced = /[?&]intro=1/.test(location.search);
  var seen = false;
  try { seen = sessionStorage.getItem('ep_intro_done') === '1'; } catch (e) {}
  if (seen && !forced) { intro.remove(); return; }
  intro.hidden = false;
  try { sessionStorage.setItem('ep_intro_done', '1'); } catch (e) {}

  var stage = document.getElementById('epStage');
  var closed = false;
  function done() { stage.classList.add('ep-done'); }
  function close() {
    if (closed) return;
    closed = true;
    intro.classList.add('ep-hide');
    setTimeout(function () { intro.remove(); }, 650);
  }
  setTimeout(function () { done(); close(); }, 4100);
  document.getElementById('epSkip').addEventListener('click', function () { done(); close(); });
  intro.addEventListener('click', function (ev) {
    if (ev.target.closest('#epSkip')) return;
    done(); close();
  });
})();
