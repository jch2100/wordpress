/**
 * Money N Works — main.js
 * 최소한의 JS: FAQ 아코디언, 부드러운 스크롤
 */

// FAQ <details> 아코디언 — 한 번에 하나만 열리도록
(function () {
  'use strict';

  document.addEventListener('click', function (e) {
    const summary = e.target.closest('details.faq-item summary, .faq-item details summary');
    if (!summary) return;

    const details = summary.closest('details');
    const list    = details.closest('.faq-list');
    if (!list) return;

    // 현재 클릭한 것 외 나머지 닫기
    list.querySelectorAll('details[open]').forEach(function (d) {
      if (d !== details) d.removeAttribute('open');
    });
  });
})();

// 부드러운 앵커 스크롤
(function () {
  'use strict';

  document.querySelectorAll('a[href^="#"]').forEach(function (anchor) {
    anchor.addEventListener('click', function (e) {
      const target = document.getElementById(this.getAttribute('href').slice(1));
      if (!target) return;
      e.preventDefault();
      target.scrollIntoView({ behavior: 'smooth', block: 'start' });
    });
  });
})();
