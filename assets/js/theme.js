(function () {
  var links = document.querySelectorAll('.pick a');
  function show(link) {
    links.forEach(function (l) { l.classList.toggle('on', l === link); });
    document.querySelectorAll('.pane').forEach(function (p) { p.classList.toggle('on', p.id === link.dataset.pane); });
  }
  links.forEach(function (l) {
    l.addEventListener('mouseenter', function () { show(l); });
    l.addEventListener('focus', function () { show(l); });
  });
  var drop = document.querySelector('.drop'), burger = document.querySelector('.burger');
  document.addEventListener('click', function (e) { if (drop && !drop.contains(e.target)) drop.open = false; });
  document.addEventListener('keydown', function (e) {
    if (e.key !== 'Escape') return;
    var open = drop && drop.open ? drop : burger && burger.open ? burger : null;
    if (open) { open.open = false; open.querySelector('summary').focus(); }
  });
})();
