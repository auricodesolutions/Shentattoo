import { useEffect, useRef } from 'react';

import './pageMotion.css';

export default function usePageMotion() {
  const scroll = useRef(null);
  useEffect(() => {
    const observer = new IntersectionObserver(entries => {
      entries.forEach(entry => {
        entry.target.classList.toggle('visible', entry.isIntersecting);
        entry.target.classList.toggle('motion-visible', entry.isIntersecting);
      });
    }, { threshold: .04 });
    const selector = '.reveal, .all-work-heading, .all-reviews-heading, .all-work-piece, .full-review, .write-review, .review-bubble-item, .footer-top, .footer-bottom, .faq-item, .gallery-tabs, .gallery-count, .write-review form > *, .review-slider-controls';
    const observed = new Set();
    const register = () => document.querySelectorAll(selector).forEach((el, i) => {
      if (observed.has(el)) return;
      observed.add(el);
      el.classList.add('motion-enter');
      el.style.setProperty('--reveal-delay', `${Math.min(i % 4, 3) * 55}ms`);
      observer.observe(el);
    });
    register();
    const mutations = new MutationObserver(register);
    mutations.observe(document.getElementById('root'), { childList: true, subtree: true });
    return () => { observer.disconnect(); mutations.disconnect();  };
  }, []);
  return scroll;
}

